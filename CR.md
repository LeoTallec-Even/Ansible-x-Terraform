# Compte rendu : déploiement de WordPress piloté par Semaphore UI

## 1. Objectif

Déployer un site WordPress sur une machine virtuelle OpenNebula sans passer par le terminal. Tout le
cycle (création de la machine, inventaire, configuration, contrôle, destruction) se lance depuis
Semaphore UI. Aucun mot de passe n'est stocké dans le dépôt ni affiché dans la sortie des tâches.

| Outil | Version | Rôle |
|---|---|---|
| OpenNebula | | Hyperviseur : héberge la machine `wp-01` |
| OpenTofu | 1.13.11 | Crée et détruit la machine et son réseau |
| Ansible | core 2.19.11 | Installe nginx, PHP, MariaDB et WordPress |
| Semaphore UI | 2.20.23 | Interface qui lance toutes les tâches (service systemd, port 3000) |

## 2. Le dépôt

Le code se trouve dans `/opt/depot/wordpress`. Semaphore lit directement ce dossier : le dépôt est
déclaré par un chemin local (`/opt/depot/wordpress`, branche `main`, clé « None »), sans clone.

| Fichier | Rôle |
|---|---|
| `main.tf`, `reseau.tf`, `variables.tf`, `output.tf` | Infrastructure OpenTofu : machine `wp-01`, réseau privé, groupe de sécurité, sortie `adresses` |
| `inventaire.sh` | Produit `inventaire.ini` à partir de `tofu output -json adresses` |
| `site.yml` | Playbook Ansible : nginx, PHP-FPM, MariaDB, WordPress, thème, réglages |
| `theme-nohaic/` | Thème WordPress déployé par le playbook |
| `controle.sh` | Vérifie que chaque site de l'inventaire répond en HTTP ; code de sortie 1 sinon |
| `ansible.cfg` | Désigne `inventaire.ini` comme inventaire par défaut |
| `Journal.md` | Journal des problèmes rencontrés et de leurs solutions |
| `tunnel.sh` | Tunnel ssh du port 8080 vers la VM, lancé à la main (hors Semaphore) |

Le fichier `.gitignore` exclut l'état OpenTofu (`*.tfstate`), les fichiers de secrets et
l'inventaire généré `inventaire.ini`.

## 3. Configuration de Semaphore

Tout est dans le projet « TP ».

### 3.1 Modèles de tâche

| Modèle | Type | Ce qu'il fait |
|---|---|---|
| `wp-infra` | OpenTofu | `tofu apply` : crée `wp-01`. La tâche s'arrête sur la prévision et attend une validation |
| `wp-inventaire` | Bash | Lance `inventaire.sh` et produit `inventaire.ini` |
| `wp-configurer` | Ansible | Lance `site.yml` sur l'inventaire `web` |
| `wp-controle` | Bash | Lance `controle.sh` |
| `wp-detruire` | OpenTofu | `tofu destroy` : détruit la machine, après validation |

Les cinq modèles utilisent le groupe de variables `opennebula`.

### 3.2 Inventaire

L'inventaire `web`, de type fichier, lit `inventaire.ini` dans le dépôt, c'est-à-dire le fichier
produit par `wp-inventaire`. Il se connecte aux machines avec la clé `ssh-vms`.

### 3.3 Key Store

| Clé | Type | Usage |
|---|---|---|
| `None` | none | Accès au dépôt local |
| `ssh-vms` | SSH, utilisateur `root` | Connexion d'Ansible aux machines |

### 3.4 Secrets

Le groupe de variables `opennebula` contient, en secrets de type Environment :

| Variable | Utilisée par |
|---|---|
| `OPENNEBULA_USERNAME`, `OPENNEBULA_PASSWORD` | Le provider OpenNebula d'OpenTofu (compte `tofu`, jeton d'authentification) |
| `TF_VAR_ssh_pubkey` | La variable OpenTofu `ssh_pubkey`, clé publique injectée dans la machine |
| `WP_DB_PASSWORD` | Le mot de passe de l'utilisateur MariaDB de WordPress |
| `WP_ADMIN_PASSWORD` | Le mot de passe du compte administrateur WordPress |

## 4. Gestion des mots de passe

- `site.yml` ne contient aucun mot de passe : il les lit dans l'environnement que Semaphore
  fournit, avec `lookup('ansible.builtin.env', 'WP_DB_PASSWORD')` et `lookup('ansible.builtin.env', 'WP_ADMIN_PASSWORD')`.
