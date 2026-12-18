#!/usr/bin/env bash
# Template Semaphore « 1 - Infra » : infrastructure (tofu) puis inventaire
# Variables attendues (Variable Group Semaphore) : OPENNEBULA_USERNAME, OPENNEBULA_PASSWORD, TF_VAR_ssh_pubkey
set -euo pipefail
cd "$(dirname "$0")"
tofu init -input=false
tofu apply -auto-approve -input=false
./inventaire.sh
