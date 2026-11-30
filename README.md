# Mack WebPOS

Legacy inventory and point-of-sale application built on CodeIgniter 3.1.13.

## Structure

- `index.php` is the CodeIgniter front controller.
- `application/controllers/` contains feature controllers; `application/models/` contains shared database logic.
- `application/views/` contains feature screens.
- `assets/` contains application styles and images.
- `system/` is the CodeIgniter framework. Keep framework patches separate from application changes and review them before framework upgrades.
- `exports/` contains historical database exports. These are snapshots, not an authoritative schema definition.
- `application/migrations/` contains forward schema changes applied after importing a database snapshot.

## Local setup

1. Install PHP with `mysqli` and start MariaDB.
2. Create the local database and an application user with access only to that database.
3. Import the chosen historical SQL snapshot from `exports/`.
4. Copy `application/config/development/database.local.php.example` to the ignored `application/config/development/database.local.php` and fill in local credentials, or set `MACK_DB_HOST`, `MACK_DB_USER`, `MACK_DB_PASSWORD`, and `MACK_DB_NAME` in the server environment. Never commit credentials.
5. Run the schema migrations from the project root:

   ```sh
   CI_ENV=development php index.php migrate
   ```

6. Start the local PHP server from this directory:

   ```sh
   CI_ENV=development php -S 127.0.0.1:8080 -t . dev-router.php
   ```

The development router supports the legacy `/webpos/...` URLs still present in older views. Production should serve the application under its configured URL path with a web server rewrite to `index.php`.

## Production database configuration

Set `WEBPOS_DB_HOST`, `WEBPOS_DB_USER`, `WEBPOS_DB_PASSWORD`, and `WEBPOS_DB_NAME` in the production environment. The repository no longer supplies a production database password.

Database credentials and a VFD test token were committed in Git history. Rotate the production database credential at its database host and revoke the VFD token with the provider, then update deployment configuration. The local application DB account credential was also committed; change it on MariaDB and update the ignored local override. Removing secrets from current files does not erase them from existing commits. Coordinate any history rewrite with collaborators because the repository has a remote.

## Schema snapshots

The SQL files in `exports/` represent different historical snapshots and may not match the current application code. Apply migrations after import. The login compatibility migration adds VFD/user-city fields when missing; if a database has multiple company cities, assign each user the correct city before login.

## Maintenance boundaries

Authentication lookup now lives in `Auth_model`. The sales, purchasing, stock-transfer, and product controllers still contain substantial data and transaction logic. Move those areas into feature models incrementally, preserving each controller method's request/response behavior and transaction boundaries; avoid a mechanical project-wide rewrite.

The unused standalone VFD test endpoint has been disabled. It previously sent hard-coded sample customer data and did not verify TLS certificates.
