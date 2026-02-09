# App Meteo

![App Meteo](./screenshot-app-meteo.png)

## Features
- Recherche meteo par ville ou coordonnees (lat, lon)
- Affichage meteo detaillee (temperature, ressenti, vent, humidite)
- Gestion des favoris (ajout, suppression)

## Installation frontend
1. Aller dans le dossier frontend :
   ```bash
   cd frontend
   ```
2. Installer les dependances :
   ```bash
   npm install
   ```
3. Configurer l'API :
   - Copier `frontend/.env.example` vers `frontend/.env`
   - Mettre `VITE_API_URL` vers l'URL du backend (ex: http://localhost:8000/api)
4. Lancer le front :
   ```bash
   npm run dev
   ```

## Installation backend (XAMPP + MySQL)
1. Demarrer Apache et MySQL dans XAMPP.
2. Creer une base MySQL (ex: `meteo_app`) via phpMyAdmin.
3. Aller dans le dossier backend :
   ```bash
   cd backend
   ```
4. Installer les dependances :
   ```bash
   composer install
   ```
5. Configurer la base :
   - Copier `backend/.env.example` vers `backend/.env.local`
   - Mettre `DATABASE_URL` vers MySQL (ex: `mysql://root:@localhost:3306/meteo_app?serverVersion=8.0`)
6. Lancer les migrations :
   ```bash
   php bin/console doctrine:migrations:migrate
   ```
7. Demarrer l'API :
   ```bash
   symfony serve
   ```
