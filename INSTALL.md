# Installation locale (Docker)
Depuis le dossier RestoFlow :

```sh
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php bin/console doctrine:migrations:migrate --no-interaction
```
Ouvrir http://localhost:8080. Comptes : manager, serveur, cuisine ; mot de passe de démonstration commun : RestoDemo!2027. Ne pas exposer cette configuration sur Internet. Modifier APP_SECRET et les trois hashes dans .env.local pour un autre environnement. DATABASE_URL configure MySQL ; APP_ENV et APP_DEBUG configurent Symfony. Bootstrap et Chart.js utilisent un CDN.
