#!/usr/bin/env bash
# Déploiement complet : infrastructure (tofu) -> inventaire -> configuration (ansible)
# Usage : ./deploy.sh [-y]   (-y : applique tofu sans demander de confirmation)

cd "$(dirname "$0")"

# Identifiants OpenNebula (compte tofu) : OPENNEBULA_USERNAME / OPENNEBULA_PASSWORD
source secrets/opennebula.env
# Clé publique injectée dans les VMs (variable tofu ssh_pubkey)
export TF_VAR_ssh_pubkey="${TF_VAR_ssh_pubkey:-$(cat ~/.ssh/id_ed25519.pub)}"

echo "==> 1/5 OpenTofu : init + apply"
tofu init -input=false >/dev/null
tofu apply -auto-approve

echo "==> 2/5 Génération de l'inventaire"
./inventaire.sh

echo "==> 3/5 Attente de la disponibilité SSH des VMs"
ansible web -m wait_for_connection -a "timeout=300"

echo "==> 4/5 Ansible : site.yml"
ansible-playbook site.yml

echo "==> 5/5 Rendre le site visible sur le réseau de l'école"
./tunnel.sh
