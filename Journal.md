root@OpenNebula:/opt/depot/wordpress# ansible-playbook site.yml
[WARNING]: No inventory was parsed, only implicit localhost is available
[WARNING]: provided hosts list is empty, only localhost is available. Note that the implicit localhost does not match 'all'
[WARNING]: Could not match supplied host pattern, ignoring: web

PLAY [Installer WordPress sur les serveurs web] ************************************************************************************************************************
skipping: no hosts matched

PLAY RECAP *************************************************************************************************************************************************************

Solution ajouter dans ansible.cg=fg


[defaults]
inventory = inventaire.ini


Pas d'accès depuis ma machine au wordpress malgré le tailscale

Solution 
sudo tailscale set --advertise-routes=192.168.122.0/24



Connexion d'OpenTofu à OpenNebula avec le compte tofu : « User couldn't be authenticated »
Les valeurs de 64 caractères hexa copiées depuis `oneuser show` (champ PASSWORD, AUTH_DRIVER = core)
ne sont pas des jetons : c'est l'empreinte SHA-256 du mot de passe, elle ne permet pas de se connecter.

Solution (en tant que oneadmin) : créer un vrai jeton
oneuser token-create tofu --time 2592000
et prendre la valeur affichée après « Authentication Token is: »
Test : ONE_XMLRPC=http://localhost:2633/RPC2 oneuser show -u tofu -p <jeton>

Les identifiants sont rangés dans secrets/opennebula.env (droits 600, ignoré par git) :
OPENNEBULA_USERNAME=tofu
OPENNEBULA_PASSWORD=<jeton>
deploy.sh fait `source secrets/opennebula.env` avant d'appeler tofu.
Pour lancer tofu à la main : source secrets/opennebula.env
Le jeton expire le 17/01/2027 : en recréer un et mettre à jour le fichier.



========== Semaphore UI ==========

Semaphore (2.20, service systemd lancé en root, port 3000) pilote le déploiement :
- Template « 1 - Infra » (Bash) : semaphore-infra.sh = tofu init + tofu apply + ./inventaire.sh
- Template « 2 - WordPress » (Ansible) : site.yml avec l'inventaire fichier inventaire.ini
- Variable Group « opennebula » (Secrets, type Environment) : OPENNEBULA_USERNAME, OPENNEBULA_PASSWORD, TF_VAR_ssh_pubkey
- Key Store : « ssh-vms » (clé SSH privée, user root) pour l'inventaire, « none » pour le dépôt
Le tunnel ssh de l'étape 5 de deploy.sh n'est pas dans Semaphore (un processus en arrière-plan bloque ou est tué avec la tâche).


Clé publique introuvable quand tofu est lancé par Semaphore
main.tf lisait file(pathexpand("~/.ssh/id_ed25519.pub")) : sous Semaphore (root), ~ = /root et la clé n'y est pas.

Solution : passer la clé par une variable tofu
variable "ssh_pubkey" dans variables.tf, SSH_PUBLIC_KEY = trimspace(var.ssh_pubkey) dans main.tf
Dans Semaphore : TF_VAR_ssh_pubkey dans le Variable Group
À la main : export TF_VAR_ssh_pubkey="$(cat ~/.ssh/id_ed25519.pub)"  (deploy.sh le fait tout seul)


