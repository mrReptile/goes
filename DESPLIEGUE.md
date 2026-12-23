# Deployment: updating production to `v1`

Generated 2026-12-21 by comparing the 2023 version (`0926521`) with the current working folder, **including changes not committed yet**.
It assumes the server runs `0926521`. If someone edited files directly on the server, compare them first: those edits would be overwritten.

## Steps

### 1. Before
- [ ] Commit today's work, so what is uploaded matches a commit.
- [ ] Ask whether anyone uses Bienes / Patrimonio in production. If so, set `MOSTRAR_PATRIMONIO` to `TRUE` in `application/config/constants.php`.
- [ ] Back up the production database: `mysqldump --routines --triggers inventario > respaldo.sql`
- [ ] Back up the whole app folder, including `static/documentos`.
- [ ] Compare the server's files with `0926521` to find edits made directly there.

### 2. Try it next to the live version
- [ ] Copy the live app to a second folder on the server and upload the files below into it.
- [ ] Point its `database.php` to a COPY of the production database, and its `base_url` in `config.php` to the new folder.
- [ ] Test each role: admin, sistema, normal area, area 4, area 5, area 9 (checklist in `PENDIENTES.md`).
- [ ] Put a test `.php` in its `static/documentos/` and open its URL: it must answer 403. Also open a real PDF: it must work. Delete the test file.

### 3. Replace the live version (outside working hours)
- [ ] Take a fresh backup of the database and `static/documentos`.
- [ ] Upload the files below, keeping the same paths, and delete the ones listed under "Delete".
- [ ] Set `CI_ENV=production` on the server (`SetEnv CI_ENV production`), if it is not set.
- [ ] `log_threshold = 1` in the server's `config.php`; `application/logs/` and `application/cache/` writable by Apache.
- [ ] Log in with each role. Users with the page open need to reload it.

### 4. If something fails
- [ ] Restore the app folder from the backup. The new version does not change the database structure, so the old code keeps working.

### 5. After
- [ ] Change the database password (it is in the git history) and update `database.php` on the server.
- [ ] Look for `.php`, `.phtml` or `.phar` files in the server's `static/documentos/` uploaded before this fix.

## Do NOT upload
- `application/config/database.php`, `application/config/config.php`: keep the server's own (not changed in `v1`).
- `application/config/development/`: local settings and test accounts.
- `database/`: the production database stays as it is; these scripts are for the local copy and sample data.
- The contents of `static/documentos/`, except its `.htaccess`.
- `.git/`, `.gitignore`, `*.md`.
- `Claude outputs/`: screenshots of the redesign.

## Files to upload: 155 (8 new, 147 modified)
**N** = new, **M** = modified.

### `application/config/` (1)
- [ ] M `constants.php`

### `application/controllers/` (6)
- [ ] M `Consulta_externo.php`
- [ ] M `Inicio.php`
- [ ] M `Inventario.php`
- [ ] M `Requerimiento.php`
- [ ] M `Requerimiento_externo.php`
- [ ] M `login.php`

### `application/controllers/admin/` (11)
- [ ] M `Agregar.php`
- [ ] M `Bienes_admin.php`
- [ ] M `Inicio_admin.php`
- [ ] M `Inventario_admin.php`
- [ ] M `Inventario_inactivo.php`
- [ ] M `Orden_compra.php`
- [ ] M `Pdf.php`
- [ ] M `Requerimiento.php`
- [ ] M `Usuarios_admin.php`
- [ ] M `consulta_externo_admin.php`
- [ ] M `externo_admin.php`

### `application/controllers/sistema/` (12)
- [ ] M `Agregar_inventario.php`
- [ ] M `Agregar_sistema.php`
- [ ] M `Bienes_sistema.php`
- [ ] M `Inicio_sistema.php`
- [ ] M `Inventario_inactivo.php`
- [ ] M `Inventario_sistema.php`
- [ ] M `Orden_compra.php`
- [ ] M `Pdf.php`
- [ ] M `Requerimiento.php`
- [ ] M `Usuarios_sistema.php`
- [ ] M `consulta_externo_sistema.php`
- [ ] M `externo_sistema.php`

### `application/core/` (1)
- [ ] N `MY_Controller.php`

### `application/models/` (4)
- [ ] M `Bienes_model.php`
- [ ] M `Externo_model.php`
- [ ] M `Login_model.php`
- [ ] M `Requerimiento_model.php`

### `application/views/` (14)
- [ ] M `Consulta_externo_view.php`
- [ ] M `cambiar_password_view.php`
- [ ] M `completo_view.php`
- [ ] M `error_404.php`
- [ ] M `externo_area_view.php`
- [ ] M `finalizar_view.php`
- [ ] M `historial_area_view.php`
- [ ] M `inicio_view.php`
- [ ] M `login_view.php`
- [ ] M `rechazado_area_view.php`
- [ ] M `req_fiprotur_view.php`
- [ ] M `requerimiento_externo_view.php`
- [ ] M `requerimiento_view.php`
- [ ] M `requerimientos_proceso_view.php`

