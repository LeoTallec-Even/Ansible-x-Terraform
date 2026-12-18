#!/usr/bin/env bash
set -eu
OPTIONS="-o StrictHostKeyChecking=accept-new"
echo "[web]" > inventaire.ini
tofu output -raw inventaire >> inventaire.ini
printf "\n\n[web:vars]\nansible_user=root\n" >> inventaire.ini
echo "ansible_ssh_common_args='$OPTIONS'" >> inventaire.ini
cat inventaire.ini
