# GéoPrisme · Matériels Sikany

Application de gestion du matériel d'une école (bancs, tableaux, fournitures, informatique…) : inventaire par salle, entrées, sorties, transferts, réparations, alertes de stock bas et export CSV. PHP + SQLite, protégée par mot de passe.

Pour l'afficher comme onglet « Matériels Sikany » dans GéoPrisme > Gestion > Matériel, voir [integration-controle/LISEZMOI.md](integration-controle/LISEZMOI.md).

```
GESTION DU MATÉRIEL SCOLAIRE : INSTALLATION SUR geoprisme.com

Ce qu'il faut : un hébergement avec PHP 7.4 ou plus et l'extension pdo_sqlite
(c'est le cas de presque tous les hébergements mutualisés : o2switch, Hostinger,
OVH, LWS, PlanetHoster…). Aucune base MySQL à créer.

1. Ouvrez le gestionnaire de fichiers de votre hébergement (cPanel) ou un logiciel
   FTP comme FileZilla.
2. Dans le dossier public du site (souvent public_html), créez un dossier
   « logistique ».
3. Envoyez dedans TOUT le contenu de ce dossier, y compris les fichiers cachés
   .htaccess et le dossier data.
4. Ouvrez tout de suite https://geoprisme.com/logistique/ et choisissez le mot de
   passe (au moins 8 caractères). Faites-le dès l'envoi terminé : la première
   personne qui ouvre la page choisit le mot de passe.
5. Donnez ce mot de passe aux personnes qui gèrent le matériel.

Sécurité
- Activez le HTTPS (certificat Let's Encrypt gratuit dans cPanel) pour que le mot
  de passe ne circule pas en clair.
- Toutes les données sont dans data/materiel.sqlite. Téléchargez ce fichier de
  temps en temps pour garder une sauvegarde.
- Mot de passe oublié : demandez-moi, je vous donnerai une commande qui le
  réinitialise sans effacer les données.

Serveur Nginx (VPS) : les fichiers .htaccess ne sont pas lus. Ajoutez dans la
configuration du site :
  location ~ ^/logistique/(data/|app\.html|common\.php) { deny all; }
```
