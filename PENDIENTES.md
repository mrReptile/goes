# Pendientes: pruebas y problemas de seguridad

Last updated: 2026-12-21 (change log: CAMBIOS.md)

## 0. Deploying over the running server (production has used the 2023 version, `0926521`, for 3 years)

Full steps and the list of files to upload: `DESPLIEGUE.md`.

- [ ] Back up the production database (`mysqldump --routines --triggers`) and the whole app folder, including `static/documentos`.
- [ ] Do NOT run any file of `database/` on the server: production keeps its own database and procedures.
- [ ] Try `v1` in a second folder on the server with a COPY of the production database before replacing anything.
- [ ] Keep the server's own `application/config/database.php` and `config.php`. Do not overwrite `static/documentos` contents.
- [ ] DO copy `application/config/constants.php` (`MOSTRAR_PATRIMONIO`), `application/core/` and `static/documentos/.htaccess`.
- [ ] Ask whether people use Bienes / Patrimonio in production: `v1` hides that menu. If so, set `MOSTRAR_PATRIMONIO` to TRUE.
- [ ] `SetEnv CI_ENV production` on the server only (not in the repo). `application/cache/` must be writable.
- [ ] Turn on `log_threshold = 1` on the server: with 0, blocked logins and CSRF rejections are not logged.

## 1. Tests to run before deploying to production

Test on a copy of production first if possible (same PHP version and a copy of the DB).

### Uploads (`static/documentos`)
- [ ] Upload a PDF/DOCX/XLSX on each form (GEQ, FIPROTUR, resend rejected): it works.
- [ ] Upload a `.php` or `.exe`: it is rejected.
- [ ] On the server: put a test `.php` in `static/documentos/` and open its URL → must give **403**. If it runs, Apache is ignoring `.htaccess` (`AllowOverride`) → ask IT to block it in the main config.
- [ ] If users need to attach images (jpg/png), add them to `allowed_types`.

### CSRF (token on every POST)
- [ ] Click through each role once (admin, sistema, external of a normal area, area 4, area 5, area 9). No action should show "La solicitud no es válida…".
- [ ] Assets: edit, add to cart, deactivate, **CSV import** (resguardo).
- [ ] Users (sistema): edit user, change role, deactivate/activate.
- [ ] Pages left open from before the deploy just need a refresh.

### Access by area (external requests)
- [ ] Normal area: review (RECIBIDO) and reject its own pending requests.
- [ ] Area 4: approve REVISADO requests with accounts/amounts.
- [ ] Area 5: review (it approves directly).
- [ ] Area 9: "Finalizar" screen and final approval of APROBADO requests.
- [ ] Requester: see own history, open PDFs, resend a rejected request.
- [ ] Confirm nobody sees "No tiene permiso" on their own requests. If they do, the `idEmpleado`/`idArea` returned by `cargar_detalle_externo` may not match the session.
- [ ] **Actions that call 2 procedures in a row** (review, approve, reject, view detail): make sure no "Commands out of sync" error appears.

### XSS (escaped output)
- [ ] Look for odd text in tables and modals: `&amp;`, `&quot;`, `&#39;` shown literally.
- [ ] Buttons with names: "cambio de resguardo" and "transferir bienes" (employee with an apostrophe in the name, if one exists).
- [ ] Asset table (server-side): the "add to cart" button sends the correct description.
- [ ] Purchase orders: number and date in the modal.

### Login
- [ ] Normal login for each role.
- [ ] New user (Nuevo=1): forced password change, minimum 8 characters + confirmation, then success message on the login screen.
- [ ] Fail 6 times with the same email → "Demasiados intentos fallidos". Wait 15 min or delete files `application/cache/login_fallos_*` to unlock.
- [ ] **`application/cache/` must be writable by Apache.** If not, the limit silently does not work (an error is written to the CodeIgniter log).

### Redesign (applied 2026-12-21, backup in `Desktop\GOES-backup-antes-rediseno`)
- [ ] Compare each screen with `Desktop\GOES-rediseno\previews\index.html`.
- [ ] Each list: search, paging, every action button and its modal.
- [ ] Forms: GEQ/FIPROTUR (descriptions, attach file, submit), add product, add user (photo), CSV upload, purchase order.
- [ ] Inventory: Excel and PDF export buttons.
- [ ] Mobile (or DevTools at 390 px): ☰ menu, tables as cards, modals fit.
- [ ] Collapse the menu on desktop and reload: it stays collapsed.
- [ ] GEQ / FIPROTUR as admin and sistema: send with missing fields (errors marked, nothing lost), then a correct one.
- [ ] Never run `database/datos_prueba_*.sql` in production.
- [ ] Admin "Todos": the row count equals the total in the home chart; detail, PDF preview and attachment open.
- [ ] Admin home: both tabs show the real numbers and the low-stock table. Sistema home: no charts, the 4 shortcuts open.
- [ ] General report (sistema): the new "Resumen" column lines up with the data.
- [ ] Fonts come from Google; without internet the default font is used.
- [ ] "Recargar" button on every page grid: reloads the data without reloading the page, keeps the search and the page number. Not shown on grids inside modals or inside forms (GEQ/FIPROTUR description list). Warehouse inventory reloads respecting the category filter.
- [ ] Grids: all action buttons joined in one "Acciones" column at the start (the other button columns are hidden). Check each grid's buttons still work, including Excel/PDF export on inventory.
- [ ] Custom tooltip on action buttons (hover / keyboard focus).
- [ ] Delete confirmation before `eliminar…()` / `quitar()` buttons (Cancel does nothing; Esc or clicking outside cancels).
- [ ] Toasts: every `alertify.success/error` and the flash messages (login included) show as animated toasts at the top right.
- [ ] Forms inside modals (dar de baja/activar, editar, aprobar, rechazar, reenviar, transferir...) are sent in the background: the modal closes, the server message shows as a toast and only the grids reload; the user stays on the same page even if the controller redirects elsewhere. Only a redirect to the login (expired session) navigates. Try each one, including file uploads in "Editar y reenviar" and the user photo.
- [ ] Usuarios: deactivate / activate an employee whose number has leading zeros or letters (was broken: the number was passed unquoted). Same fix for purchase-order numbers.
- [ ] GEQ / FIPROTUR forms on screens ≥ 1500 px: full width, requester on one row, descriptions and justification side by side.
- Known, not fixed: repeated ids (`obs`, `folio` in pending screens; `comentarios` in assets) and 2 empty help links in `plantillas/ayuda.php`.

