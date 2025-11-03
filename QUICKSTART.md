# 🚀 Démarrage Rapide - ISOC2025 Labo

## ⚡ Installation Express

### Option 1 : Vagrant + Docker (Recommandé)

```bash
# 1. Démarrer la VM
vagrant up

# 2. Se connecter
vagrant ssh

# 3. Lancer l'app
cd /home/vagrant/app
docker-compose up -d

# 4. Accéder à http://192.168.56.10
```

### Option 2 : Docker direct (si déjà installé)

```bash
# 1. Lancer l'app
docker-compose up -d

# 2. Accéder à http://localhost
```

## 🌐 URLs importantes

| Service | URL |
|---------|-----|
| Application | http://192.168.56.10 ou http://localhost |
| Page d'accueil | http://192.168.56.10/index.php |
| PHP Info | http://192.168.56.10/phpinfo.php |
| Test DB | http://192.168.56.10/db-test.php |

## 🔐 Credentials MariaDB

```
Host: mariadb (ou localhost depuis l'hôte)
Port: 3306
Database: labo_db
Username: labo_user
Password: labo_password
Root Password: rootpassword
```

## 📝 Commandes essentielles

```bash
# Voir les logs
docker-compose logs -f

# Arrêter
docker-compose down

# Redémarrer
docker-compose restart

# Nettoyer tout
make all-clean
```

## ✅ Vérification

Si tout fonctionne, vous devriez voir :
- ✅ Page d'accueil avec info PHP ✓
- ✅ Connexion MariaDB réussie
- ✅ Page phpinfo accessible
- ✅ Tests de base de données OK

## 🆘 Problème ?

Consultez le [README.md](README.md) complet pour plus de détails.

