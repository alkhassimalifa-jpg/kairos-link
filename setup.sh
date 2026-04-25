#!/bin/bash

# =============================================================
#   Kairos Link — Script d'installation automatique
# =============================================================

GREEN='\033[0;32m'
CYAN='\033[0;36m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m'

echo ""
echo -e "${CYAN}╔══════════════════════════════════════╗${NC}"
echo -e "${CYAN}║      ⚡ KAIROS LINK — SETUP          ║${NC}"
echo -e "${CYAN}╚══════════════════════════════════════╝${NC}"
echo ""

# Check PHP
if ! command -v php &> /dev/null; then
    echo -e "${RED}✗ PHP n'est pas installé. Installez PHP 8.1+ d'abord.${NC}"
    exit 1
fi
echo -e "${GREEN}✓ PHP trouvé : $(php -v | head -n1 | cut -d' ' -f2)${NC}"

# Check Composer
if ! command -v composer &> /dev/null; then
    echo -e "${RED}✗ Composer n'est pas installé.${NC}"
    echo -e "${YELLOW}  → Téléchargez-le sur https://getcomposer.org${NC}"
    exit 1
fi
echo -e "${GREEN}✓ Composer trouvé${NC}"

echo ""
echo -e "${YELLOW}[1/5] Installation des dépendances Composer...${NC}"
composer install --no-interaction --prefer-dist --optimize-autoloader

echo ""
echo -e "${YELLOW}[2/5] Configuration de l'environnement...${NC}"
if [ ! -f ".env" ]; then
    cp .env.example .env
    echo -e "${GREEN}  ✓ Fichier .env créé${NC}"
fi

echo ""
echo -e "${YELLOW}[3/5] Génération de la clé d'application...${NC}"
php artisan key:generate

echo ""
echo -e "${YELLOW}[4/5] Création et migration de la base de données...${NC}"
touch database/kairos_link.sqlite
php artisan migrate:fresh --force

echo ""
echo -e "${YELLOW}[5/5] Chargement des données de démonstration...${NC}"
php artisan db:seed --force

echo ""
echo -e "${CYAN}╔══════════════════════════════════════════════════╗${NC}"
echo -e "${CYAN}║            ✅ INSTALLATION TERMINÉE !            ║${NC}"
echo -e "${CYAN}╠══════════════════════════════════════════════════╣${NC}"
echo -e "${CYAN}║  Lancez le serveur :  php artisan serve          ║${NC}"
echo -e "${CYAN}║  Puis ouvrez :        http://localhost:8000       ║${NC}"
echo -e "${CYAN}╠══════════════════════════════════════════════════╣${NC}"
echo -e "${CYAN}║  Admin :    admin@kairos.com / password           ║${NC}"
echo -e "${CYAN}║  Étudiant : amina@etudiant.com / password         ║${NC}"
echo -e "${CYAN}╚══════════════════════════════════════════════════╝${NC}"
echo ""
