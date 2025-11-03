# -*- mode: ruby -*-
# vi: set ft=ruby :

Vagrant.configure("2") do |config|
  config.vm.box = "ubuntu/jammy64"
  
  config.vm.hostname = "labo-webapp"
  
  config.vm.network "forwarded_port", guest: 80, host: 8080
  config.vm.network "forwarded_port", guest: 443, host: 8443
  config.vm.network "forwarded_port", guest: 3306, host: 3306
  
  config.vm.network "private_network", ip: "192.168.56.10"
  
  config.vm.provider "virtualbox" do |vb|
    vb.name = "isoc2025-labo-webapp"
    vb.memory = "2048"
    vb.cpus = 2
    vb.gui = false
  end
  
  config.vm.synced_folder ".", "/vagrant", disabled: true
  config.vm.synced_folder ".", "/home/vagrant/app", create: true
  
  config.vm.provision "shell", inline: <<-SHELL
    # Update system
    apt-get update
    apt-get upgrade -y
    
    # Install prerequisites
    apt-get install -y \
      ca-certificates \
      curl \
      gnupg \
      lsb-release \
      git
    
    # Install Docker
    if ! command -v docker &> /dev/null; then
      # Add Docker's official GPG key
      install -m 0755 -d /etc/apt/keyrings
      curl -fsSL https://download.docker.com/linux/ubuntu/gpg | gpg --dearmor -o /etc/apt/keyrings/docker.gpg
      chmod a+r /etc/apt/keyrings/docker.gpg
      
      # Set up Docker repository
      echo \
        "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] https://download.docker.com/linux/ubuntu \
        $(lsb_release -cs) stable" | tee /etc/apt/sources.list.d/docker.list > /dev/null
      
      # Install Docker Engine
      apt-get update
      apt-get install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
    fi
    
    # Add vagrant user to docker group
    usermod -aG docker vagrant
    
    # Install Docker Compose standalone (if not already installed via plugin)
    if ! command -v docker-compose &> /dev/null; then
      curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
      chmod +x /usr/local/bin/docker-compose
    fi
    
    # Configure Docker to start on boot
    systemctl enable docker
    
    # Create necessary directories
    mkdir -p /home/vagrant/app/webapp
    mkdir -p /home/vagrant/app/nginx/conf.d
    mkdir -p /home/vagrant/app/php
    mkdir -p /home/vagrant/app/sql
    
    # Set proper permissions
    chown -R vagrant:vagrant /home/vagrant/app
    
    echo "================================================"
    echo "Labo WebApp Vagrant VM ready!"
    echo "================================================"
    echo "To start the application:"
    echo "  cd /home/vagrant/app"
    echo "  docker-compose up -d"
    echo "================================================"
  SHELL
end

