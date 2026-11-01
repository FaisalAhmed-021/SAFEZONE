# Deploying SafeZone on a small Linux server (VPS)

Why a VPS: SafeZone keeps its database (SQLite) and uploaded photos on the server's disk,
so it needs a server whose disk is permanent. (Serverless / scale-to-zero hosts wipe the disk.)

Needs: Ubuntu 24.04 server, PHP 8.4 (your composer.lock needs PHP 8.4+), a domain name.

## 0. Before you start (on your PC)
1. Put the project in a PRIVATE GitHub repository.
   `.env`, `vendor`, `node_modules`, and `database/*.sqlite` must NOT be uploaded
   (Laravel's default .gitignore already excludes them).
2. Buy a domain and create an "A" record pointing to the server's IP address.

## 1. Server basics (SSH in as root)
    apt update && apt upgrade -y
    ufw allow OpenSSH && ufw allow 80 && ufw allow 443 && ufw --force enable

## 2. Install the software
    apt install -y nginx git unzip curl software-properties-common sqlite3
    add-apt-repository -y ppa:ondrej/php && apt update
    apt install -y php8.4-fpm php8.4-cli php8.4-sqlite3 php8.4-mbstring php8.4-xml \
                   php8.4-curl php8.4-zip php8.4-gd php8.4-intl php8.4-bcmath
    curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
    curl -fsSL https://deb.nodesource.com/setup_lts.x | bash - && apt install -y nodejs

## 3. Get the code
    cd /var/www
    git clone https://github.com/YOUR-NAME/YOUR-REPO.git safezone
    cd safezone
    composer install --no-dev --optimize-autoloader
    npm ci && npm run build

## 4. Configure
    cp .env.example .env
    nano .env            # use deploy/env.production.example as the guide
    php artisan key:generate
    touch database/database.sqlite
    chown -R www-data:www-data /var/www/safezone
    chmod -R 775 storage bootstrap/cache database

From now on run artisan as the web user so files keep the right owner:

    sudo -u www-data php artisan migrate --force
    sudo -u www-data php artisan db:seed --force          # your areas
    sudo -u www-data php artisan safezone:make-admin      # choose the admin name + password

## 5. Web server
    cp deploy/nginx-safezone.conf /etc/nginx/sites-available/safezone
    nano /etc/nginx/sites-available/safezone       # put your domain in server_name
    ln -s /etc/nginx/sites-available/safezone /etc/nginx/sites-enabled/safezone
    rm -f /etc/nginx/sites-enabled/default
    nginx -t && systemctl reload nginx

Allow 4 MB photos in PHP:

    nano /etc/php/8.4/fpm/php.ini
      upload_max_filesize = 6M
      post_max_size = 8M
    systemctl restart php8.4-fpm

## 6. HTTPS (free certificate)
    apt install -y certbot python3-certbot-nginx
    certbot --nginx -d your-domain.com -d www.your-domain.com

Then make sure .env has APP_URL=https://your-domain.com and SESSION_SECURE_COOKIE=true.

## 7. Speed up + check
    sudo -u www-data php artisan optimize
    sudo -u www-data php artisan safezone:check

(After editing .env later, run `sudo -u www-data php artisan optimize` again.)

## 8. Updating the site later
    cd /var/www/safezone
    git pull
    composer install --no-dev --optimize-autoloader
    npm ci && npm run build
    sudo -u www-data php artisan migrate --force
    sudo -u www-data php artisan optimize:clear && sudo -u www-data php artisan optimize

## 9. Backups (important - the database and photos live on this one server)
    mkdir -p /root/backups
    crontab -e
    # every night at 02:30
    30 2 * * * sqlite3 /var/www/safezone/database/database.sqlite ".backup '/root/backups/db-$(date +\%F).sqlite'" && tar -czf /root/backups/files-$(date +\%F).tgz -C /var/www/safezone/storage/app .

Also copy the backups off the server now and then (your PC or cloud storage).

## Security checklist before announcing the site
- [ ] APP_DEBUG=false and APP_ENV=production
- [ ] HTTPS works (padlock) and SESSION_SECURE_COOKIE=true
- [ ] .env is not in GitHub and https://your-domain.com/.env shows "403/404"
- [ ] Admin password is long and unique (re-run `php artisan safezone:make-admin` to change it)
- [ ] Backups run and one restore has been tested
- [ ] Server updates: run `apt update && apt upgrade` regularly
