# Hosting MHBCon on cPanel shared hosting (no Terminal needed)

This site is a Laravel app. Shared hosting with no Terminal can't run `composer` or `php artisan`, so everything is built on your Mac and uploaded as two ready-made zip files:

| Zip | Where it goes on the server | What's inside |
|---|---|---|
| `mhb.zip` | your home folder, `/home/<user>/`, which creates `/home/<user>/mhb` | the app, its packages, `.env` and the SQLite database (all kept private) |
| `public_html.zip` | inside `/home/<user>/public_html/` | the public files: `index.php`, CSS, JS, images and `storage/` for uploads |

The app sits outside `public_html`, so visitors can never download `.env` or the database.

---

## 1. Build the zips (on your Mac)

You need your **domain** and your **cPanel username**. The username is shown in cPanel's left sidebar under *General information → Current user*, and in your hosting welcome email.

```bash
cd ~/Desktop/clients_websites/MhbCon/mhb
bash build/deploy.sh https://mhbcon.com YOUR_CPANEL_USERNAME
```

The zips are written to `~/Desktop/clients_websites/MhbCon/deploy/`. The build:
- installs production packages only
- creates a fresh secret key and a production `.env` (debug off)
- copies the database
- sets uploads to save in `public_html/storage`

Your local project isn't changed.

> **Use `https://` and the exact domain**, either with or without `www`, whichever you'll use.

## 2. Set the PHP version and extensions

