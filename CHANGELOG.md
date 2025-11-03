# Changelog

Tous les changements notables de ce projet seront documentés dans ce fichier.

Le format est basé sur [Keep a Changelog](https://keepachangelog.com/fr/1.0.0/).

## [1.0.0] - 2025-11-02

### Ajouté
- Configuration complète Docker Compose avec Nginx, PHP-FPM et MariaDB
- Vagrantfile pour automatisation avec VirtualBox
- Dockerfile PHP 8.2-FPM avec extensions essentielles
- Configuration Nginx optimisée avec cache et sécurité
- Configuration PHP personnalisée (php.ini)
- Application web de démonstration avec interface moderne
- Pages de test (phpinfo, db-test)
- Scripts d'initialisation SQL pour MariaDB
- Documentation complète (README.md, QUICKSTART.md)
- Makefile pour simplifier les commandes
- Scripts de test pour Windows (.bat) et Linux/Mac (.sh)
- Fichiers .gitignore et .dockerignore
- Variables d'environnement d'exemple
- Licence MIT

### Services inclus
- Nginx Alpine (serveur web)
- PHP 8.2-FPM Alpine avec extensions :
  - pdo_mysql, mysqli (connexion MySQL/MariaDB)
  - mbstring, exif (manipulation de chaînes)
  - pcntl, bcmath (utilitaires)
  - gd (manipulation d'images)
  - zip (archives)
  - Composer intégré
- MariaDB 10.11 (base de données)

### Fonctionnalités
- Volume persistant pour MariaDB
- Auto-initialisation de la base de données
- Configuration réseau Docker isolée
- Redémarrage automatique des conteneurs
- Ports configurés :
  - 80: HTTP
  - 443: HTTPS
  - 3306: MariaDB
- Support Vagrant avec IP privée 192.168.56.10

### Documentation
- README complet avec toutes les instructions
- Guide de démarrage rapide
- Guide de dépannage
- Instructions de développement
- Commandes utiles

[1.0.0]: https://github.com/isoc2025/labo-docker/releases/tag/v1.0.0

