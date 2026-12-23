# Change log: security, database and redesign (Dec 2026)

Record of everything changed in this work session, so the context is not lost.
Checklist of tests still to run: `PENDIENTES.md`.

## State of the repository

- Last commit: `ee16ab8 ajustes` (2026-12-21, pushed to `origin/v1`): sections 1 to 3.7.
- **NOT committed yet**: sections 3.8 to 3.10 (admin home tabs and charts, "Todos" screen, GEQ / FIPROTUR forms,
  menu order, extra sample data), on branch `v1`.
- Backup of the 66 files the redesign overwrote: `Desktop\GOES-backup-antes-rediseno` (same folder structure).
- Redesign package used: `Desktop\GOES-rediseno` (`INSTRUCCIONES.md`, previews, `cambios-vistas.diff`).

---

## 1. Security changes (trace)

### 1.1 Already committed (`1beba1b`)
| Problem | Fix | Files |
| --- | --- | --- |
| Uploads accepted any file type (`allowed_types = "*"`), allowing a `.php` webshell in `static/documentos/` | Only `doc docx xls xlsx ppt pptx csv pdf` | `Consulta_externo.php`, `Requerimiento_externo.php`, `sistema/consulta_externo_sistema.php`, `admin/consulta_externo_admin.php` |
| Uploaded scripts could execute | `static/documentos/.htaccess`: denies php/phtml/phar/cgi…, `php_flag engine off`, `Options -ExecCGI -Indexes` (tested: .php → 403, .pdf → 200) | `static/documentos/.htaccess` (new) |
| `phpinfo()` exposed to users | Removed `Inicio_sistema::info()` and the views `infophp.php`, `sistema/info.php` | controller + deleted views |

### 1.2 CSRF (uncommitted)
- **New `application/core/MY_Controller.php`**: on every POST, if the session has `$_SESSION['token']`,
  requires the same token in POST field `token` or header `X-CSRF-Token` (`hash_equals`).
  - Failure → logged; AJAX gets `403` JSON `{resultado:false, result:false, mensaje:"La solicitud no es válida…"}`;
    normal requests get flash `mensaje_error` + redirect back.
- 28 controllers changed from `extends CI_Controller` to `extends MY_Controller`
  (all except `login.php`, `Logout.php`, `Errors.php`).
- `plantillas/footer.php`: jQuery `ajaxSend` adds `X-CSRF-Token` to same-origin AJAX; a hidden `token`
  input is added to every POST form (on submit, on DOM ready and through `HTMLFormElement.prototype.submit`).
- The token is created at login: `bin2hex(random_bytes(32))`.