In cPanel, open **Select PHP Version** (on some hosts it's called **MultiPHP Manager**).
1. Choose **PHP 8.3** or **8.4**. Older versions won't run this site.
2. Under *Extensions*, make sure these are ticked: `pdo_sqlite`, `sqlite3`, `mbstring`, `intl`, `gd`, `fileinfo`, `openssl`, `tokenizer`, `ctype`, `xml`, `dom`, `curl`, `zip`, plus `exif` if it's offered.

## 3. Raise the upload limits

In cPanel, open **MultiPHP INI Editor** (or *Select PHP Version → Options*) and set:

| Setting | Value |
|---|---|
| `upload_max_filesize` | `10M` |
| `post_max_size` | `12M` |
| `memory_limit` | `256M` |
| `max_execution_time` | `120` |

These let the admin upload PDFs up to 10 MB. Photos are shrunk in the browser before upload anyway.

## 4. Upload and extract

In cPanel, open **File Manager**. Click **Settings** at the top right, tick **Show Hidden Files (dotfiles)**, then click Save.

1. **Clear `public_html`.** Open it and delete the host's default files, such as `index.html` and `default.php`. **Keep** `.well-known` and `cgi-bin` if they're there.
2. **Upload the app.** Go to your home folder (`/home/<user>`, the top level), click **Upload** and upload `mhb.zip`. Then right-click it, choose **Extract**, and extract it into `/home/<user>`. You should now see a `mhb` folder next to `public_html`. Delete `mhb.zip`.
3. **Upload the public files.** Open `public_html`, upload `public_html.zip`, then right-click it and **Extract** it into `/home/<user>/public_html`. You should see `index.php`, `.htaccess`, `frontend`, `css`, `js` and `storage`. Delete `public_html.zip`.

## 5. Set the permissions

In File Manager, right-click → **Change Permissions**:

| Path | Permission |
|---|---|
| `mhb/storage` and every folder inside it | `755` |
| `mhb/bootstrap/cache` | `755` |
| `mhb/database` (the folder) | `755` |
| `mhb/database/database.sqlite` | `644` |
| `public_html/storage` | `755` |

Most cPanel hosts run PHP as your own user, so these are enough. If uploads or logins fail with "permission denied" or "readonly database", use `775` for those folders and `664` for the database file.

## 6. Turn on HTTPS

In cPanel, open **SSL/TLS Status**, select your domain and click **Run AutoSSL**. Wait until it shows a valid certificate. The site redirects every visitor to `https://` automatically.

## 7. Test the site

1. Open `https://your-domain`. The home page should load.
2. Spot-check `/services`, `/contact`, `/sitemap.xml` and `/robots.txt`.
3. Open `https://your-domain/admin` and log in with **the same admin email and password you use locally**.
4. **Change the password straight away** (Users → your user → Edit).
5. Create the client's own admin user. To let it log in, add its email to `ADMIN_EMAILS` in `mhb/.env`, comma-separated, then save the file. Only emails listed there can open `/admin`.
6. Upload one test photo in **Gallery**, check it shows on `/gallery`, then delete it.

## 8. Add the real content (in /admin)

The test content has been removed, so these pages show "nothing yet" until filled:
- **Team:** photo, name and role
- **Gallery:** photos
- **Blogs:** articles
- **Careers:** job title, deadline and circular PDF
- **Library:** documents
- **Popup banner:** an occasional home page pop-up (offer, holiday greeting). Best size 1080 × 1080 px; switch it on or off with the toggle in the list
- **Offices:** branch offices, which appear on Contact
- **Contact:** check the email, phone and address. The Contact page shows this email first.

Photos are resized and converted to WebP automatically. PDFs are compressed only if the host has Ghostscript, and are uploaded unchanged if it doesn't.

## 9. Tell Google

1. Go to [Google Search Console](https://search.google.com/search-console), add the domain and verify it. The DNS record method works with cPanel's **Zone Editor**.
2. Under **Sitemaps**, submit `https://your-domain/sitemap.xml`.
3. Optional: create a **Google Business Profile** for the Motijheel office.

---

## Updating the site later

For code or design changes made on your Mac:

```bash
bash build/deploy.sh https://mhbcon.com YOUR_CPANEL_USERNAME --update
```

`--update` leaves out the database and `.env`, so the live content, passwords and settings stay as they are.

1. In File Manager, upload `mhb.zip` to `/home/<user>` and **Extract**, overwriting existing files.
2. Upload `public_html.zip` into `public_html` and **Extract**, overwriting existing files. Uploaded images in `public_html/storage` are kept.

**If an update adds a database change** (a new migration file), run it once with a cron job, since there's no terminal:
1. In cPanel, open **Cron Jobs** and add a job that runs **every minute**:
   ```
   cd /home/YOUR_CPANEL_USERNAME/mhb && php artisan migrate --force >> storage/logs/cron.log 2>&1
   ```
2. Wait two minutes and check `mhb/storage/logs/cron.log` for "DONE".
3. **Delete the cron job.**

If `php` isn't found, ask the host for the path of PHP 8.3, for example `/usr/local/bin/ea-php83`.

## Backups

The whole live site is two things:
- `mhb/database/database.sqlite`: all text content, users and messages
- `public_html/storage/`: all uploaded photos and PDFs

Download both regularly. In File Manager, right-click → Compress, then Download. You can also use cPanel's **Backup** page.

## Troubleshooting

| Problem | Fix |
|---|---|
| "500 Server Error" | In `mhb/.env`, set `APP_DEBUG=true`, reload to see the error, then **set it back to `false`**. Errors are also logged in `mhb/storage/logs/laravel.log`. |
| "Please provide a valid cache path" or "Permission denied" | Check step 5 for `mhb/storage` and `mhb/bootstrap/cache`. |
| "attempt to write a readonly database" | Give `mhb/database` `775` and `database.sqlite` `664`. |
| Blank or broken admin panel | Check that PHP is 8.3+ and the `intl` extension is on (step 2). |
| Uploaded images don't show | In `mhb/.env`, `PUBLIC_STORAGE_ROOT` must be `/home/<your-username>/public_html/storage`, and that folder must exist. |
| Upload fails for big files | Raise the limits in step 3. The admin shows the limit the server actually allows. |
| Page looks unstyled | Make sure `public_html.zip` was extracted inside `public_html`, not into a sub-folder. |
| "Too many redirects" | HTTPS isn't active yet (step 6). Wait for AutoSSL, or temporarily remove the "Always use HTTPS" block at the top of `public_html/.htaccess`. |
