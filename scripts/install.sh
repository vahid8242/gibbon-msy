#!/bin/bash
# ============================================================
# Script d'installation Gibbon MSY sur Kali Linux
# Usage: ./install.sh
# ============================================================

set -e

EXPORT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$EXPORT_DIR"

echo "============================================================"
echo "  Installation Gibbon 30.0.03 - ECOLE COMMUNAUTAIRE MSY"
echo "============================================================"
echo ""

# Vérifier Docker
if ! command -v docker &> /dev/null; then
    echo "❌ Docker non installé. Installation..."
    sudo apt-get update && sudo apt-get install -y docker.io docker-compose-plugin
    sudo systemctl enable --now docker
    sudo usermod -aG docker $USER
    echo "⚠️  Redémarrez la session puis relancez ce script"
    exit 1
fi

if ! docker compose version &> /dev/null; then
    echo "❌ Docker Compose non installé. Installation..."
    sudo apt-get install -y docker-compose-plugin
fi

echo "✅ Docker et Docker Compose disponibles"
echo ""

# 1. Charger les images Docker
echo "--- Chargement des images Docker ---"
if [[ -f "images/docker-images.tar" ]]; then
    echo "Chargement de docker-images.tar (1.4 Go)..."
    docker load -i images/docker-images.tar
    echo "✅ Images chargées"
else
    echo "❌ Fichier images/docker-images.tar introuvable"
    exit 1
fi
echo ""

# 2. Copier le dossier app
echo "--- Installation du code Gibbon ---"
if [[ -d "app" ]]; then
    sudo rm -rf /var/www/html/app 2>/dev/null
    sudo cp -r app /var/www/html/
    sudo chown -R www-data:www-data /var/www/html/app
    sudo chmod -R 755 /var/www/html/app
    echo "✅ Code Gibbon installé dans /var/www/html/app"
else
    echo "❌ Dossier app introuvable"
    exit 1
fi
echo ""

# 3. Configuration Apache
echo "--- Configuration Apache ---"
if [[ -f "configs/000-default.conf" ]]; then
    sudo cp configs/000-default.conf /etc/apache2/sites-available/000-default.conf
    sudo a2ensite 000-default.conf
    sudo a2enmod rewrite
    echo "✅ Configuration Apache appliquée"
else
    echo "❌ configs/000-default.conf introuvable"
    exit 1
fi
echo ""

# 4. .htaccess racine
if [[ -f "configs/root.htaccess" ]]; then
    sudo cp configs/root.htaccess /var/www/html/.htaccess
    sudo chown www-data:www-data /var/www/html/.htaccess
    echo "✅ .htaccess racine installé"
fi
echo ""

# 5. .htaccess app
if [[ -f "configs/app.htaccess" ]]; then
    sudo cp configs/app.htaccess /var/www/html/app/.htaccess
    sudo chown www-data:www-data /var/www/html/app/.htaccess
    echo "✅ .htaccess app installé"
fi
echo ""

# 6. config.php
if [[ -f "configs/config.php" ]]; then
    sudo cp configs/config.php /var/www/html/app/config.php
    sudo chown www-data:www-data /var/www/html/app/config.php
    echo "✅ config.php installé"
fi
echo ""

# 7. .env
if [[ -f "configs/.env" ]]; then
    sudo cp configs/.env /var/www/html/.env
    sudo chown www-data:www-data /var/www/html/.env
    echo "✅ .env installé"
fi
echo ""

# 8. Page vitrine
echo "--- Installation page vitrine ---"
if [[ -f "vitrine/index.html" ]]; then
    sudo mkdir -p /var/www/html/msy-public
    sudo cp vitrine/index.html /var/www/html/msy-public/
    sudo chown -R www-data:www-data /var/www/html/msy-public
    echo "✅ Page vitrine installée dans /var/www/html/msy-public/"
else
    echo "⚠️  Page vitrine non trouvée (optionnel)"
fi
echo ""

# 9. Redémarrer Apache
echo "--- Redémarrage Apache ---"
sudo systemctl restart apache2
echo "✅ Apache redémarré"
echo ""

# 10. Démarrer les conteneurs
echo "--- Démarrage conteneurs Docker ---"
if [[ -f "docker-compose.yml" ]]; then
    docker compose up -d
    echo "✅ Conteneurs démarrés"
else
    echo "❌ docker-compose.yml introuvable"
    exit 1
fi
echo ""

# 11. Attendre que la base soit prête
echo "--- Attente base de données (max 60s) ---"
for i in {1..30}; do
    if docker exec gibbon-test-db mysqladmin ping -h 127.0.0.1 --silent 2>/dev/null; then
        echo "✅ Base de données prête"
        break
    fi
    sleep 2
    if [[ $i -eq 30 ]]; then
        echo "❌ Timeout attente base de données"
        exit 1
    fi
done
echo ""

# 12. Importer la base de données
echo "--- Import base de données ---"
if [[ -f "db/gibbon_school.sql" ]]; then
    echo "Import de gibbon_school.sql (2 Mo)..."
    docker exec -i gibbon-test-db mysql -u"gibbon_user" -p"d87023be164492364c6b8be7b74fa90fb864636ce7d4415b" gibbon_school < db/gibbon_school.sql
    echo "✅ Base de données importée"
else
    echo "❌ db/gibbon_school.sql introuvable"
    exit 1
fi
echo ""

# 13. Vider le cache des templates
echo "--- Vidage cache templates ---"
docker exec gibbon-test-web rm -rf /var/www/html/app/uploads/cache/templates/* 2>/dev/null
echo "✅ Cache vidé"
echo ""

# 14. Redémarrer le conteneur web
echo "--- Redémarrage conteneur web ---"
docker restart gibbon-test-web
sleep 3
echo "✅ Conteneur web redémarré"
echo ""

echo "============================================================"
echo "  ✅ INSTALLATION TERMINÉE AVEC SUCCÈS"
echo "============================================================"
echo ""
echo "Accès :"
echo "  - Gibbon :     http://127.0.0.1:8088/        (admin / admin)"
echo "  - Page vitrine: http://127.0.0.1:8090/       (via Tailscale serve)"
echo ""
echo "Pour exposer via Tailscale sur le nouveau PC :"
echo "  sudo tailscale serve --http=8090 http://127.0.0.1:8090"
echo "  sudo tailscale serve --http=8088 http://127.0.0.1:8088"
echo ""
echo "Base de données : 246 élèves + 10 staff MSY préservés"
echo "Locale : fr_FR | Palette : #78C51D #E50078 #F28A00"
