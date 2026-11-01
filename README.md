# SafeZone - copyright footer + deployment kit

## Footer (install)
1. Copy the `config` and `resources` folders into your project (Replace if asked).
2. Terminal:   php artisan optimize:clear
3. Reload the site. The footer shows on the landing page, every logged-in page
   and the login / register pages:  "© 2026 SafeZone. All rights reserved."

Change the name or the first year in `.env`:

    COPYRIGHT_HOLDER="Your Name or Team"
    COPYRIGHT_SINCE=2026

then run  php artisan optimize:clear

## Deployment kit
`deploy/DEPLOYMENT.md`            step-by-step server setup
`deploy/nginx-safezone.conf`      web-server configuration
`deploy/env.production.example`   the production .env values
(These are guides; they are not used by the app itself.)
