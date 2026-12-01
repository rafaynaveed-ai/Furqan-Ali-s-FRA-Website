# fraaccounting.ae

Website for FRA Accounting & Bookkeeping, Dubai. Plain HTML and CSS with a small PHP contact form.

- `public/` is everything that goes live (`index.html`, `assets/`, `contact.php`, `.htaccess`).
- Every push to `main` uploads `public/` to the cPanel hosting over FTPS (see `.github/workflows/deploy.yml`).

## One-time setup

1. In cPanel, open **FTP Accounts** and create an account (or use the main cPanel one). Note the server (usually `ftp.fraaccounting.ae`), username and password.
2. In this GitHub repo, go to **Settings → Secrets and variables → Actions → New repository secret** and add:
   - `FTP_SERVER`, e.g. `ftp.fraaccounting.ae`
   - `FTP_USERNAME`
   - `FTP_PASSWORD`
   - Optional `FTP_SERVER_DIR`: the folder for the site as seen by that FTP account. Defaults to `public_html/`. If the FTP account was created with `public_html` as its home, set this to `./`.
3. Go to **Actions → Deploy to cPanel → Run workflow** (or push any change).
4. In cPanel, run **SSL/TLS Status → Run AutoSSL** so the site works on https.
5. Create the `info@fraaccounting.ae` mailbox in cPanel **Email Accounts** so the contact form has somewhere to deliver.

## Before going live

Search `public/index.html` for these placeholders: `971565325960`, `+971 56 532 5960`, `AED ___`, `Monday to Saturday`, and add Furqan's photo as `public/assets/furqan.jpg`.
