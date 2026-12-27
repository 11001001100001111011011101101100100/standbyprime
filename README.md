# StandbyPRIME - WordPress sandbox and migration kit

Business: StandbyPRIME (Power Repair & Inspection Maintenance Experts), generator repair and maintenance, Richmond, VA and surrounding areas. Repair and maintenance only, no installs. Residential customers only for now.

## Business info

- Phone (call or text): (804) 312-7473. Email: admin@standbyprime.com. Facebook: https://www.facebook.com/standbyprime
- Regular hours: Mon-Fri 8:00 AM-5:00 PM.
- Emergency service: 24 hours a day, 7 days a week, by call or text. **Added Dec 27, 2026** (David's decision).
- After-hours pricing and response times are not decided, so the site doesn't mention them.

## What is in here

| File | Purpose |
|---|---|
| `dist/standbyprime-blueprint.json` | WordPress Playground blueprint. Builds the whole demo site in the browser (theme + 5 pages + settings). |
| `dist/standbyprime-theme.zip` | The block theme alone. This is what goes on the real host. |
| `theme/standbyprime/` | Theme source (theme.json, templates, parts, patterns). |
| `sandbox/seed.php` | Creates pages from the theme patterns, sets front page / permalinks / noindex. Works in Playground and via `wp eval-file`. |
| `sandbox/standbyprime-sandbox.php` | Sandbox-only mu-plugin (link fix for Playground's sub-path). Not part of the theme, not migrated. |
| `build.py` | `python build.py` rebuilds `dist/` after any theme edit (stdlib only). |

## Show Steven the sandbox

1. Put `standbyprime-blueprint.json` in a public GitHub repo or gist.
2. Send him: `https://playground.wordpress.net/?blueprint-url=<raw URL of the json>`
3. It boots a full WordPress in his browser. Nothing to install, nothing hosted. You are logged in as admin (`/wp-admin/`).

Quick test without GitHub: open `https://playground.wordpress.net/` and paste the blueprint JSON into the Blueprint editor, or use the inline hash form (about 90K characters, desktop browsers only).

Playground is temporary. Edits live in that browser session unless you use "Download as .zip" from the Playground menu. Treat the repo (theme source + seed) as the source of truth, not the sandbox.

## Persistent local sandbox (optional)

Use WordPress Studio or LocalWP, install `standbyprime-theme.zip`, activate it, then run `wp eval-file sandbox/seed.php` (or recreate pages by inserting the "StandbyPRIME - ..." patterns).

## Migrate to the hosted server

Do this in order:

1. Host: install WordPress (latest), PHP 8.1+, free SSL.
2. Appearance > Themes > Add New > Upload > `standbyprime-theme.zip` > Activate.
3. Pages: either
   - In the sandbox run Tools > Export > Pages, then on the host Tools > Import > WordPress, or
   - On the host create pages and insert patterns from the inserter (Patterns > StandbyPRIME): Home, Services, Plans, About, Contact.
4. Settings > Reading: set Home to the static page "Home". Settings > Permalinks: Post name.
5. Replace placeholders: phone `(555) 555-0100`, email `service@example.com`, plan prices `$XXX`, owner bio, hours, brands, coverage area (search the theme and pages for these).
6. Replace the demo contact form (a plain HTML form that only shows an alert) with a real form plugin, e.g. WPForms Lite or Contact Form 7, and route to Steven's email.
7. Settings > Reading: untick "Discourage search engines" at launch (the seed turns it on).
8. Add: logo/favicon (Appearance > Editor), Google Business Profile, real photos, SEO plugin, backups, security plugin, SMTP for form email.

Internal links in content are root-relative (`/contact/`), so they work on a domain root with no search-replace. Only the sandbox shim handles Playground's sub-path.

## Live SEO settings (set in WordPress, not in the theme)

Updated 12/27/2026 for 24/7 emergency service. WordPress adds the site name after each title (the tagline on Home).

| Page | Title | Description |
|---|---|---|
| Home | StandbyPRIME 24/7 Emergency Service | Home generator repair and maintenance in Richmond, VA and surrounding areas. 24/7 emergency service: call or text (804) 312-7473. |
| Services | 24/7 Generator Repair Services in Richmond, VA | Standby and portable generator repair, load testing, battery and transfer switch service in Richmond, VA. 24/7 emergency service. |
| Contact | 24/7 Generator Service in Richmond, VA: Contact Us | Request generator repair or maintenance in Richmond, VA. For 24/7 emergency service call or text (804) 312-7473, or send details online. |

These three pages also have matching Open Graph titles and descriptions. The site has no LocalBusiness structured data yet.

## Claims and details to confirm with Steven before launch

- Name spelling: StandbyPRIME (project title in Claude says "StanbyPRIME").
- Service list, "All Major Brands", coverage area. (Hours are Mon-Fri 8:00 AM-5:00 PM with 24/7 emergency service, set by David 12/27/2026.)
- Licensing/insurance: deliberately not claimed on the site. Add once confirmed.
- No testimonials included (none exist yet). Add real ones only.

## Untested

Built and linted offline: PHP syntax, JSON, and block-comment balance are verified; the Playground boot, theme rendering and Site Editor behavior have not been run. First thing to check on first load: header navigation shows 5 pages, home hero renders, `/contact/` link works.
