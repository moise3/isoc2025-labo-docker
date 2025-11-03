# ISOC2025 Labo WebApp

Un environnement de laboratoire complet pour développer des applications web modernes avec Docker, Vagrant, et VirtualBox.

## 🏗️ Stack Technique

- **🌐 Nginx** - Serveur web haute performance
- **🐘 PHP 8.2** - Langage de programmation côté serveur
- **💾 MariaDB 10.11** - Base de données relationnelle
- **🐳 Docker** - Conteneurisation
- **📦 Docker Compose** - Orchestration de conteneurs
- **📦 Vagrant** - Automatisation de machines virtuelles
- **🎯 VirtualBox** - Hyperviseur

## 📋 Prérequis

Avant de commencer, assurez-vous d'avoir installé :

- [VirtualBox](https://www.virtualbox.org/wiki/Downloads) (version 7.0 ou supérieure)
- [Vagrant](https://www.vagrantup.com/downloads) (version 2.3 ou supérieure)
- Git

### Note
Docker et Docker Compose seront installés automatiquement dans la VM lors du provisionnement Vagrant.

## 🚀 Démarrage Rapide

### Méthode 1 : Avec Vagrant (Recommandé pour VirtualBox)

Cette méthode crée une machine virtuelle isolée avec tous les outils nécessaires.

```bash
# 1. Cloner ou naviguer vers le répertoire du projet
cd isoc2025-labo-docker

# 2. Démarrer la VM Vagrant
vagrant up

# 3. Se connecter à la VM
vagrant ssh

# 4. Dans la VM, démarrer les conteneurs Docker
cd /home/vagrant/app
docker-compose up -d

# 5. Accéder à l'application
# Ouvrir un navigateur et aller sur http://192.168.56.10
```

### Méthode 2 : Directement avec Docker (Sans Vagrant)

Si vous avez déjà Docker installé sur votre machine hôte :

```bash
# 1. Naviguer vers le répertoire du projet
cd isoc2025-labo-docker

# 2. Démarrer les conteneurs
docker-compose up -d

# 3. Accéder à l'application
# Ouvrir un navigateur et aller sur http://localhost
```

## 📊 Accès aux Services

Une fois l'environnement démarré, vous pouvez accéder à :

- **Application Web** : http://localhost (Docker direct) ou http://192.168.56.10 (Vagrant)
- **Nginx** : Port 80 (HTTP)
- **MariaDB** : Port 3306
- **phpinfo.php** : http://localhost/phpinfo.php
- **Test Database** : http://localhost/db-test.php

### Credentials MariaDB

- **Host** : `mariadb` (depuis les conteneurs) ou `localhost` (depuis l'hôte)
- **Port** : `3306`
- **Database** : `labo_db`
- **Username** : `labo_user`
- **Password** : `labo_password`
- **Root Password** : `rootpassword`

## 📁 Structure du Projet

```
isoc2025-labo-docker/
├── docker-compose.yml       # Configuration Docker Compose
├── Vagrantfile              # Configuration Vagrant
├── README.md               # Ce fichier
│
├── nginx/                  # Configurations Nginx
│   ├── nginx.conf
│   └── conf.d/
│       └── default.conf
│
├── php/                    # Configuration PHP
│   ├── Dockerfile
│   └── php.ini
│
├── webapp/                 # Application web
│   ├── index.php          # Page d'accueil
│   ├── phpinfo.php        # Info PHP
│   └── db-test.php        # Test de la base de données
│
└── sql/                    # Scripts SQL d'initialisation
    └── 01-init.sql
```

## 🛠️ Commandes Utiles

### Docker Compose

```bash
# Démarrer les conteneurs
docker-compose up -d

# Arrêter les conteneurs
docker-compose down

# Voir les logs
docker-compose logs -f

# Reconstruire les conteneurs
docker-compose up -d --build

# Accéder au shell PHP
docker-compose exec php sh

# Accéder à la base de données
docker-compose exec mariadb mariadb -u labo_user -p labo_db
```

### Vagrant

```bash
# Démarrer la VM
vagrant up

# Arrêter la VM
vagrant halt

# Redémarrer la VM
vagrant reload

# Se connecter à la VM
vagrant ssh

# Détruire la VM
vagrant destroy

# Vérifier le statut
vagrant status

# Suspendre la VM
vagrant suspend

# Reprendre la VM
vagrant resume
```

## 🔧 Configuration

### Configuration Nginx

Les fichiers de configuration Nginx se trouvent dans `nginx/nginx.conf` et `nginx/conf.d/default.conf`.

### Configuration PHP

Le fichier `php.ini` personnalisé se trouve dans `php/php.ini`.

### Ajout de Nouveaux Volumes

Pour monter des volumes supplémentaires, modifiez le fichier `docker-compose.yml` :

```yaml
services:
  php:
    volumes:
      - ./webapp:/var/www/html
      - ./nouveau-volume:/chemin/montage
```

### Configuration du Réseau Vagrant

Pour modifier l'adresse IP de la VM, éditez le fichier `Vagrantfile` :

```ruby
config.vm.network "private_network", ip: "192.168.56.XX"
```

## 🧪 Tests

L'application inclut plusieurs pages de test :

1. **index.php** - Page d'accueil avec informations système
2. **phpinfo.php** - Configuration complète de PHP
3. **db-test.php** - Test de connexion et d'opérations sur MariaDB

## 🐛 Dépannage

### Le service n'est pas accessible

```bash
# Vérifier que les conteneurs sont en cours d'exécution
docker-compose ps

# Vérifier les logs
docker-compose logs nginx
docker-compose logs php
docker-compose logs mariadb
```

### Erreur de connexion à la base de données

```bash
# Vérifier que MariaDB est démarré
docker-compose ps mariadb

# Vérifier les logs MariaDB
docker-compose logs mariadb

# Tester la connexion manuellement
docker-compose exec mariadb mariadb -u labo_user -p
```

### Problèmes avec Vagrant

```bash
# Réinitialiser la VM
vagrant destroy
vagrant up

# Vérifier les plugins Vagrant
vagrant plugin list
```

### Permissions de fichiers

Si vous rencontrez des problèmes de permissions avec la VM Vagrant :

```bash
vagrant ssh
cd /home/vagrant/app
sudo chown -R vagrant:vagrant .
```

## 📚 Développement

### Ajouter de nouvelles fonctionnalités PHP

Placez vos fichiers PHP dans le répertoire `webapp/`. Les modifications sont automatiquement reflétées grâce au volume monté.

### Utiliser Composer

```bash
# Accéder au conteneur PHP
docker-compose exec php sh

# Installer des dépendances
composer require vendor/package
```

### Gérer la base de données

```bash
# Accéder à MariaDB
docker-compose exec mariadb mariadb -u labo_user -p labo_db

# Créer une base de données
docker-compose exec mariadb mariadb -u root -p -e "CREATE DATABASE mydb;"

# Exporter la base de données
docker-compose exec mariadb mysqldump -u labo_user -p labo_db > backup.sql

# Importer une base de données
docker-compose exec -T mariadb mariadb -u labo_user -p labo_db < backup.sql
```

## 🔒 Sécurité

⚠️ **Important** : Ce laboratoire est conçu pour le développement uniquement. Pour la production :

1. Changez tous les mots de passe par défaut
2. Utilisez des certificats SSL/TLS appropriés
3. Configurez un pare-feu approprié
4. Limitez l'accès réseau
5. Mettez à jour régulièrement les images Docker
6. Configurez des sauvegardes automatiques

## 📝 Notes

- Les données de MariaDB sont persistantes dans le volume `mariadb_data`
- Le code de l'application est monté comme volume pour le développement
- Les ports peuvent être modifiés dans `docker-compose.yml` si nécessaire
- La VM Vagrant alloue 2GB de RAM et 2 CPUs par défaut

## 🤝 Contribution

N'hésitez pas à contribuer en soumettant des issues ou des pull requests !

## 📄 Licence

Ce projet est fourni à des fins éducatives dans le cadre du laboratoire ISOC2025.

## 🆘 Support

Pour toute question ou problème, veuillez consulter :
- Documentation Docker : https://docs.docker.com/
- Documentation Vagrant : https://www.vagrantup.com/docs
- Documentation MariaDB : https://mariadb.com/kb/

---

**Bon développement ! 🚀**