- La première tâche du playbook vérifie que les deux variables sont présentes et arrête le
  déploiement avec un message explicite si l'une manque.
- Les tâches qui manipulent un mot de passe (utilisateur MariaDB, `wp-config.php`, installation
  WordPress) portent `no_log: true` : leur contenu n'apparaît pas dans la sortie.
- Avant la mise en place, les mots de passe WordPress étaient générés dans un dossier `secrets/`
  du dépôt. Les valeurs ont été recopiées dans Semaphore, pour que la base existante reste cohérente
  avec `wp-config.php`.
- Les sorties des tâches enregistrées par Semaphore ont été vérifiées : aucun mot de passe n'y figure.

## 5. Modifications apportées au dépôt

- `site.yml` : mots de passe lus dans l'environnement, contrôle de leur présence, `no_log` ajouté.
- `controle.sh` : nouveau script pour `wp-controle`.
- `semaphore-infra.sh` : supprimé. Il faisait tofu et l'inventaire dans une seule tâche ; ces étapes
  sont maintenant séparées dans `wp-infra` et `wp-inventaire`.
- `inventaire.ini` : retiré du suivi git, car c'est un fichier généré.
- `deploy.sh` : supprimé. Il lisait les identifiants dans `secrets/` ; le déploiement passe uniquement par Semaphore.
- `secrets/` : dossier supprimé du dépôt, les valeurs étant dans Semaphore.

## 6. Problèmes rencontrés

Le détail est dans `Journal.md`. En résumé :

| Problème | Cause | Solution |
|---|---|---|
| OpenTofu : « User couldn't be authenticated » | La valeur copiée depuis `oneuser show` est l'empreinte du mot de passe, pas un jeton | Créer un jeton avec `oneuser token-create tofu` |
| Clé publique introuvable sous Semaphore | `main.tf` lisait `~/.ssh/id_ed25519.pub`, absent pour root | Passer la clé par la variable `TF_VAR_ssh_pubkey` |
| `semaphore-infra.sh: No such file or directory` | Semaphore clonait le dépôt GitHub, sans l'état ni les fichiers locaux | Déclarer le dépôt par le chemin local `/opt/depot/wordpress` |
| `fork/exec /usr/bin/ansible-playbook: no such file or directory` | « Different working directory » coché avec `main` | Décocher l'option dans le modèle |
| Site inaccessible sur le port 8080 | Le tunnel ssh n'est pas lancé par Semaphore et la VM avait changé d'IP | Script `tunnel.sh`, à relancer après une recréation |
| `parsing private key: ssh: no key found` | Clé `ssh-vms` incomplète (lignes BEGIN/END absentes), utilisateur incorrect | Coller la clé privée complète, utilisateur `root` |
| Assertion « Définir WP_DB_PASSWORD et WP_ADMIN_PASSWORD » | Secret nommé `WP_ADMIN_PASSWORD` suivi d'un espace | Renommer le secret sans l'espace |
| `wp-controle` affichait le code `000000` | curl écrit déjà `000` en cas d'échec, et le script en ajoutait un | Remplacer `\|\| echo 000` par `\|\| true` |

## 7. Vérification des exigences

| # | Exigence | Résultat |
|---|---|---|
| 1 | Le code reste dans `/opt/depot/wordpress`, lu par Semaphore | Validé |
| 2 | Cinq modèles : `wp-infra`, `wp-inventaire`, `wp-configurer`, `wp-controle`, `wp-detruire` | Validé |
| 3 | Un inventaire Semaphore lit le fichier produit par `wp-inventaire` | Validé |
| 4 | Identifiants OpenNebula et mots de passe WordPress en secrets Semaphore | Validé |
| 5 | Aucun mot de passe dans le playbook, le dépôt ni la sortie des tâches | Validé : plus aucun mot de passe dans le dépôt (`secrets/` supprimé) ni dans les sorties |
| 6 | Cycle complet depuis Semaphore, cinq tâches en Success | Validé |
| 7 | `wp-configurer` relancé affiche `changed=0` | Validé : `changed=0` à la seconde exécution |
| 8 | `wp-controle` en erreur si le site ne répond pas | Validé : `ERREUR http://192.168.122.105/ -> 000`, `exit status 1` |

## 8. Bilan

Les huit exigences sont validées. Le déploiement complet se fait depuis Semaphore, sans terminal
et sans mot de passe dans le dépôt.
