# ISOC2025 Labo WebApp - Makefile
.PHONY: help vagrant-up vagrant-down vagrant-ssh docker-up docker-down docker-logs docker-build docker-clean all-clean

help:
	@echo "ISOC2025 Labo WebApp - Commandes disponibles:"
	@echo ""
	@echo "📦 Vagrant:"
	@echo "  make vagrant-up       - Démarrer la VM Vagrant"
	@echo "  make vagrant-down     - Arrêter la VM Vagrant"
	@echo "  make vagrant-ssh      - Se connecter à la VM Vagrant"
	@echo ""
	@echo "🐳 Docker:"
	@echo "  make docker-up        - Démarrer les conteneurs Docker"
	@echo "  make docker-down      - Arrêter les conteneurs Docker"
	@echo "  make docker-logs      - Voir les logs des conteneurs"
	@echo "  make docker-build     - Reconstruire les conteneurs"
	@echo "  make docker-clean     - Nettoyer les conteneurs et volumes"
	@echo ""
	@echo "🧹 Nettoyage:"
	@echo "  make all-clean        - Nettoyer tout (Vagrant + Docker)"

# Vagrant commands
vagrant-up:
	vagrant up

vagrant-down:
	vagrant halt

vagrant-ssh:
	vagrant ssh

vagrant-destroy:
	vagrant destroy

vagrant-reload:
	vagrant reload

# Docker commands
docker-up:
	docker-compose up -d

docker-down:
	docker-compose down

docker-logs:
	docker-compose logs -f

docker-build:
	docker-compose up -d --build

docker-ps:
	docker-compose ps

docker-restart:
	docker-compose restart

# Clean commands
docker-clean:
	docker-compose down -v
	docker system prune -f

vagrant-clean:
	vagrant destroy -f

all-clean: docker-clean vagrant-clean
	@echo "🧹 Tout a été nettoyé !"

# Quick start
start: vagrant-up
	@echo "✅ VM Vagrant démarrée !"
	@echo "Connectez-vous avec: vagrant ssh"
	@echo "Puis lancez: cd /home/vagrant/app && docker-compose up -d"

# Development shortcuts
php-shell:
	docker-compose exec php sh

db-shell:
	docker-compose exec mariadb mariadb -u labo_user -plabo_password labo_db

nginx-reload:
	docker-compose exec nginx nginx -s reload

# Status check
status:
	@echo "📊 Statut des conteneurs:"
	@docker-compose ps

