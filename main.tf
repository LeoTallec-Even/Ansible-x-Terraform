terraform {
  required_providers {
    opennebula = {
      source  = "OpenNebula/opennebula"
      version = "~> 1.6"
    }
  }
}
provider "opennebula" {
  endpoint = "http://localhost:2633/RPC2"
}
data "opennebula_image" "web" {
  name = "image-web-base2"
}
data "opennebula_virtual_network" "lab" {
  name = "lab"
}
resource "opennebula_virtual_machine" "web" {
  count  = var.nombre
  name   = format("wp-%02d", count.index + 1)
  cpu    = 1
  vcpu   = 1
  memory = 1024
  disk {
    disk_label = "system"
    image_id   = data.opennebula_image.web.id
  }
  nic {
    network_id = data.opennebula_virtual_network.lab.id
    gateway    = "192.168.122.1"
    dns        = "192.168.122.1"
  }
  nic {
    network_id = opennebula_virtual_network.prive.id
  }
  graphics {
    type   = "VNC"
    listen = "0.0.0.0"
  }
  os {
    arch = "x86_64"
    boot = "disk0"
  }
  context = {
    NETWORK        = "YES"
    SET_HOSTNAME   = "$NAME"
    SSH_PUBLIC_KEY = trimspace(file("/root/.ssh/id_ed25519.pub"))
  }
}
