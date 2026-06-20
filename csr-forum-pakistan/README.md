# CSR Forum Pakistan — Website

A complete PHP + MySQL website for CSR Forum Pakistan: Home, About, Programs
(with registration), CSR Initiatives, Impact Stories, News & Updates,
Get Involved (volunteer/intern/partner/donate form), Partners, Resources,
and Contact (with map).

No admin panel/login — content lives in the database and is managed by
editing rows directly (phpMyAdmin) or running SQL `INSERT`/`UPDATE` statements.

---

## 1. Requirements

- XAMPP (Apache + MySQL + PHP 8+) — https://www.apachefriends.org/
- A modern browser

---

## 2. Installation (XAMPP / localhost)

1. **Copy the project folder**
   Copy the entire `csr-forum-pakistan` folder into your XAMPP `htdocs` directory, e.g.:
   ```
   C:\xampp\htdocs\csr-forum-pakistan        (Windows)
   /Applications/XAMPP/htdocs/csr-forum-pakistan   (Mac)
   /opt/lampp/htdocs/csr-forum-pakistan      (Linux)
   ```

2. **Start Apache and MySQL**
   Open the XAMPP Control Panel and click **Start** next to both Apache and MySQL.

3. **Create the database**
   - Open `http://localhost/phpmyadmin` in your browser.
   - Click **Import** in the top menu.
   - Click **Choose File** and select `database/csr_forum.sql` from this project.
   - Click **Go** at the bottom.
   - This creates the `csr_forum_pk` database, all tables, and sample content automatically.

4. **Check the config**
   Open `config/config.php` and confirm these match your setup (XAMPP defaults shown):
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'csr_forum_pk');
   define('DB_USER', 'root');
   define('DB_PASS', '');             // empty by default in XAMPP
   define('BASE_URL', '/csr-forum-pakistan'); // must match your folder name in htdocs
   ```
   If you renamed the folder, update `BASE_URL` to match exactly (case-sensitive on
   some systems), e.g. `/my-csr-site`.

5. **Visit the site**
   ```
   http://localhost/csr-forum-pakistan/
   ```
   You should see the homepage with the impact stats, sample programs, stories,
   and news already loaded.

That's it — the site is fully running.

---

## 3. Project Structure

```
csr-forum-pakistan/
├── config/
│   ├── config.php          → DB credentials, site constants (EDIT THIS)
│   └── db.php               → mysqli connection
├── includes/
│   ├── functions.php        → all helper functions (DB, uploads, CSRF, etc.)
│   ├── header.php            → shared <head> + navbar
│   └── footer.php            → shared footer + scripts
├── assets/
│   ├── css/style.css         → all site styling
│   ├── js/main.js            → ledger count-up, flash auto-dismiss, etc.
│   ├── images/                → static images (placeholder.svg etc.)
│   └── uploads/               → where uploaded images/files would be served from
│       ├── programs/  initiatives/  stories/  news/  partners/  resources/
├── database/
│   └── csr_forum.sql          → full schema + seed data (import this)
├── index.php                  → Home
├── about.php
├── programs.php
├── program-detail.php          → ?slug=leadsip etc. (handles registration form)
├── csr-initiatives.php
├── initiative-detail.php
├── impact-stories.php
├── story-detail.php
├── news.php
├── news-detail.php
├── get-involved.php            → handles volunteer/intern/partner/donate form
├── partners.php
├── resources.php
├── contact.php                  → handles contact form + Google Map embed
├── 404.php
└── .htaccess
```

---

## 4. How content is managed (no admin panel)

All page content lives in the `csr_forum_pk` database. To add or edit content,
use **phpMyAdmin** (`http://localhost/phpmyadmin` → `csr_forum_pk` → pick a table
→ **Insert** or **Edit** a row), or run SQL directly in the **SQL** tab.

| What you want to change      | Table                       |
|-------------------------------|------------------------------|
| Site name, tagline, mission, contact info | `site_settings` |
| Homepage impact numbers (10K+, 50+, etc.) | `impact_stats` |
| Programs (LeadSIP, CSLP, etc.) | `programs` |
| CSR Initiatives / case studies | `csr_initiatives` |
| Impact Stories | `impact_stories` |
| News & Updates | `news` |
| Partners | `partners` |
| Downloadable resources | `resources` |

### Adding an image to a program/story/news item
1. Put the image file inside the matching folder, e.g. `assets/uploads/programs/leadsip.jpg`.
2. In phpMyAdmin, edit that row's `image` column and set it to just the filename: `leadsip.jpg`.
3. If no image is set, the page automatically falls back to a stock photo / placeholder — nothing breaks.

### Form submissions land in the database
- Program registrations → `program_registrations` table
- Get Involved submissions → `get_involved_submissions` table
- Contact messages → `contact_messages` table

View/respond to these by browsing the tables in phpMyAdmin.

---

## 5. Customization quick-reference

- **Colors / fonts** — edit the `:root` variables at the top of `assets/css/style.css`
  (`--pine`, `--clay`, `--bg`, etc.)
- **Navigation links** — edit `includes/header.php`
- **Footer links/columns** — edit `includes/footer.php`
- **BASE_URL** — must always match the folder name under `htdocs`

---

## 6. Going live on shared hosting later

1. Export the database from phpMyAdmin (**Export** tab → SQL) and import it into
   your hosting provider's MySQL via their phpMyAdmin/cPanel.
2. Update `config/config.php` with the live DB host/name/user/password your host gives you,
   and set `BASE_URL` to `''` if the site sits at the domain root.
3. Set `APP_DEBUG` to `false` in `config/config.php`.
4. Upload all files via FTP/File Manager, keeping the same folder structure.
5. Make sure `assets/uploads/` is writable (CHMOD 755) if you plan to add upload features later.

---

## 7. Notes

- All forms are protected with CSRF tokens and server-side validation.
- All database queries use prepared statements (no SQL injection risk).
- The site is fully responsive (mobile, tablet, desktop).
- No external admin login exists by design — content is managed directly via the database.