bash: semaphore-infra.sh: No such file or directory
Le dépôt Semaphore pointait sur git@github.com:LeoTallec-Even/Ansible-x-Terraform.git :
Semaphore clonait GitHub, où le script n'était pas poussé.
Même poussé, ça n'aurait pas marché : terraform.tfstate et secrets/ sont ignorés par git,
donc tofu aurait voulu tout recréer en double et Ansible aurait regénéré les mots de passe WordPress
(la base n'aurait plus correspondu à wp-config.php).

Solution : Repositories -> URL = /opt/depot/wordpress (chemin seul, branche main, clé « none »)
Pas ssh:// ni file:// (les deux clonent) : un chemin qui commence par / est utilisé directement, sans clone.
Si erreur « propriétaire douteux » : sudo git config --global --add safe.directory /opt/depot/wordpress


Failed to install requirements: fork/exec /usr/bin/ansible-galaxy: no such file or directory
puis Failed to run task: fork/exec /usr/bin/ansible-playbook: no such file or directory
Les binaires existent bien : c'est le dossier de travail qui n'existait pas.
Dans le template « 2 - WordPress », la case « Different working directory » était cochée avec « main »
(le nom de branche mis dans le mauvais champ) -> Semaphore lançait Ansible dans /opt/depot/wordpress/main.

Solution : décocher « Different working directory » dans le template.
(Au passage, collections/requirements.yml a été supprimé : community.mysql est déjà fourni
par le paquet Debian ansible, pas besoin d'ansible-galaxy.)


Plus d'accès au site sur http://10.205.93.101:8080/ après un déploiement par Semaphore
Le site marchait sur la VM (curl http://192.168.122.105 -> 200) mais le port 8080 n'écoutait plus.
Le 8080 est un tunnel ssh (étape 5 de deploy.sh) que Semaphore ne lance pas.
La VM avait été recréée et avait changé d'IP (192.168.122.104 -> .105) : plus de tunnel vers la nouvelle.
Le tunnel disparaît aussi au redémarrage de la machine.

Solution : script tunnel.sh (lit l'IP dans inventaire.ini, coupe l'ancien tunnel, en ouvre un nouveau)
cd /opt/depot/wordpress && ./tunnel.sh
À relancer après chaque « 1 - Infra » qui recrée la VM, et après un redémarrage.
deploy.sh appelle maintenant ./tunnel.sh pour son étape 5.


========== Mise en conformité Semaphore ==========

- Mots de passe WordPress : site.yml les lit dans l'environnement (WP_DB_PASSWORD, WP_ADMIN_PASSWORD),
  fournis par un groupe de variables Semaphore (secrets de type Environment). Plus de secrets/ pour Ansible.
  no_log sur les tâches qui manipulent un mot de passe.
- controle.sh : modèle wp-controle, curl sur chaque machine de inventaire.ini, code de sortie 1 si un site ne répond pas.
- semaphore-infra.sh supprimé : tofu passe par les modèles OpenTofu wp-infra / wp-detruire, l'inventaire par wp-inventaire (inventaire.sh).
- inventaire.ini n'est plus versionné (fichier généré).


Clé SSH de l'inventaire refusée par Semaphore
Started task #12 of template 'wp-configurer'
Preparing: 12
Failed to install inventory: parsing private key: ssh: no key found
Failed to run task: parsing private key: ssh: no key

Semaphore n'arrive pas à lire la clé privée de l'inventaire : la clé « ssh-vms » passée en type SSH
a un champ « Private Key » vide ou qui ne contient pas une clé privée (clé publique collée à la place,
lignes BEGIN/END manquantes, retour à la ligne final absent).

Solution : Key Store -> ssh-vms -> type SSH, user root, et coller dans « Private Key » le contenu
complet de la clé privée qui va avec TF_VAR_ssh_pubkey (~/.ssh/id_ed25519 de debian),
de « -----BEGIN OPENSSH PRIVATE KEY----- » à « -----END OPENSSH PRIVATE KEY----- » inclus, avec un retour à la ligne final.
Clé sans phrase de passe (sinon remplir le champ Passphrase).
Vérifier ensuite que l'inventaire « web » utilise bien ssh-vms, puis relancer wp-configurer.

Ce qui a réglé le problème : dans ssh-vms, utilisateur passé à root et lignes d'en-tête/de fin
(« -----BEGIN OPENSSH PRIVATE KEY----- » / « -----END OPENSSH PRIVATE KEY----- ») ajoutées autour de la clé.
wp-configurer passe ensuite.


wp-configurer échoue sur « Vérifier que les mots de passe sont fournis »
fatal: [wp-01]: FAILED! => {"assertion": "wp_admin_password | length > 0", "evaluated_to": false,
"msg": "Définir WP_DB_PASSWORD et WP_ADMIN_PASSWORD (secrets Semaphore)"}

C'est wp_admin_password qui est vide (WP_DB_PASSWORD passe).
Le secret avait été créé dans le groupe opennebula sous le nom « WP_ADMIN_PASSWORD » suivi d'un espace :
Semaphore exporte alors une variable « WP_ADMIN_PASSWORD␣ », et lookup('env', 'WP_ADMIN_PASSWORD') ne la trouve pas.

Solution : Variable Groups -> opennebula -> Secrets : renommer le secret en WP_ADMIN_PASSWORD
sans espace (au besoin le supprimer et le recréer avec la même valeur), puis relancer wp-configurer.
Secret renommé en WP_ADMIN_PASSWORD (sans espace) : wp-configurer passe.


Contrôles de la consigne
- Cycle complet wp-detruire, wp-infra, wp-inventaire, wp-configurer, wp-controle depuis Semaphore : 5 × Success.
- Site arrêté : wp-controle se termine en erreur (exit status 1).
  curl: (7) Failed to connect to 192.168.122.105 port 80 ... -> ERREUR http://192.168.122.105/ -> 000000
  Le code affiché était doublé (curl écrit déjà 000 en cas d'échec, et « || echo 000 » en ajoutait un) :
  remplacé par « || true » dans controle.sh, le code affiché est maintenant 000.
- wp-configurer relancé une seconde fois : changed=0 (playbook idempotent).
- Dossier secrets/ supprimé et deploy.sh retiré : les identifiants ne sont plus que dans Semaphore.
