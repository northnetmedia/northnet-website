# Northnet website

The new northnetmedia.com, positioning Northnet as a **business modernization partner** (Vision 2030).
Plain PHP 8.4 + MySQL + HTML/CSS with no framework, no WordPress and no build step.

Content sources: *Northnet Website Design Brief*, *Product Catalogue*, *Business Model* and *2030 Vision* (Drive › Vision 2030), plus the 2025 Brand Guide.

---

## Run it locally (Docker)

```powershell
docker compose up -d --build
docker compose exec php php scripts/make-assets.php                      # logos, favicons, social image
docker compose exec php php scripts/import-wordpress.php --download-images  # migrate the blog
docker compose exec php php scripts/create-admin.php "Your Name" you@northnetmedia.com
```

- Site: http://localhost:8080
- Admin: http://localhost:8080/admin
- Emails are **not sent** locally (`MAIL_DRIVER=log`). They're written to `storage/logs/mail.log`.
- The database schema and seed content load automatically on the first `docker compose up`. To start fresh, run `docker compose down -v`.

## Project layout

```
public/            Web root: index.php front controller, assets, .htaccess, uploads, wp-content (migrated blog images)
app/
  config.php       Business details, topics, settings (secrets come from .env)
  routes.php       All URLs
  data/            Page copy: site.php (nav, pillars, process, sectors, team), services.php (the 4 service pages)
  controllers/     Public pages, forms, SEO files (sitemap/robots/llms.txt/RSS), admin
  lib/             DB, Router, Auth, Mailer (SMTP2GO), Schema (JSON-LD), RateLimiter
  views/           PHP templates: layouts, partials, pages, admin
database/          schema.sql + seed.sql (testimonials, draft case studies, legacy redirects)
scripts/           migrate, create-admin, import-wordpress, make-assets
assets-src/        Original logo files used by make-assets.php
deploy/            Nginx example config
```

**Editing copy:** most marketing copy lives in `app/data/services.php` and `app/data/site.php`. Page layouts live in `app/views/pages/`.
**Editing content:** Insights, case studies, testimonials, redirects and users are managed in `/admin`.

## What's built

| Area | Details |
|---|---|
| Pages | Home, How We Help, Our Process, 4 service categories, About (team, careers), Work + case studies, Insights + articles, Contact, Support, Privacy, Terms, Accessibility, 404 |
| Lead capture | Contact form ("Speak With a Modernization Expert") with qualification fields: organization size, interests, timeline, investment range. Plus an optional newsletter opt-in. Submissions are stored in MySQL, emailed to the team via SMTP2GO, and the visitor gets a confirmation email. UTM, referrer and landing page are captured. A GA4 `generate_lead` event fires on the thank-you page. |
| Spam protection | Honeypot field, signed timing token, and per-IP rate limits. Suspected spam is stored with status "spam", never silently dropped. |
| Newsletter | Footer and Insights signup with CASL-compliant consent records and unsubscribe tokens. CSV export for your email platform. |
| Admin | Dashboard; submissions inbox with status, notes, search and CSV export; Insights editor (TinyMCE) with image uploads, drafts, scheduling and preview; case studies; testimonials; subscribers; 301 redirect manager; users |
| SEO / AI | Unique titles and descriptions, canonicals, Open Graph, JSON-LD (Organization, LocalBusiness/ProfessionalService, WebSite, Service + OfferCatalog, FAQPage, HowTo, BlogPosting, BreadcrumbList, Person), `sitemap.xml`, `robots.txt` (AI crawlers explicitly allowed), `llms.txt`, RSS feed, server-rendered semantic HTML, FAQ blocks |
| Migration | All 60 WordPress posts imported to `/insights/{slug}`, with images copied to the same `/wp-content/uploads/...` paths. Old `/{slug}` post URLs 301 to the new ones automatically. 57 legacy page URLs 301 to their new equivalents. |
| Performance | No framework or JS bundles; one CSS file and a ~3 KB script. Public pages set no cookies, so they're cache-friendly. Images lazy-load, and oversized migrated images were downscaled. |
| Accessibility | WCAG 2.2 AA target: skip link, landmarks, visible focus, AA contrast for all text, labelled fields with inline errors, keyboard-accessible menus, reduced-motion support |
| Privacy | GA4 loads with Consent Mode v2, with analytics denied until the visitor accepts. PIPEDA/CASL-aware privacy policy. |

---

## Deploying to Cloudways

1. **Create a PHP application** (PHP 8.4, MySQL) on a Canadian server.
2. **Upload the project** to the app's `public_html/` folder via SFTP or Git deployment. Leave out `.env`, `storage/logs/*` and `docker*`.
3. **Set the webroot:** Application Settings › General › *WEBROOT* = `public_html/public`. This is important: it keeps `app/`, `.env` and `storage/` outside the web root.
4. **Create `.env`** from `.env.example`:
   - `APP_ENV=production`, `APP_URL=https://northnetmedia.com`, `APP_DEBUG=false`
   - `APP_KEY`: generate with `php -r "echo bin2hex(random_bytes(32));"`
   - DB credentials from Cloudways › Access Details
   - `MAIL_DRIVER=smtp2go`, `SMTP2GO_API_KEY=...`. In SMTP2GO, verify the sender domain `northnetmedia.com` (SPF/DKIM) so mail doesn't land in spam.
   - `GA4_MEASUREMENT_ID=G-XXXXXXX`
5. **Over SSH**, from the app root:
   ```
   php scripts/migrate.php
   php scripts/create-admin.php "Fraser Hardy" fraser@northnetmedia.com
   php scripts/import-wordpress.php --download-images     # while the old WordPress site is still live
   ```
   Alternatively, upload the locally imported `public/wp-content/` folder and a DB export.
6. Make sure `storage/` and `public/uploads/` are writable by the app user.
7. **Varnish:** exclude `/admin` and `/contact` from Varnish caching (Application Settings › Varnish › Exclusion URLs), or disable Varnish. Pages are fast without it.
8. Add the domain, issue the Let's Encrypt SSL certificate and enable HTTPS redirection.
9. **Test on the staging URL first.** `robots.txt` blocks indexing whenever `APP_ENV` isn't `production`.

### Launch checklist
- [ ] Re-run `import-wordpress.php --download-images` right before switching DNS to pick up any new posts
- [ ] Submit a test lead and confirm SMTP2GO delivery to info@northnetmedia.com
- [ ] Google Search Console: verify the property and submit `https://northnetmedia.com/sitemap.xml`
- [ ] Bing Webmaster Tools: submit the sitemap
- [ ] GA4: mark `generate_lead` as a key event
- [ ] After launch, check `/admin/redirects` hit counts and Search Console 404s, then add redirects for anything missed
- [ ] Decide what happens to the old WordPress **member portal, shop/cart and "my account"** pages. They currently redirect to `/support`, which embeds the ClickUp *Support and Update Request Form*. The form URL is set in `app/config.php` › `company.support_form_url`.

### Still to provide
- Team headshots: set `photo` in `app/data/site.php`. Also confirm titles and last names there.
- Real photography to replace the placeholders on About and Work
- Case studies: Tackaberry, Rizolve and Gravitate are seeded as **drafts** with structure only. Complete them in Admin › Case studies with verified outcomes, then publish.
- SVG versions of the logo (sharper than the PNGs)
- Legal review of Privacy, Terms and Accessibility pages
- Later: merge the AI Business Assessment tool, and add the AskBenny assistant (a script tag in `app/views/layouts/main.php` before `</body>`)
