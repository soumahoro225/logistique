# Onglet « Matériels Sikany » dans GéoPrisme > Gestion > Matériel

1. Installez d'abord l'application dans `public_html/logistique` (voir le README à la racine).
2. Copiez `gestion/sikany.js` dans le dossier `controle/gestion/` du site.
3. Dans `controle/index.html`, juste après la ligne
   `<script type="module" src="gestion/materiel.js?v=2"></script>`, ajoutez :

   ```html
   <script type="module" src="gestion/sikany.js?v=1"></script>
   ```

Dans Gestion > Matériel apparaissent alors deux onglets : « Matériel du cabinet »
(l'inventaire actuel, inchangé) et « Matériels Sikany ». Le second affiche
l'application de logistique dans la page ; à la première ouverture, elle demande
son mot de passe.
