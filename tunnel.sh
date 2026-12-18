#!/usr/bin/env bash
# Rend le site WordPress visible sur le réseau de l'école via un tunnel ssh
# (port 8080 de cette machine -> port 80 de la VM web).
# À relancer après chaque recréation de la VM (nouvelle IP) ou redémarrage de la machine.
set -euo pipefail
cd "$(dirname "$0")"

ip=$(grep -o 'ansible_host=[0-9.]*' inventaire.ini | head -1 | cut -d= -f2)
if [ -z "$ip" ]; then
  echo "Aucune IP dans inventaire.ini : lancer d'abord ./inventaire.sh" >&2
  exit 1
fi

# Coupe l'ancien tunnel (qui vise peut-être l'ancienne IP)
pkill -f "0.0.0.0:8080" || true

ssh -o StrictHostKeyChecking=accept-new -fN -L 0.0.0.0:8080:localhost:80 root@"$ip"
echo "Tunnel vers $ip ouvert"
echo "Site : http://$(hostname -I | awk '{print $1}'):8080"
