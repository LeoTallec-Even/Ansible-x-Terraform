variable "nombre" {
  type        = number
  description = "Nombre de serveur Wordpress"
  default     = 1
}

variable "ssh_pubkey" {
  type        = string
  description = "Clé SSH publique injectée dans les VMs"
}
