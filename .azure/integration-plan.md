# Integration hand-off

## Application
- Laravel SSR project root: `.`
- Backend run: `php artisan serve --host=0.0.0.0 --port=8000`
- Frontend run: `npm run dev` from project root (Vite host is enabled in `vite.config.js`)
- Frontend build: `npm run build`
- Backend build: `composer install`
- Health/smoke path: `GET /` (renders the Blade landing page; no JSON API)
- Frontend view: `resources/views/welcome.blade.php`
- Styles/scripts: `resources/css/app.css`, `resources/js/app.js`

## Data/API
- API routes: `GET /` — responsive bakery landing page, HTTP 200.
- `/#menu`, `/#tentang`, and `/#lokasi` are in-page anchors, not server endpoints.
- Frontend/backend are the same Laravel application; no API client seam, mock client, mock datasets, or duplicated client types exist.
- Database: none required. No schema migrations or seed data; explicitly do not add seed data.

## Services
- Azure services: none (static brochure content only).
- Essential services: none.
- Enhancements: none.