### 1.3 IDOR / authorization in external requests (uncommitted)
- `application/controllers/Consulta_externo.php`:
  - helpers `folio_valido` (ctype_digit), `puede_ver` (own request, same area, area 9, or in the user's Pendientes/Historial),
    `en_pendientes`, `es_area_final`, `json_sin_permiso`.
  - `cargar_detalle`, `pdf_fiprotur`, `pdf_geq` → `puede_ver`.
  - State checks: `revisar` only RECIBIDO; `aprobar` only REVISADO; `rechazar_externo` RECIBIDO/REVISADO;
    `reenviar` / `reenviar_fiprotur` only own rejected requests (`enRechazadosEmpleado`) **before** the upload;
    `finalizar`, `cargar_todos`, `aprobacion_final` only area 9 (`aprobacion_final` also requires APROBADO).
- `application/models/Externo_model.php`: `liberarResultados()` (fixes "Commands out of sync" after CALL),
  `datosAcceso`, `folioEnLista`, `enPendientesArea`, `enHistorialArea`, `enRechazadosEmpleado`.

### 1.4 XSS (uncommitted)
- Views (46 files): 158 outputs of session / flashdata wrapped in `html_escape()`.
- `plantillas/footer.php` defines `window.esc` (HTML), `window.escJs` (JS string inside an attribute, used with quotes)
  and `window.escNum` (unquoted numeric argument; anything else becomes `null`).
- `static/js/custom-js/` (50 files): data written with `textContent` instead of `innerHTML`; table cells built
  with `esc()`; onclick arguments with `escNum()` or quoted `escJs()`.
- Later fixes in the same line:
  - `usuarios.js` (`NumEmp`) and `ordenes_compra*.js` (`num_orden`): were passed unquoted
    (`confirmar_baja(0001)` → `1`; `DEMO-01` → `null`). Now quoted `escJs()`. This was the cause of
    "cannot deactivate a user".
  - 13 onclick args using `esc(elemento.id_prod / id_req)` changed to `escNum()` (inventory and warehouse-request grids).
- Server-side DataTables (`admin/Bienes_admin.php`, `sistema/Bienes_sistema.php` → `cargar_datos`):
  `html_escape` on cells, `js_num()` / `js_str()` for onclick arguments, JSON content type.
- Typo `'applicaton/json'` fixed in `admin/Agregar.php`, `sistema/Agregar_inventario.php`.
- Redesign helper `goes-ui.js` only builds HTML from fixed word lists and always escapes with `esc()`;
  toasts, tooltips and the confirm dialog use `.text()` (never HTML from the server).

### 1.5 Login hardening (uncommitted)
- `application/controllers/login.php` (rewritten):
  - Brute-force limit with the file cache (`application/cache`): 5 failures per e-mail, 30 per IP, in 15 minutes.
  - Rejects empty / non-string input; `sess_regenerate(TRUE)` after a successful login (session fixation).
  - Unknown user type destroys the session.
  - `nuevo_password`: requires the pending session + token; password 8–72 characters, confirmation must match;
    regenerates the session afterwards.
- `application/models/Login_model.php`: same message for wrong e-mail or password ("Error en correo o contraseña");
  a dummy bcrypt hash (`HASH_FALSO`) so unknown e-mails take the same time; "Usuario inactivo" only after a correct password.
- `cambiar_password_view.php`: fields `password` + `password_confirmar` (minlength 8, maxlength 72).

### 1.6 Other security-related notes
- `.gitignore` (new): `application/cache/*`, `application/logs/*` (except `index.html`) and
  `application/config/development/` (local DB settings, never deploy).
- `index.php` (development only): hides `E_DEPRECATED` notices; CodeIgniter 3 on PHP 8.2 printed them before
  the headers and broke session/redirects. Real errors are still shown.
- Background form submit (see 3.6) keeps the CSRF token (form field + header) and only navigates when the
  server sends the user to the login (expired session).

### 1.8 Found while testing the approval flows (2026-12-21)
| Problem (legacy code) | Fix | Files |
| --- | --- | --- |
| Accepting a warehouse request twice (double-click, two admins) deducted the stock twice and still said "aceptado" | `aceptarRequerimiento` runs in a transaction, locks the request (`FOR UPDATE`) and only works while it is `proceso` | `models/Requerimiento_model.php` |
| Accepting could leave negative stock | Refuses when any product has less stock than requested, naming the product and both quantities | same |
| "Ajustar cantidad" accepted 0, negatives, text, and already delivered requests | Controllers require positive integers; model only edits requests in `proceso` | `controllers/admin/Requerimiento.php`, `controllers/sistema/Requerimiento.php`, model |
| Approval accounts (`cuenta_monto`) stayed in the session after approving, so the next folio got the previous folio's accounts | Cleared after a successful approval and every time the approval dialog opens | `controllers/Consulta_externo.php`, `externo_area.js?v=2` |

### 1.7 Still open (see `PENDIENTES.md` for the full list)
- Production runs without `CI_ENV=production` (development mode: errors shown on screen). Set it on the server,
  and do not copy `application/config/development/` there.
- The main `config/database.php` keeps the production credentials in the repo; move them out of git and rotate them.
- Admin views post to some `sistema/` and user controllers (e.g. `admin/bienes_admin_view` → `sistema/Bienes_sistema::baja_bien`,
  `admin/externo_area_admin_view` → `Consulta_externo::aprobar`). Check that each controller allows that role.
- Fonts load from Google (`header.php`); without internet the default font is used.

---

## 2. Database

- The original database was lost. Rebuilt script: `database/inventario.sql`
  (18 tables, all 67 stored procedures, seed: user types 1–3, areas 1–9 with placeholder names,
  one direction/department and the admin user `admin@cambiar.local`, which must change its password on first login).
  Lines marked `SUPUESTO` are guessed rules; review them against the real data.
- Local test data for the general report: `database/datos_prueba_reporte.sql`
  (9 `DEMO-` employees that cannot log in, 3 `[DEMO]` FIPROTUR projects, 36 requests).
  Remove it with `database/quitar_datos_prueba.sql`. **Never load it in production.**
- Local development DB settings: `application/config/development/database.php` (root, no password, `inventario`)
  and `application/config/development/config.php` (`base_url = http://localhost/goes/`). Ignored by git.
- Local users: `admin@cambiar.local` (admin) and `sistema@cambiar.local` (sistema), both with the app's default
  new-user password and forced change on first login.

---

## 3. Functional / UI changes

### 3.1 DataTables performance
- 46 JS files: rows are added in a loop and the table is drawn **once** (was one draw per row → freezes with 300+ rows).
- `footer.php`: `deferRender: true` as a DataTables default. Measured: 300 rows 354 ms → 11 ms; 1,000 rows 1.9 s → 34 ms.
- Fixed duplicate rows on reload in `requerimiento_proceso.js` and `inventario.js` (they did not clear the table).

### 3.2 Redesign (from `Desktop\GOES-rediseno`)
- New `static/css/app/goes-ui.css` and `static/js/app/goes-ui.js` (loaded last), 62 updated views,
  responsive charts (`inicio_admin.js`, `inicio_sistema.js`: `width: null`).
- Fixed: the general report had 8 headers for 9 values (added "Resumen").

### 3.3 Menu
- Mobile: the open drawer now shows the current submenu; the arrow follows the real open state.
- niceScroll is no longer attached to the sidebar (its bar was drawn over the page / in the middle when shrinking);
  native thin scrollbar instead. Duplicate `jquery.nicescroll` include removed from `footer.php`.

### 3.4 Grids
- "Recargar" button next to the search box on every page grid (not in modals or inside forms):
  reloads data only, keeps search and page; respects the inventory category filter.
- Action buttons grouped in one first column "Acciones" (small gap between buttons); other button columns hidden.
  In card view (≤ 767 px) the buttons go at the end of each card.
- Custom animated tooltip on action buttons (text = original column header).
- Delete confirmation dialog before `eliminar…()` / `quitar()` buttons that deleted immediately.
- Animated toasts replace `alertify.success/error/warning/message/notify` and the flash messages.

### 3.5 Forms
- GEQ / FIPROTUR (6 views): full width on screens ≥ 1500 px, columns for requester, request fields,
  descriptions + justification side by side.
- `usuarios.js`: inactive users' rows put the maternal surname under "Puesto" (old bug); now same columns as active users (`usuarios.js?v=2`).
- `sistema/usuarios_view.php`: error message showed `flashdata('mensaje')` (always empty) instead of `mensaje_usuario_2`.

### 3.6 No full-page reload for modal forms
- `goes-ui.js` §8: POST forms inside a modal on grid pages are sent with AJAX (FormData, files included).
  The modal closes, the server's flash message is shown as a toast, and only the grids reload.
  The user stays on the same page even if the controller redirects elsewhere; a redirect to the login navigates.
  Handles both `Location` and `Refresh` redirects.

### 3.7 Approval-flow test fixes (2026-12-21)
- **Patrimonio hidden, not deleted**: constant `MOSTRAR_PATRIMONIO` (FALSE) in `config/constants.php` hides the
  menu section in `sideBar_admin.php` / `sideBar_sistema.php` and the "Bienes" card on the admin home
  (the other cards widen to fill the row). Set it to TRUE when the module is finished; code and routes are untouched.
- Home "Pendientes" popup (`alerta.js`, `alerta_admin.js` `?v=2`) only opens when there is at least one pending request.
- Native `alert()` boxes replaced by toasts (`req_pendientes*.js`, `ordenes_compra*.js`).
- Accepting a warehouse request no longer reloads the page: toast + grid refresh (`req_pendientes*.js?v=3`);
  the controller answers by JSON only (no stale flash message on the next page).
- Modal forms sent in the background keep the dialog open when the server only returned errors
  (e.g. approving without accounts) (`goes-ui.js?v=13`).
- Area 5 approval toast now says "Se ha aprobado el requerimiento" (it approves directly).

### 3.8 Home page charts (2026-12-21, after commit `ee16ab8`)
- The redesign previews drew their own sample charts, so the real ones had kept the old 3D style.
- New `static/js/app/goes-charts.js` (`GoesCharts.cargar / dona / barras`), used by `inicio_admin.js` (`?v=4`).
  Still Google Charts, same data.
- Flat rings with the total in the centre, legend with values, one fixed colour per status, bars with totals,
  redraw on width change, and messages for no data / failed request / no internet.
- **Charts are only for the admin role (tipo 1)**: `grafica_admvos` / `admvos_total` moved from
  `sistema/consulta_externo_sistema` to `admin/consulta_externo_admin`; `inicio_sistema.js` deleted.
- Admin home: tabs "Requerimientos administrativos" (2 charts) and "Almacén" (low-stock table + warehouse ring);
  the shortcut cards were removed. Admin menu: Solicitudes now goes above Almacén. Sistema home: shortcut cards to existing screens instead of charts.
- Low-stock table: scrollable list (`table.goes-list`) with search, lowest stock first, no paging; on phones each
  product is a compact row (name, clave, stock badge). Tabs sit side by side on phones.
- New admin screen "Todos" (`admin/consulta_externo_admin/todos`, `todos_admin.js`): every administrative request,
  read-only (no delete). The other admin lists only show the admin's own requests or their area's.
- Tested with sample data only (desktop and 390 px), not with a logged-in session.

### 3.9 GEQ / FIPROTUR forms keep the data on errors (2026-12-21)
- Cause: the description list is required by the server but the form did not say so, and the empty "Proyecto" option
  passed the browser check; the server then redirected to a blank form.
- New `static/js/app/goes-form.js` (6 views, `form[data-goes-form]`): checks before sending, marks each field, sends in
  the background. `MY_Controller::responder_formulario / errores_formulario` answer JSON with the errors per field;
  without JavaScript the old redirect still works.
- The attachment is saved only when the rest of the form is valid. GEQ budget must now be numeric, like FIPROTUR.
- A user's invalid FIPROTUR used to be sent to the GEQ form without a message: fixed.
- Tested logged in as DEMO-02 (both forms). Admin / sistema use the same code; not clicked through.
- More chart data: `database/datos_prueba_graficas.sql` (70 requests, 14 products, 32 warehouse orders, all DEMO).
  Local database only; removed by `quitar_datos_prueba.sql`.

### 3.10 Last changes of 2026-12-21
- Chart tooltips no longer blink when the mouse is over them (HTML tooltip with `pointer-events: none`).
- `Bienes_model.php`: reads `obs_historial` or, if the database does not return it, `observaciones`.
- New `DESPLIEGUE.md`: steps to update production and the list of files to upload. Regenerate the list if files change.

### Asset versions (cache busting)
`goes-ui.css?v=17`, `goes-ui.js?v=13`, `goes-charts.js?v=2`, `goes-form.js?v=1`. Raise the number after changing either file.

---

## 4. How it was tested (local XAMPP, PHP 8.2, MariaDB 10.4)
- `php -l` on all PHP files and `node --check` on all JS files.
- Stub tests: CSRF/IDOR (25 + 2), login (22), escape helpers (43); real CI DB driver + models against the rebuilt DB (57/57).
- Headless Chrome (DevTools protocol): every menu page for admin, sistema and an area user: no JS errors,
  columns aligned, reload keeps row counts; mobile and desktop screenshots; delete confirm; toasts;
  background submit for user deactivate/activate/edit, product deactivate/activate and expired session.
- Temporary test users / products were always deleted afterwards.

### Approval flow test in Chrome (2026-12-21)
Local accounts used: admin, DEMO-02 (requester, area 2), DEMO-03 (area 3), DEMO-04 (area 4), DEMO-05 (area 5),
DEMO-09 (area 9). Their local test password is in the git-ignored `application/config/development/usuarios_prueba.txt`.
- **Inventario**: create 2 products (with opening stock), purchase order adds stock (20 → 35), employee adds to cart
  and sends request, admin adjusts quantity (0 rejected), accept with too little stock refused, accept OK
  (35 → 33, 10 → 8), second accept refused ("ya fue atendido").
- **Requerimiento administrativo (GEQ)**: create 3 requests; area 3 reviews (PDF preview OK) and rejects one with reason;
  area 3 cannot review another area's folio or one already reviewed; area 4 approval refused without accounts,
  approved with 2 accounts (saved), accounts cleared afterwards; area 9 final approval → FINALIZADO;
  area 5 review → APROBADO directly; requester sees the rejection reason, corrects and resends → RECIBIDO.
- Test data left in place: products `DEMO-*`, categories `[DEMO]`, orders `OC-DEMO-001` / `1002`, requests `[FLUJO]`.
  Remove all of it with `database/quitar_datos_prueba.sql`.

### Found during the flow test but NOT fixed (decide later)
| # | Issue | Where | Notes |
| --- | --- | --- | --- |
| 1 | Purchase order number must be numeric, but the form does not say so; the error is a generic "Se ha encontrado un error en el formulario" | `admin/Orden_compra::guardar_orden`, `orden_compra_view.php` | "Añadir producto" accepts non-numeric order numbers (e.g. `OC-DEMO-001`): the two screens are inconsistent |
| 2 | Final approval (area 9, "Finalizar") is one click with no confirmation | `finalizar.js` → `consulta_externo/aprobacion_final` | Not reversible from the app |
| 3 | No screen to create product categories | — | Only via database; demo ones are in `datos_prueba_reporte.sql` |
| 4 | `eliminar_monto` (clear approval accounts) is a GET request, so it skips the CSRF check | `Consulta_externo::eliminar_monto` | Low impact: only clears the user's own session list |
| 5 | Home "Pendientes" popup shows once per browser (localStorage flag), not once per login/user | `alerta.js`, `alerta_admin.js` | Second user on the same PC does not see it |
| 6 | After a rejected request is resent, `observaciones` still holds the old rejection reason | `reEnviar` / `reEnviarFiprotur` | Reviewers may think it is still rejected |
| 7 | Admin/sistema pending-request views post `aprobar` to the user controller `Consulta_externo` | `externo_area_admin_view.php`, `externo_area_sistema_view.php` | Admin has no area, so approving from there is refused |
| 8 | Warehouse cart and "Mis requerimientos" tables use only ~2/3 of the width | `requerimiento_view.php`, `mis_requerimientos` view | Cosmetic |
| 9 | Accepting a warehouse request asks no confirmation (it deducts stock) | `req_pendientes*.js` | Now safe against double-accept, but still one click |

**Not clicked through in Chrome:** FIPROTUR create/review/approve (same code paths as GEQ), the sistema user's
warehouse pending screen (`req_pendientes_sistema.js`, same model), inventory edit/deactivate (tested in an earlier session).
