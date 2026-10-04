# cPanel deployment (int/main)

The checked-in `.cpanel.yml` deploys to `~/public_html/GP`, so the app URL is
`https://your-domain/GP`. If your domain should serve the app at `/`, first
change the destination in `.cpanel.yml` to that domain's document root and set
`APP_BASE_PATH=/` in the server `.env` file.

## One-time setup

1. In cPanel, create a MySQL database and database user; grant the user all
   privileges on that database. cPanel usually prefixes both names with your
   account username.
2. Import the production schema/data through phpMyAdmin. Use the current
   project database export that matches this branch; do not import a local
   database containing test accounts or real customer data you do not intend
   to publish.
3. In **Git Version Control**, clone the repository and select branch
   `int/main`. Keep the Git checkout outside `public_html`.
4. Select **Deploy HEAD Commit**. The deployment task copies only the runtime
   application, public assets, dependencies, entry point, and rewrite rules to
   `public_html/GP`; it does not copy `.env`, Git metadata, SQL dumps, or local
   uploads that are not committed.
5. Create `public_html/GP/.env` in cPanel File Manager or Terminal. Start with
   `.env.example`, then enter the real values. Never commit or send this file.
   Set `APP_BASE_PATH=/GP`, the prefixed cPanel DB credentials, SMTP app
   password, OAuth callback secrets/URLs, and payment gateway settings.
6. Update OAuth provider callback URLs to use the live HTTPS domain and `/GP`
   path. Enable SSL in cPanel before testing sign-in and OTP email.
7. Check that `public/uploads` is writable by PHP, then test registration,
   login/OTP, a booking, payment-slip upload, and supplier/admin pages.

The app source and `.env` are denied by the root `.htaccess`; do not remove
those protection rules. This repository currently tracks a large `vendor/`
tree and many existing upload assets, so the first cPanel clone/deploy can be
large. New uploads created on the live server are not automatically backed up
or copied back into Git; arrange cPanel backups for both files and the database.
