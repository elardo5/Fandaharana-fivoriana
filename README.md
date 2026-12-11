# Fandaharana Pro — prototype V1

React/Vite + Symfony 7 + MySQL, même hébergement. Données locales dans le navigateur, synchronisation manuelle par clé partagée. Ne pas utiliser avec des données personnelles réelles avant mise en place de comptes individuels et contrôle d'accès.

## Installation
1. `cd frontend && npm install && npm run build` (génère backend/public/index.html et assets).
2. `cd ../backend && composer install --no-dev --optimize-autoloader`.
3. Créer une base MySQL et importer schema.sql. Copier .env vers .env.local et renseigner DSN, utilisateur, mot de passe, APP_SECRET et SYNC_KEY (aléatoire, au moins 24 caractères).
4. Alwaysdata : site PHP 8.2+ avec racine backend/public, HTTPS. Vérifier que les requêtes /api/state sont réécrites vers index.php.
5. Ouvrir le site, saisir la clé serveur pour synchroniser. Attention : le dernier enregistrement remplace l'état serveur entier.

## Fonctions et limites
Deux salles configurables, élèves/assistants, titres et durées modifiables, semaines conservées localement, proposition de rotation simple, impression PDF via navigateur. Import PDF : extraction de texte seulement, pas de parsing automatique ni OCR. La semaine exemple est partielle (chants et prières à compléter). Attribution automatique à valider manuellement : aucune gestion des qualifications/disponibilités. Pas de PWA installable, comptes individuels, historique d'audit ni notifications dans cette version. Les dépendances et le déploiement doivent être testés sur votre environnement. Ne pas publier les secrets ni les données personnelles.

V2: import MWB texte, profils et export mensuel via impression. Vérifier les résultats. Test du parseur sur pdftotext -raw: 9 semaines de 8 parties. Build et intégration non testés: dépendances indisponibles. PDF scannés non pris en charge. Synchronisation manuelle.
