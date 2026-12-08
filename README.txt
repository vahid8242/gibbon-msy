============================================================
  PAQUET GIBBON 30.0.03 - ECOLE COMMUNAUTAIRE MSY
  Export complet pour migration vers autre PC Kali Linux
============================================================

CONTENU DU PAQUET :
-------------------
db/
  gibbon_school.sql         - Dump SQL complet (--single-transaction)
                              246 élèves + 10 staff + toutes données

images/
  docker-images.tar         - Images Docker : gibbon-test-web:latest + mysql:8.0

configs/
  config.php                - Config Gibbon (DB, guid, cache, fr_FR)
  000-default.conf          - Apache VirtualHost (DirectoryIndex /app/index.php)
  root.htaccess             - RewriteRule /login.php -> /app/login.php
  app.htaccess              - Sécurité fichiers + headers MSY
  .env                      - Variables d'environnement MySQL

app/                        - Code Gibbon complet (52 Mo)
                              Modifications : themes, modules Students/User Admin/Finance
                              French locale fr_FR, palette MSY, finance native

vitrine/
  index.html                - Page publique vitrine MSY (CSS embeddé, 12.7 Ko)

scripts/
  install.sh                - Script d'installation automatisée

docker-compose.yml          - Orchestration web + database
Dockerfile                  - Image PHP 8.3 Apache + extensions + fr_FR

============================================================
INSTALLATION SUR NOUVEAU PC KALI LINUX :
============================================================

1. Copier le dossier 'gibbon-export' sur la clé USB
2. Sur le PC cible, copier depuis la clé USB :
   cp -r /media/votre-utilisateur/CLE_USB/gibbon-export ~/
   
3. Lancer l'installation :
   cd ~/gibbon-export
   ./scripts/install.sh

   (Le script installe Docker/Compose si absent, charge les images,
   déploie le code, configure Apache, importe la base, démarre tout)

4. Après installation, accéder à :
   - Gibbon : http://127.0.0.1:8088/        (identifiants: admin / admin)
   - Vitrine : http://127.0.0.1:8090/       (page publique MSY)

5. Pour exposer via Tailscale (optionnel) :
   sudo tailscale serve --http=8090 http://127.0.0.1:8090
   sudo tailscale serve --http=8088 http://127.0.0.1:8088

============================================================
DONNÉES PRÉSERVÉES :
============================================================
- 246 élèves MSY (gibbonRoleIDPrimary=003, canLogin=N, username=NULL)
- 10 staff MSY (rôles 002/006, jobTitle = Fonction/Classe)
- 13 années Congo (P1..CM2, 6e..3e) + UK years intactes
- Année scolaire courante: 025 (2025-2026), suivante: 026
- Finance native : tables gibbonFinanceInvoice, gibbonPayment, etc.
- Palette MSY : #78C51D #E50078 #F28A00 #FFFFFF #F7F8F6 #252A25 #737A73
- Locale française fr_FR imposée (pas de fallback English)
- Photos élève : image_240 géré par patch uploadAndResizeImage
- Configuration Apache : DirectoryIndex /app/index.php + RewriteRule login

============================================================
AUCUNE MODIFICATION DESTRUCTIVE :
============================================================
- Pas de ALTER TABLE, pas de suppression de données
- Dump --single-transaction (cohérence transactionnelle)
- Images Docker sauvegardées (pas de re-build nécessaire)
- Code source complet copié (modifications incluses)
