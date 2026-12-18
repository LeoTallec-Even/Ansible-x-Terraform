resource "opennebula_security_group" "web" {
  name        = "sg-web"
  description = "Acces aux serveurs web"
  rule {
    protocol  = "ALL"
    rule_type = "OUTBOUND"
  }
  rule {
    protocol  = "ICMP"
    rule_type = "INBOUND"
  }
  rule {
    protocol  = "TCP"
    rule_type = "INBOUND"
    range     = "22"
  }
}
resource "opennebula_virtual_network" "prive" {
  name            = "prive"
  description     = "Reseau prive des serveurs web"
  type            = "fw"
  bridge          = "onebr-prive"
  network_address = "10.10.10.0"
  network_mask    = "255.255.255.0"
  security_groups = [opennebula_security_group.web.id]
}
resource "opennebula_virtual_network_address_range" "prive" {
  virtual_network_id = opennebula_virtual_network.prive.id
  ar_type            = "IP4"
  ip4                = "10.10.10.11"
  size               = 10
}