### Approval flows (tested locally 2026-12-21, see CAMBIOS.md)
- [ ] Repeat on the server with real users: warehouse request → adjust → accept (stock goes down once).
- [ ] GEQ / FIPROTUR: area review → area 4 approval with accounts → area 9 final; rejection and resend.
- [ ] FIPROTUR path was not clicked through (same code as GEQ); also check `sistema/` warehouse pending screen.
- [ ] Order numbers in "Orden de compra" must be numeric (legacy rule) but the form does not say so.
- [ ] No screen to create product categories: add them in the database (or build a small screen).
- [ ] Turn `MOSTRAR_PATRIMONIO` on when the Bienes module is finished.
- [ ] Decide on the other "found but NOT fixed" items (table at the end of CAMBIOS.md): confirm on final approval / accept,
      `eliminar_monto` by GET, popup once per browser, old rejection reason kept after resend, admin views posting to user controller.

### Large tables (DataTables)
- [ ] Open the screens with the most data (history, inventory, all requests in area 9, users) and confirm they load fast and sorting/search/paging work.
- [ ] Tables update correctly after an action (review, approve, delete).

## Database (rebuilt 2026-12-20)

`database/inventario.sql` was **rebuilt from the code**, not restored from a backup. Structure and the 67 procedures are verified against the real models, but the **data is gone** unless production still has it.

- [ ] **First check whether production (10.1.29.197) still has the `inventario` database.** If it does, take a dump (`mysqldump --routines --triggers inventario > respaldo.sql`). That is the real copy, better than this rebuild.
- [ ] Fill in the real catalogs: `areas` (keep ids 4, 5, 8, 9 with their special roles), `direcciones`, `departamentos`, `categorias`, `categorias_bienes`, `catalogo_fiprotur`.
- [ ] Starter user: `admin@cambiar.local` with the app's default password; the first login forces a change. Change its email and number.
- [ ] Review the sections marked `SUPUESTO` in the script (business rules inferred from the code).
- [ ] Schedule automatic backups so this doesn't happen again.

## 2. Pending critical issues (in priority order)

1. **Database password in git.** `application/config/database.php` has real credentials committed. → Ask whoever manages the DB to change the password, and move it to a file that is not committed.
2. **Uploaded documents committed to git.** `static/documentos/` is in the repo (company documents). → Add it to `.gitignore` and stop tracking it (`git rm -r --cached static/documentos`), keeping the `.htaccess`.
3. **Check production `static/documentos/`** for `.php`, `.phtml` or `.phar` files that may have been uploaded before the fix (possible backdoor).
4. **`CI_ENV=production` on the server.** Today errors show users file paths and DB details. → `SetEnv CI_ENV production`.
5. **No HTTPS.** Passwords and sessions travel in plain text on the network. → Ask IT for a certificate (an internal one is fine).
6. **Check the `cargar_usuarios` procedure** does not return the `contrasenia` column (it would be sent to the browser).
7. **Backups:** confirm the DB and `static/documentos` are backed up and that a restore works.

## 3. Improvements (not urgent)

- `encryption_key` is empty in `config.php`.
- CodeIgniter 3 does not fully support PHP 8.2 (deprecation notices). Plan a migration to CodeIgniter 4 eventually.
- Many duplicated admin/sistema controllers and JS files: merge them gradually.
- The tables' Spanish translation is loaded from the internet (`cdn.datatables.net`). If the office has no internet, tables can take longer to load. Download the file and serve it locally.
- Project README: installation, roles/areas, and the request flow (RECIBIDO → REVISADO → APROBADO → final).
- Commit messages that describe the change.

## Already done (pending deploy)

- Uploads restricted to documents + `.htaccess` blocking scripts in `static/documentos`.
- `phpinfo()` removed.
- CSRF protection on every POST (`application/core/MY_Controller.php` + `plantillas/footer.php`).
- Access by area/requester on external requests (`Consulta_externo.php`).
- XSS escaping in views, JS and the server-built asset table.
- Login: attempt limit, uniform messages, new session ID, stronger password change.
- Large tables: one draw per load instead of one per row, plus `deferRender`.
