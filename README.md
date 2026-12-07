# Site de l'Office Ivoirien des Chargeurs (OIC) — version 4

Site public de l'OIC (français et anglais) et son administration (actualités, implantations, séminaires, demandes reçues par les formulaires), avec un assistant virtuel (chatbot).

Application **Laravel 13** (PHP 8.4). Les pages publiques et l'administration sont en Blade. Les styles et scripts sont compilés par Vite (Vite+).

---

## 1. Prérequis

| Outil | Version | Remarque |
| --- | --- | --- |
| PHP | 8.4 (8.3 minimum) | Extensions : `pdo_mysql` ou `pdo_sqlite`, `mbstring`, `openssl`, `curl`, `fileinfo`, `gd`, `intl`, `xml`, `zip`, `bcmath` |
| Composer | 2.x | |
| Node.js | 22 | Utile seulement pour compiler les fichiers CSS et JS (`npm run build`) |
| Base de données | MySQL 8 / MariaDB 10.6+, ou SQLite | SQLite par défaut en local |
| Serveur web | Nginx ou Apache | La racine du site doit pointer sur le dossier **`public/`** |

---

## 2. Installation en local

### Avec Laravel Herd (recommandé sous Windows et macOS)

1. Placez le projet dans le dossier suivi par Herd (par exemple `~/Herd/oic-v4-moderne`). Herd le sert alors à l'adresse `http://oic-v4-moderne.test`.
2. Installez le projet :

   ```bash
   composer setup
   ```

   Cette commande installe les dépendances PHP et JS, crée le fichier `.env` à partir de `.env.example`, génère la clé de l'application, lance les migrations et compile les fichiers CSS et JS.

3. Dans `.env`, mettez `APP_URL=http://oic-v4-moderne.test`.
4. Remplissez la base avec le contenu initial (compte admin, implantations, actualités, séminaires) :

   ```bash
   php artisan db:seed
   ```

5. Créez le lien qui rend accessibles les images envoyées depuis l'administration :

   ```bash
   php artisan storage:link
   ```

6. Pendant le développement, lancez :

   ```bash
   composer run dev
   ```

   Cette commande démarre Vite (rechargement automatique des CSS et JS), la file d'attente des e-mails et un serveur PHP (`php artisan serve`, inutile avec Herd mais sans gêne).

### Sans Herd

Suivez les mêmes étapes en gardant `APP_URL=http://localhost:8000`, puis lancez `composer run dev`. Le site est servi par `php artisan serve` sur `http://localhost:8000`.

### Base de données en local

Par défaut, le projet utilise SQLite (`DB_CONNECTION=sqlite`, fichier `database/database.sqlite`). Pour utiliser MySQL, renseignez dans `.env` :

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=oic
DB_USERNAME=root
DB_PASSWORD=
```

Pour repartir d'une base propre : `php artisan migrate:fresh --seed`. **Attention : cette commande efface toutes les données.**

### Tests

```bash
php artisan test --compact
```

Les tests utilisent une base SQLite en mémoire, distincte de votre base locale. Chaque test part du contenu initial du site.

---

## 3. Installation en production

### 3.1 Première installation

```bash
# 1. Code
git clone <adresse-du-depot> oic && cd oic

# 2. Dépendances PHP (sans les outils de développement)
composer install --no-dev --optimize-autoloader

# 3. Fichiers CSS et JS
npm ci && npm run build
#    Node n'est pas installé sur le serveur ? Lancez « npm run build » sur un autre poste,
#    puis copiez le dossier public/build sur le serveur.

# 4. Configuration
cp .env.example .env
php artisan key:generate
#    Puis complétez .env (voir 3.2).

# 5. Base de données et contenu initial
php artisan migrate --force
php artisan db:seed --force     # une seule fois, à la première installation

# 6. Images envoyées depuis l'administration
php artisan storage:link

# 7. Mise en cache (performances)
php artisan optimize
```

Droits d'écriture : l'utilisateur du serveur web (par exemple `www-data`) doit pouvoir écrire dans `storage/` et `bootstrap/cache/` :

```bash
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache
```

### 3.2 Fichier `.env` de production

Variables à renseigner au minimum :

```dotenv
APP_NAME="Office Ivoirien des Chargeurs"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://www.oic.ci
APP_LOCALE=fr

LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=oic
DB_USERNAME=oic
DB_PASSWORD=********

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
QUEUE_CONNECTION=database
CACHE_STORE=database

# E-mails (accusés de réception et alertes des formulaires)
MAIL_MAILER=smtp
MAIL_HOST=smtp.exemple.ci
MAIL_PORT=587
MAIL_USERNAME=********
MAIL_PASSWORD=********
MAIL_FROM_ADDRESS="no-reply@oic.ci"
MAIL_FROM_NAME="Office Ivoirien des Chargeurs"

# Destinataire des alertes « nouvelle demande ». Sans valeur : l'adresse de contact du siège (info@oic.ci).
OIC_FORMS_RECIPIENT=

# Assistant virtuel (voir 3.5)
OIC_CHATBOT=true
OIC_CHATBOT_OLLAMA_URL=https://ollama.com
OIC_CHATBOT_MODEL=inkling-2-small:cloud
OIC_CHATBOT_API_KEY=********
```

Variables facultatives : les adresses des plateformes externes. Sans valeur, les adresses par défaut de `config/oic.php` s'appliquent, ou `#` si l'adresse n'est pas encore connue.

