#!/usr/bin/env bash
# Modèle Semaphore « wp-controle » : vérifie que chaque site WordPress répond.
# Se termine en erreur (code 1) si une machine ne répond pas en HTTP 2xx/3xx.
set -euo pipefail
cd "$(dirname "$0")"

adresses=$(grep -o 'ansible_host=[0-9.]*' inventaire.ini | cut -d= -f2 || true)
if [ -z "$adresses" ]; then
  echo "Aucune adresse dans inventaire.ini : lancer d'abord wp-inventaire" >&2
  exit 1
fi

erreur=0
for ip in $adresses; do
  code=$(curl -sS -o /dev/null -w '%{http_code}' --max-time 10 "http://$ip/" || true)
  if [[ "$code" =~ ^[23] ]]; then
    echo "OK     http://$ip/ -> $code"
  else
    echo "ERREUR http://$ip/ -> $code" >&2
    erreur=1
  fi
done
exit $erreur