### `application/views/admin/` (20)
- [ ] M `admin_inicio_view.php`
- [ ] M `agregar_resguardo_admin_view.php`
- [ ] M `agregar_view.php`
- [ ] M `bienes_admin_view.php`
- [ ] M `cambio_admin_view.php`
- [ ] M `completo_admin_view.php`
- [ ] M `externo_area_admin_view.php`
- [ ] M `fiprotur_admin_view.php`
- [ ] M `geq_admin_view.php`
- [ ] M `historial_resguardo_admin_view.php`
- [ ] M `historial_view.php`
- [ ] M `inventario_admin_view.php`
- [ ] M `inventario_inactivo_view.php`
- [ ] M `orden_compra_view.php`
- [ ] M `ordenes_view.php`
- [ ] M `rechazado_admin_view.php`
- [ ] M `req_pendientes_view.php`
- [ ] M `requerimiento_view.php`
- [ ] N `todos_admin_view.php`
- [ ] M `transferir_admin_view.php`

### `application/views/plantillas/` (7)
- [ ] M `ayuda.php`
- [ ] M `footer.php`
- [ ] M `header.php`
- [ ] M `headerBar.php`
- [ ] M `sideBar.php`
- [ ] M `sideBar_admin.php`
- [ ] M `sideBar_sistema.php`

### `application/views/sistema/` (22)
- [ ] M `agregar_inventario_view.php`
- [ ] M `agregar_resguardo_view.php`
- [ ] M `agregar_sistema_view.php`
- [ ] M `bienes_sistema_view.php`
- [ ] M `cambio_sistema_view.php`
- [ ] M `completo_sistema_view.php`
- [ ] M `externo_area_sistema_view.php`
- [ ] M `fiprotur_sistema_view.php`
- [ ] M `geq_sistema_view.php`
- [ ] M `historial_resguardo_view.php`
- [ ] M `historial_sistema_view.php`
- [ ] M `inactivo_sistema_view.php`
- [ ] M `inicio_sistema_view.php`
- [ ] M `inventario_sistema_view.php`
- [ ] M `orden_compra_view.php`
- [ ] M `ordenes_view.php`
- [ ] M `rechazado_sistema_view.php`
- [ ] M `reporte_general_view.php`
- [ ] M `req_pendientes_view.php`
- [ ] M `requerimiento_view.php`
- [ ] M `transferir_sistema_view.php`
- [ ] M `usuarios_view.php`

### Root folder (1)
- [ ] M `index.php`

### `static/css/app/` (1)
- [ ] N `goes-ui.css`

### `static/documentos/` (1)
- [ ] N `.htaccess`

### `static/js/app/` (3)
- [ ] N `goes-charts.js`
- [ ] N `goes-form.js`
- [ ] N `goes-ui.js`

### `static/js/custom-js/` (51)
- [ ] M `alerta.js`
- [ ] M `alerta_admin.js`
- [ ] M `alta_producto.js`
- [ ] M `alta_producto_admin.js`
- [ ] M `alta_usuario.js`
- [ ] M `bienes_admin.js`
- [ ] M `bienes_sistema.js`
- [ ] M `cambio_admin.js`
- [ ] M `cambio_sistema.js`
- [ ] M `consulta_externo.js`
- [ ] M `consulta_externo_admin.js`
- [ ] M `consulta_externo_sistema.js`
- [ ] M `externo_area.js`
- [ ] M `externo_area_admin.js`
- [ ] M `externo_area_sistema.js`
- [ ] M `finalizar.js`
- [ ] M `historial_area.js`
- [ ] M `historial_area_admin.js`
- [ ] M `historial_area_sistema.js`
- [ ] M `historial_resguardo_admin.js`
- [ ] M `historial_resguardo_sistema.js`
- [ ] M `inicio_admin.js`
- [ ] M `inventario.js`
- [ ] M `inventario_admin.js`
- [ ] M `inventario_inactivo_admin.js`
- [ ] M `inventario_inactivo_sistema.js`
- [ ] M `inventario_sistema.js`
- [ ] M `orden_compra.js`
- [ ] M `orden_compra_sistema.js`
- [ ] M `ordenes_compra.js`
- [ ] M `ordenes_compra_sistema.js`
- [ ] M `rechazado_admin.js`
- [ ] M `rechazado_area.js`
- [ ] M `rechazado_sistema.js`
- [ ] M `reporte_general_sistema.js`
- [ ] M `req_pendientes.js`
- [ ] M `req_pendientes_sistema.js`
- [ ] M `requerimiento.js`
- [ ] M `requerimiento_admin.js`
- [ ] M `requerimiento_externo.js`
- [ ] M `requerimiento_externo_admin.js`
- [ ] M `requerimiento_externo_fiprotur.js`
- [ ] M `requerimiento_externo_sistema.js`
- [ ] M `requerimiento_fiprotur_admin.js`
- [ ] M `requerimiento_fiprotur_sistema.js`
- [ ] M `requerimiento_proceso.js`
- [ ] M `requerimiento_sistema.js`
- [ ] N `todos_admin.js`
- [ ] M `transferir_bienes_admin.js`
- [ ] M `transferir_bienes_sistema.js`
- [ ] M `usuarios.js`

## Delete on the server: 3
- [ ] `application/views/infophp.php`
- [ ] `application/views/sistema/info.php`
- [ ] `static/js/custom-js/inicio_sistema.js`

## Regenerate the list
`git diff --no-renames --name-status 0926521` (plus `git ls-files --others --exclude-standard` for files not committed yet)