```dotenv
OIC_URL_BSC=
OIC_URL_DUT=
OIC_URL_SYSANEV=
OIC_URL_BOURSE_FRET=
OIC_URL_OBSERVATOIRE=
OIC_URL_GEOLOCALISATION=
OIC_WHATSAPP_URL=
```

Ne versionnez jamais le fichier `.env`.

### 3.3 Serveur web (exemple Nginx)

```nginx
server {
    listen 443 ssl http2;
    server_name www.oic.ci;
    root /var/www/oic/public;

    index index.php;
    charset utf-8;
    client_max_body_size 8M;   # images des actualités : 4 Mo maximum

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

`sitemap.xml` et `robots.txt` sont générés par l'application. Il n'y a pas de fichier à déposer.

### 3.4 File d'attente des e-mails (obligatoire)

Les e-mails des formulaires (accusé de réception au visiteur, alerte à l'OIC) passent par une file d'attente. **Sans worker, aucun e-mail ne part.** Avec Supervisor :

```ini
; /etc/supervisor/conf.d/oic-worker.conf
[program:oic-worker]
command=php /var/www/oic/artisan queue:work --sleep=3 --tries=3 --max-time=3600
user=www-data
autostart=true
autorestart=true
numprocs=1
redirect_stderr=true
stdout_logfile=/var/www/oic/storage/logs/worker.log
stopwaitsecs=3600
```

```bash
supervisorctl reread && supervisorctl update && supervisorctl start oic-worker
```

Aucune tâche planifiée : il n'y a pas de cron à configurer.

### 3.5 Assistant virtuel (chatbot)

L'assistant répond à partir des documents publics de `resources/chatbot/documents/`. Les réponses sont rédigées par un modèle Ollama, appelé uniquement par le serveur : la clé n'est jamais envoyée au navigateur.

- **Ollama Cloud** : `OIC_CHATBOT_OLLAMA_URL=https://ollama.com`, avec une clé créée sur https://ollama.com/settings/keys dans `OIC_CHATBOT_API_KEY`.
- **Ollama installé sur un serveur** : `OIC_CHATBOT_OLLAMA_URL=http://localhost:11434`, sans clé.
- **Désactiver l'assistant** : `OIC_CHATBOT=false`.

L'index de recherche (`storage/app/private/chatbot-index.json`) se recalcule tout seul quand un document change. Réglages facultatifs : `OIC_CHATBOT_LIMIT` (questions par minute et par visiteur, 8 par défaut) et `OIC_CHATBOT_TIMEOUT` (secondes, 120 par défaut).

### 3.6 Première connexion à l'administration

- Adresse : `https://www.oic.ci/admin/connexion`
- Identifiant : `admin`. Mot de passe : `admin`.
- Le site impose de changer ce mot de passe dès la première connexion. Faites-le **immédiatement** après la mise en ligne.

---

## 4. Mise à jour en production

```bash
cd /var/www/oic
php artisan down

git pull
composer install --no-dev --optimize-autoloader
npm ci && npm run build          # ou copie de public/build compilé ailleurs
php artisan migrate --force
php artisan optimize
php artisan queue:restart        # le worker reprend le nouveau code

php artisan up
```

Ne relancez **pas** `php artisan db:seed` lors d'une mise à jour. Le contenu ajouté après la mise en ligne arrive par les migrations. Par exemple, les nouvelles actualités de `database/seeders/data/actualites-ajoutees.php` sont ajoutées par `migrate --force` si elles ne sont pas déjà en base. Une actualité modifiée ou supprimée dans l'administration n'est donc pas écrasée.

---

## 5. Contenus : où les modifier

| Contenu | Emplacement |
| --- | --- |
| Actualités, implantations, séminaires, demandes reçues | Administration (`/admin`) |
| Contenu initial de la base (première installation) | `database/seeders/data/contenus-initiaux.php` |
| Actualités ajoutées après la mise en ligne | `database/seeders/data/actualites-ajoutees.php` (+ une migration qui les insère en production) |
| Textes des pages, diaporama de l'accueil | `config/oic-content.php` |
| Coordonnées du siège, plateformes externes, chatbot | `config/oic.php` et `.env` |
| Traductions anglaises | `lang/en.json` (la clé est le texte français) |
| Documents de l'assistant virtuel | `resources/chatbot/documents/` |
| Photos du site | `public/images/oic/` |

Après une modification de `config/` ou de `lang/` en production, relancez `php artisan optimize`.

---

## 6. Dépannage

| Symptôme | Solution |
| --- | --- |
| Page blanche ou erreur 500 | Lire `storage/logs/laravel.log` ; vérifier les droits sur `storage/` et `bootstrap/cache/` |
| « Unable to locate file in Vite manifest » | `npm run build` (ou copier `public/build`) |
| Images des actualités introuvables (404) | `php artisan storage:link` |
| Changement de `.env` ou de `config/` sans effet | `php artisan optimize:clear` puis `php artisan optimize` |
| Les e-mails des formulaires ne partent pas | Vérifier que le worker tourne (`supervisorctl status`) et les réglages `MAIL_*` ; les échecs sont visibles avec `php artisan queue:failed` |
| L'assistant ne répond pas | Vérifier `OIC_CHATBOT_OLLAMA_URL`, `OIC_CHATBOT_API_KEY` et le modèle ; voir `storage/logs/laravel.log` |
