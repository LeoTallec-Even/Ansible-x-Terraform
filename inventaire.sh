#!/usr/bin/env bash
set -euo pipefail
OPTIONS="-o StrictHostKeyChecking=accept-new"
echo "[web]" > inventaire.ini
tofu output -json adresses | jq -r 'to_entries[] | "\(.key) ansible_host=\(.value)"' >> inventaire.ini
printf "\n\n[web:vars]\nansible_user=root\n" >> inventaire.ini
echo "ansible_ssh_common_args='$OPTIONS'" >> inventaire.ini
cat inventaire.ini
