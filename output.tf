output "adresses" {
  description = "Adresses des machines web"
  value = {
    for m in opennebula_virtual_machine.web : m.name => m.ip
  }
}
