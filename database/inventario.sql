-- =====================================================================
--  Base de datos: inventario
--  RECONSTRUIDA a partir del codigo de la aplicacion (2026-12-20).
--
--  No es un respaldo: tablas, columnas y procedimientos se dedujeron de
--  lo que el codigo envia y lee. Los nombres de columnas y de resultados
--  coinciden con lo que usa la app; los tipos de dato, longitudes y
--  algunas reglas internas de los procedimientos son la mejor estimacion.
--  Revisar las secciones marcadas con "SUPUESTO".
--
--  Uso:  mysql -u root -p < database/inventario.sql
--  (borra y vuelve a crear la base `inventario`)
-- =====================================================================

DROP DATABASE IF EXISTS inventario;
CREATE DATABASE inventario CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE inventario;

-- ---------------------------------------------------------------------
--  CATALOGOS
-- ---------------------------------------------------------------------

-- Tipo de usuario (empleados.id_usuario): 1 = admin, 2 = externo/area, 3 = sistema
CREATE TABLE tipos_usuario (
    id_usuario  TINYINT UNSIGNED PRIMARY KEY,
    tipo        VARCHAR(30) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE direcciones (
    idDireccion INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Nombre      VARCHAR(150) NOT NULL,
    clave       VARCHAR(20)  NULL
) ENGINE=InnoDB;

CREATE TABLE departamentos (
    idDepto     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idDireccion INT UNSIGNED NOT NULL,
    Nombre      VARCHAR(150) NOT NULL,
    clave       VARCHAR(20)  NULL,
    CONSTRAINT fk_depto_direccion FOREIGN KEY (idDireccion) REFERENCES direcciones (idDireccion)
) ENGINE=InnoDB;

-- Areas que atienden requerimientos externos. Hay ids con reglas fijas en el codigo:
--   4 = revisa/aprueba con cuentas (ve todo lo REVISADO)
--   5 = aprueba directo al revisar
--   8 = no tiene bandeja de pendientes
--   9 = aprobacion final ("Finalizar")
CREATE TABLE areas (
    idArea      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    area        VARCHAR(150) NOT NULL,
    responsable VARCHAR(150) NULL
) ENGINE=InnoDB;

-- Proyectos FIPROTUR (requerimientos tipo FIPROTUR)
CREATE TABLE catalogo_fiprotur (
    idServicio  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    proyecto    VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Categorias de productos (inventario de consumibles)
CREATE TABLE categorias (
    id_cat      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Categorias de bienes (activo fijo / resguardos)
-- SUPUESTO: la app usa los mismos nombres de columna que `categorias`;
-- pudieron ser una sola tabla. Se separan porque son catalogos distintos.
CREATE TABLE categorias_bienes (
    id_cat      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
--  EMPLEADOS / USUARIOS
-- ---------------------------------------------------------------------

CREATE TABLE empleados (
    idEmpleado  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    NumEmp      VARCHAR(20)  NOT NULL,
    Nombre      VARCHAR(100) NOT NULL,
    Apaterno    VARCHAR(100) NOT NULL,
    Amaterno    VARCHAR(100) NULL,
    idDireccion INT UNSIGNED NULL,
    idDepto     INT UNSIGNED NULL,
    idArea      INT UNSIGNED NULL,
    puesto      VARCHAR(150) NULL,
    plaza       VARCHAR(100) NULL,
    foto        VARCHAR(100) NOT NULL DEFAULT 'no-foto',
    email       VARCHAR(150) NOT NULL,
    contrasenia VARCHAR(255) NOT NULL,                 -- hash de password_hash()
    id_usuario  TINYINT UNSIGNED NOT NULL DEFAULT 2,   -- tipos_usuario
    activo      CHAR(1)  NOT NULL DEFAULT 's',         -- 's' / 'n'
    Nuevo       TINYINT(1) NOT NULL DEFAULT 1,         -- 1 = debe cambiar contraseña
    UNIQUE KEY uk_empleados_numemp (NumEmp),
    UNIQUE KEY uk_empleados_email (email),
    CONSTRAINT fk_emp_direccion FOREIGN KEY (idDireccion) REFERENCES direcciones (idDireccion),
    CONSTRAINT fk_emp_depto     FOREIGN KEY (idDepto)     REFERENCES departamentos (idDepto),
    CONSTRAINT fk_emp_area      FOREIGN KEY (idArea)      REFERENCES areas (idArea),
    CONSTRAINT fk_emp_tipo      FOREIGN KEY (id_usuario)  REFERENCES tipos_usuario (id_usuario)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
--  INVENTARIO DE CONSUMIBLES: productos, ordenes de compra, requerimientos
-- ---------------------------------------------------------------------

CREATE TABLE productos (
    id_prod      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    clave        VARCHAR(50)  NOT NULL,
    descripcion  VARCHAR(255) NOT NULL,
    tipo_unidad  VARCHAR(50)  NOT NULL,
    saldo_actual INT NOT NULL DEFAULT 0,
    activo       VARCHAR(2) NOT NULL DEFAULT 'si',     -- 'si' / 'no'
    id_cat       INT UNSIGNED NOT NULL,
    KEY ix_productos_clave (clave),
    CONSTRAINT fk_prod_cat FOREIGN KEY (id_cat) REFERENCES categorias (id_cat)
) ENGINE=InnoDB;

-- Cada renglon = un producto de una orden de compra (num_orden agrupa)
CREATE TABLE orden_compra (
    id_orden    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    num_orden   VARCHAR(50) NOT NULL,
    id_prod     INT UNSIGNED NOT NULL,
    cantidad    INT NOT NULL,
    fecha       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY ix_orden_num (num_orden),
    CONSTRAINT fk_orden_prod FOREIGN KEY (id_prod) REFERENCES productos (id_prod)
) ENGINE=InnoDB;

-- Requerimiento interno de material (lo pide un empleado, lo entrega admin/sistema)
CREATE TABLE requerimiento (
    id_req        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idEmpleado    INT UNSIGNED NOT NULL,
    observacion   TEXT NULL,
    fecha         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estatus       VARCHAR(20) NOT NULL DEFAULT 'proceso',   -- 'proceso' / 'completo'
    fecha_entrega DATETIME NULL,
    KEY ix_req_estatus (estatus),
    CONSTRAINT fk_req_emp FOREIGN KEY (idEmpleado) REFERENCES empleados (idEmpleado)
) ENGINE=InnoDB;

-- Productos de cada requerimiento (la app los lee con SELECT * FROM movimientos)
CREATE TABLE movimientos (
    id_mov    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_req    INT UNSIGNED NOT NULL,
    id_prod   INT UNSIGNED NOT NULL,
    cantidad  INT NOT NULL,
    KEY ix_mov_req (id_req),
    CONSTRAINT fk_mov_req  FOREIGN KEY (id_req)  REFERENCES requerimiento (id_req) ON DELETE CASCADE,
    CONSTRAINT fk_mov_prod FOREIGN KEY (id_prod) REFERENCES productos (id_prod)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
--  BIENES (activo fijo) Y RESGUARDOS
-- ---------------------------------------------------------------------

CREATE TABLE bienes (
    id_bien       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_cat        INT UNSIGNED NULL,
    etiqueta      VARCHAR(50)  NOT NULL,
    descripcion   VARCHAR(255) NOT NULL,
    comentarios   VARCHAR(255) NULL,
    serie         VARCHAR(100) NULL,
    fabricante    VARCHAR(100) NULL,
    modelo        VARCHAR(100) NULL,
    fecha_factura DATE NULL,
    factura       VARCHAR(50)  NULL,
    proveedor     VARCHAR(150) NULL,
    orden_compra  VARCHAR(50)  NULL,
    idEmpleado    INT UNSIGNED NULL,                   -- resguardante actual
    ubicacion     VARCHAR(150) NULL,
    observaciones VARCHAR(255) NULL,
    activo        TINYINT(1) NOT NULL DEFAULT 1,       -- 1 = activo, 0 = baja
    KEY ix_bienes_etiqueta (etiqueta),
    KEY ix_bienes_emp (idEmpleado),
    CONSTRAINT fk_bien_cat FOREIGN KEY (id_cat)     REFERENCES categorias_bienes (id_cat),
    CONSTRAINT fk_bien_emp FOREIGN KEY (idEmpleado) REFERENCES empleados (idEmpleado)
) ENGINE=InnoDB;

-- Encabezado de cada traspaso de resguardo
CREATE TABLE historial_bienes (
    id_historial  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    fecha         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    observaciones TEXT NULL
) ENGINE=InnoDB;

-- Bienes de cada traspaso (de quien a quien)
CREATE TABLE movimientos_bienes (
    id_mov_bien        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_bien            INT UNSIGNED NOT NULL,
    id_historial       INT UNSIGNED NOT NULL,
    empleado_anterior  INT UNSIGNED NULL,
    empleado_nuevo     INT UNSIGNED NOT NULL,
    KEY ix_movb_hist (id_historial),
    CONSTRAINT fk_movb_bien FOREIGN KEY (id_bien)           REFERENCES bienes (id_bien),
    CONSTRAINT fk_movb_hist FOREIGN KEY (id_historial)      REFERENCES historial_bienes (id_historial) ON DELETE CASCADE,
    CONSTRAINT fk_movb_ant  FOREIGN KEY (empleado_anterior) REFERENCES empleados (idEmpleado),
    CONSTRAINT fk_movb_nvo  FOREIGN KEY (empleado_nuevo)    REFERENCES empleados (idEmpleado)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
--  REQUERIMIENTOS EXTERNOS (GEQ / FIPROTUR)
--  Flujo: RECIBIDO -> REVISADO -> APROBADO -> FINALIZADO   (o RECHAZADO)
-- ---------------------------------------------------------------------

CREATE TABLE externos (
    idExterno        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,   -- "folio"
    idEmpleado       INT UNSIGNED NOT NULL,                     -- solicitante
    tipo             VARCHAR(10) NOT NULL,                      -- 'GEQ' / 'FIPROTUR'
    presupuesto      DECIMAL(14,2) NOT NULL DEFAULT 0,
    justificacion    TEXT NOT NULL,
    estatus          VARCHAR(15) NOT NULL DEFAULT 'RECIBIDO',
    nombre_contacto  VARCHAR(150) NULL,
    numero_contacto  VARCHAR(50)  NULL,
    idArea           INT UNSIGNED NOT NULL,                     -- area designada
    idServicio       INT UNSIGNED NULL,                         -- proyecto (solo FIPROTUR)
    reunion          VARCHAR(255) NULL,                         -- solo FIPROTUR
    archivo          VARCHAR(255) NOT NULL DEFAULT 'NA',        -- archivo en static/documentos
    observaciones    TEXT NULL,                                 -- motivo de rechazo
    fecha_recibido   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_revisado   DATETIME NULL,
    fecha_aprobado   DATETIME NULL,
    fecha_finalizado DATETIME NULL,
    KEY ix_ext_estatus (estatus),
    KEY ix_ext_area (idArea, estatus),
    KEY ix_ext_emp (idEmpleado),
    CONSTRAINT fk_ext_emp  FOREIGN KEY (idEmpleado) REFERENCES empleados (idEmpleado),
    CONSTRAINT fk_ext_area FOREIGN KEY (idArea)     REFERENCES areas (idArea),
    CONSTRAINT fk_ext_serv FOREIGN KEY (idServicio) REFERENCES catalogo_fiprotur (idServicio)
) ENGINE=InnoDB;

CREATE TABLE externo_descripcion (
    idDescripcion INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idExterno     INT UNSIGNED NOT NULL,
    contenido     TEXT NOT NULL,
    KEY ix_desc_ext (idExterno),
    CONSTRAINT fk_desc_ext FOREIGN KEY (idExterno) REFERENCES externos (idExterno) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Cuentas y montos que asigna el area 4 al aprobar
CREATE TABLE externo_cuentas (
    idCuenta  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idExterno INT UNSIGNED NOT NULL,
    cuenta    VARCHAR(100) NOT NULL,
    monto     DECIMAL(14,2) NOT NULL DEFAULT 0,
    KEY ix_cta_ext (idExterno),
    CONSTRAINT fk_cta_ext FOREIGN KEY (idExterno) REFERENCES externos (idExterno) ON DELETE CASCADE
) ENGINE=InnoDB;


-- =====================================================================
--  PROCEDIMIENTOS ALMACENADOS (67, los mismos nombres y parametros que usa la app)
-- =====================================================================
DELIMITER $$

-- ------------------------------ LOGIN ------------------------------

CREATE PROCEDURE login(IN p_correo VARCHAR(150))
BEGIN
    SELECT e.idEmpleado, e.NumEmp, e.Nombre, e.Apaterno, e.Amaterno, e.foto,
           e.contrasenia, e.activo, e.id_usuario, e.idArea, e.Nuevo,
           d.Nombre  AS dir_nombre, d.clave  AS dir_clave,
           de.Nombre AS de_nombre,  de.clave AS de_clave
      FROM empleados e
      LEFT JOIN direcciones   d  ON d.idDireccion = e.idDireccion
      LEFT JOIN departamentos de ON de.idDepto    = e.idDepto
     WHERE e.email = p_correo
     LIMIT 1;
END$$

CREATE PROCEDURE cambiar_password(IN p_password VARCHAR(255), IN p_idEmpleado INT)
BEGIN
    UPDATE empleados SET contrasenia = p_password, Nuevo = 0 WHERE idEmpleado = p_idEmpleado;
END$$

-- ---------------------------- USUARIOS -----------------------------

CREATE PROCEDURE alta_usuario(
    IN p_numEmp VARCHAR(20), IN p_idDireccion INT, IN p_nombre VARCHAR(100),
    IN p_apaterno VARCHAR(100), IN p_amaterno VARCHAR(100), IN p_idDepto INT,
    IN p_puesto VARCHAR(150), IN p_foto VARCHAR(100), IN p_plaza VARCHAR(100),
    IN p_id_usuario INT, IN p_contrasenia VARCHAR(255), IN p_correo VARCHAR(150),
    IN p_idArea INT)
BEGIN
    INSERT INTO empleados (NumEmp, idDireccion, Nombre, Apaterno, Amaterno, idDepto, puesto,
                           foto, plaza, id_usuario, contrasenia, email, idArea, activo, Nuevo)
    VALUES (p_numEmp, NULLIF(p_idDireccion, 0), p_nombre, p_apaterno, p_amaterno, NULLIF(p_idDepto, 0),
            p_puesto, IFNULL(NULLIF(p_foto, ''), 'no-foto'), p_plaza, p_id_usuario, p_contrasenia,
            p_correo, NULLIF(p_idArea, 0), 's', 1);
END$$

-- Nunca devuelve la contraseña
CREATE PROCEDURE cargar_usuarios()
BEGIN
    SELECT idEmpleado, NumEmp, Nombre, Apaterno, Amaterno, puesto, email, idArea, id_usuario, activo
      FROM empleados
     ORDER BY Apaterno, Amaterno, Nombre;
END$$

CREATE PROCEDURE detalle_usuario(IN p_idEmpleado INT)
BEGIN
    SELECT idEmpleado, NumEmp, Nombre, Apaterno, Amaterno, idDireccion, idDepto, idArea,
           puesto, plaza, foto, email, id_usuario, activo
      FROM empleados
     WHERE idEmpleado = p_idEmpleado;
END$$

CREATE PROCEDURE modificar_empleado(
    IN p_idEmpleado INT, IN p_numEmp VARCHAR(20), IN p_idDireccion INT, IN p_nombre VARCHAR(100),
    IN p_apaterno VARCHAR(100), IN p_amaterno VARCHAR(100), IN p_idDepto INT, IN p_puesto VARCHAR(150),
    IN p_foto VARCHAR(100), IN p_plaza VARCHAR(100), IN p_id_usuario INT, IN p_correo VARCHAR(150),
    IN p_idArea INT)
BEGIN
    UPDATE empleados
       SET NumEmp = p_numEmp, idDireccion = NULLIF(p_idDireccion, 0), Nombre = p_nombre,
           Apaterno = p_apaterno, Amaterno = p_amaterno, idDepto = NULLIF(p_idDepto, 0),
           puesto = p_puesto, foto = IFNULL(NULLIF(p_foto, ''), foto), plaza = p_plaza,
           id_usuario = p_id_usuario, email = p_correo, idArea = NULLIF(p_idArea, 0)
     WHERE idEmpleado = p_idEmpleado;
END$$

CREATE PROCEDURE baja_empleado(IN p_numEmp VARCHAR(20))
BEGIN
    UPDATE empleados SET activo = 'n' WHERE NumEmp = p_numEmp;
END$$

CREATE PROCEDURE activar_empleado(IN p_numEmp VARCHAR(20))
BEGIN
    UPDATE empleados SET activo = 's' WHERE NumEmp = p_numEmp;
END$$

CREATE PROCEDURE ver_direcciones()
BEGIN
    SELECT idDireccion, Nombre, clave FROM direcciones ORDER BY Nombre;
END$$

CREATE PROCEDURE ver_departamento(IN p_idDireccion INT)
BEGIN
    SELECT idDepto, Nombre, clave FROM departamentos WHERE idDireccion = p_idDireccion ORDER BY Nombre;
END$$

-- -------------------- INVENTARIO DE PRODUCTOS ----------------------

CREATE PROCEDURE inventario_completo()
BEGIN
    SELECT p.id_prod, p.clave, p.descripcion, p.tipo_unidad, p.saldo_actual, p.activo,
           p.id_cat, c.nombre AS nombre_cat
      FROM productos p
      JOIN categorias c ON c.id_cat = p.id_cat
     ORDER BY p.descripcion;
END$$

CREATE PROCEDURE inventario_activo()
BEGIN
    SELECT p.id_prod, p.clave, p.descripcion, p.tipo_unidad, p.saldo_actual, p.activo,
           p.id_cat, c.nombre AS nombre_cat
      FROM productos p
      JOIN categorias c ON c.id_cat = p.id_cat
     WHERE p.activo = 'si'
     ORDER BY p.descripcion;
END$$

CREATE PROCEDURE inventario_inactivo()
BEGIN
    SELECT p.id_prod, p.clave, p.descripcion, p.tipo_unidad, p.saldo_actual, p.activo,
           p.id_cat, c.nombre AS nombre_cat
      FROM productos p
      JOIN categorias c ON c.id_cat = p.id_cat
     WHERE p.activo = 'no'
     ORDER BY p.descripcion;
END$$

CREATE PROCEDURE detalle_producto(IN p_id_prod INT)
BEGIN
    SELECT p.id_prod, p.clave, p.descripcion, p.tipo_unidad, p.saldo_actual, p.activo,
           p.id_cat, c.nombre
      FROM productos p
      JOIN categorias c ON c.id_cat = p.id_cat
     WHERE p.id_prod = p_id_prod;
END$$

CREATE PROCEDURE ver_categorias()
BEGIN
    SELECT id_cat, nombre FROM categorias ORDER BY nombre;
END$$

CREATE PROCEDURE modificar_producto(
    IN p_id_prod INT, IN p_clave VARCHAR(50), IN p_descripcion VARCHAR(255),
    IN p_tipo_unidad VARCHAR(50), IN p_saldo INT, IN p_id_cat INT)
BEGIN
    UPDATE productos
       SET clave = p_clave, descripcion = p_descripcion, tipo_unidad = p_tipo_unidad,
           saldo_actual = p_saldo, id_cat = p_id_cat
     WHERE id_prod = p_id_prod;
END$$

CREATE PROCEDURE activar_producto(IN p_id_prod INT)
BEGIN
    UPDATE productos SET activo = 'si' WHERE id_prod = p_id_prod;
END$$

CREATE PROCEDURE baja_producto(IN p_id_prod INT)
BEGIN
    UPDATE productos SET activo = 'no' WHERE id_prod = p_id_prod;
END$$

-- Alta de producto nuevo con su existencia inicial.
-- SUPUESTO: la cantidad inicial se registra tambien como renglon de la orden de compra.
CREATE PROCEDURE alta_producto(
    IN p_num_orden VARCHAR(50), IN p_clave VARCHAR(50), IN p_descripcion VARCHAR(255),
    IN p_id_cat INT, IN p_tipo_unidad VARCHAR(50), IN p_cantidad INT)
BEGIN
    DECLARE v_id INT;
    INSERT INTO productos (clave, descripcion, tipo_unidad, saldo_actual, activo, id_cat)
    VALUES (p_clave, p_descripcion, p_tipo_unidad, p_cantidad, 'si', p_id_cat);
    SET v_id = LAST_INSERT_ID();
    IF p_num_orden IS NOT NULL AND p_num_orden <> '' THEN
        INSERT INTO orden_compra (num_orden, id_prod, cantidad) VALUES (p_num_orden, v_id, p_cantidad);
    END IF;
END$$

-- --------------------------- ORDEN DE COMPRA -------------------------

-- SUPUESTO: una orden de compra suma la cantidad al saldo del producto.
CREATE PROCEDURE nueva_orden(IN p_id_prod INT, IN p_num_orden VARCHAR(50), IN p_cantidad INT)
BEGIN
    INSERT INTO orden_compra (num_orden, id_prod, cantidad) VALUES (p_num_orden, p_id_prod, p_cantidad);
    UPDATE productos SET saldo_actual = saldo_actual + p_cantidad WHERE id_prod = p_id_prod;
END$$

CREATE PROCEDURE ordenes_completas()
BEGIN
    SELECT num_orden, DATE_FORMAT(MIN(fecha), '%d/%m/%Y') AS fecha
      FROM orden_compra
     GROUP BY num_orden
     ORDER BY MIN(fecha) DESC;
END$$

CREATE PROCEDURE detalle_orden(IN p_num_orden VARCHAR(50))
BEGIN
    SELECT o.num_orden, DATE_FORMAT(o.fecha, '%d/%m/%Y') AS fecha,
           p.id_prod, p.clave, p.descripcion, o.cantidad
      FROM orden_compra o
      JOIN productos p ON p.id_prod = o.id_prod
     WHERE o.num_orden = p_num_orden
     ORDER BY o.id_orden;
END$$

-- --------------------- REQUERIMIENTOS INTERNOS -----------------------

-- Devuelve el id nuevo (la app lee $row->id_req)
CREATE PROCEDURE guardar_req(IN p_idEmpleado INT, IN p_obs TEXT)
BEGIN
    INSERT INTO requerimiento (idEmpleado, observacion, fecha, estatus)
    VALUES (p_idEmpleado, p_obs, NOW(), 'proceso');
    SELECT LAST_INSERT_ID() AS id_req;
END$$

CREATE PROCEDURE guardar_mov(IN p_id_req INT, IN p_id_prod INT, IN p_cantidad INT)
BEGIN
    INSERT INTO movimientos (id_req, id_prod, cantidad) VALUES (p_id_req, p_id_prod, p_cantidad);
END$$

CREATE PROCEDURE ver_req_persona(IN p_idEmpleado INT)
BEGIN
    SELECT id_req, DATE_FORMAT(fecha, '%d/%m/%Y') AS fecha, observacion, estatus
      FROM requerimiento
     WHERE idEmpleado = p_idEmpleado
     ORDER BY id_req DESC;
END$$

CREATE PROCEDURE cargar_req_pendientes()
BEGIN
    SELECT r.id_req, DATE_FORMAT(r.fecha, '%d/%m/%Y') AS fecha, r.estatus, r.observacion,
           e.Nombre, e.Apaterno, e.Amaterno
      FROM requerimiento r
      JOIN empleados e ON e.idEmpleado = r.idEmpleado
     WHERE r.estatus = 'proceso'
     ORDER BY r.id_req;
END$$

CREATE PROCEDURE cargar_req()
BEGIN
    SELECT r.id_req, DATE_FORMAT(r.fecha, '%d/%m/%Y') AS fecha, r.estatus, r.observacion,
           e.Nombre, e.Apaterno, e.Amaterno
      FROM requerimiento r
      JOIN empleados e ON e.idEmpleado = r.idEmpleado
     ORDER BY r.id_req DESC;
END$$

CREATE PROCEDURE detalle_req(IN p_id_req INT)
BEGIN
    SELECT r.id_req, DATE_FORMAT(r.fecha, '%d/%m/%Y') AS fecha, r.observacion, r.estatus,
           e.Nombre, e.Apaterno, e.Amaterno,
           p.id_prod, p.clave, p.descripcion, p.saldo_actual, m.cantidad
      FROM requerimiento r
      JOIN empleados e   ON e.idEmpleado = r.idEmpleado
      JOIN movimientos m ON m.id_req     = r.id_req
      JOIN productos p   ON p.id_prod    = m.id_prod
     WHERE r.id_req = p_id_req
     ORDER BY m.id_mov;
END$$

CREATE PROCEDURE detalle_req_pdf(IN p_id_req INT)
BEGIN
    SELECT r.id_req, DATE_FORMAT(r.fecha, '%d/%m/%Y') AS fecha, r.observacion,
           e.Nombre, e.Apaterno, e.Amaterno, d.Nombre AS nombre_dir,
           p.clave, p.descripcion, m.cantidad
      FROM requerimiento r
      JOIN empleados e   ON e.idEmpleado = r.idEmpleado
      LEFT JOIN direcciones d ON d.idDireccion = e.idDireccion
      JOIN movimientos m ON m.id_req  = r.id_req
      JOIN productos p   ON p.id_prod = m.id_prod
     WHERE r.id_req = p_id_req
     ORDER BY m.id_mov;
END$$

CREATE PROCEDURE actualizar_cantidad(IN p_id_req INT, IN p_id_prod INT, IN p_cantidad INT)
BEGIN
    UPDATE movimientos SET cantidad = p_cantidad WHERE id_req = p_id_req AND id_prod = p_id_prod;
END$$

CREATE PROCEDURE grafica_1()
BEGIN
    SELECT SUM(estatus = 'completo') AS completo,
           SUM(estatus = 'proceso')  AS proceso
      FROM requerimiento;
END$$

-- ------------------------------ BIENES -------------------------------

CREATE PROCEDURE detalle_bien(IN p_id_bien INT)
BEGIN
    SELECT b.id_bien, b.id_cat, b.etiqueta, b.descripcion, b.comentarios, b.serie, b.fabricante,
           b.modelo, b.fecha_factura, b.factura, b.proveedor, b.orden_compra, b.idEmpleado,
           b.ubicacion, b.observaciones,
           CONCAT_WS(' ', e.Nombre, e.Apaterno, e.Amaterno) AS resguardante
      FROM bienes b
      LEFT JOIN empleados e ON e.idEmpleado = b.idEmpleado
     WHERE b.id_bien = p_id_bien;
END$$

CREATE PROCEDURE bienes_empleado(IN p_idEmpleado INT)
BEGIN
    SELECT id_bien, etiqueta, descripcion, serie, fabricante, modelo, comentarios
      FROM bienes
     WHERE idEmpleado = p_idEmpleado AND activo = 1
     ORDER BY etiqueta;
END$$

CREATE PROCEDURE bienes_empleado_pdf(IN p_idEmpleado INT)
BEGIN
    SELECT b.etiqueta, b.descripcion, b.serie, b.fabricante, b.modelo, b.comentarios,
           e.NumEmp, CONCAT_WS(' ', e.Nombre, e.Apaterno, e.Amaterno) AS empleado,
           de.clave AS CLAVE, de.Nombre AS nombre_depto
      FROM bienes b
      JOIN empleados e ON e.idEmpleado = b.idEmpleado
      LEFT JOIN departamentos de ON de.idDepto = e.idDepto
     WHERE b.idEmpleado = p_idEmpleado AND b.activo = 1
     ORDER BY b.etiqueta;
END$$

CREATE PROCEDURE cargar_historial_bienes()
BEGIN
    SELECT id_historial, DATE_FORMAT(fecha, '%d/%m/%Y %H:%i') AS fecha_formato, observaciones
      FROM historial_bienes
     ORDER BY id_historial DESC;
END$$

-- Devuelve el id nuevo (la app lee $row->id_historial)
CREATE PROCEDURE guardar_historial_completo(IN p_obs TEXT)
BEGIN
    INSERT INTO historial_bienes (fecha, observaciones) VALUES (NOW(), p_obs);
    SELECT LAST_INSERT_ID() AS id_historial;
END$$

CREATE PROCEDURE guardar_mov_bienes(IN p_id_bien INT, IN p_id_historial INT,
                                    IN p_empleado_anterior INT, IN p_empleado_nuevo INT)
BEGIN
    INSERT INTO movimientos_bienes (id_bien, id_historial, empleado_anterior, empleado_nuevo)
    VALUES (p_id_bien, p_id_historial, NULLIF(p_empleado_anterior, 0), p_empleado_nuevo);
END$$

CREATE PROCEDURE cambiar_bienes(IN p_idEmpleado INT, IN p_id_bien INT)
BEGIN
    UPDATE bienes SET idEmpleado = p_idEmpleado WHERE id_bien = p_id_bien;
END$$

-- observaciones = del bien (renglones del PDF); obs_historial = del traspaso
CREATE PROCEDURE cargar_detalle_historial(IN p_id_historial INT)
BEGIN
    SELECT h.id_historial, DATE_FORMAT(h.fecha, '%d/%m/%Y') AS fecha,
           h.observaciones AS obs_historial,
           b.etiqueta, b.descripcion, b.observaciones,
           CONCAT_WS(' ', ea.Nombre, ea.Apaterno, ea.Amaterno) AS empleado_anterior,
           CONCAT_WS(' ', en.Nombre, en.Apaterno, en.Amaterno) AS empleado_nuevo,
           ea.NumEmp AS NumEmp_anterior, en.NumEmp AS NumEmp_nuevo,
           da.Nombre AS dir_anterior,     dn.Nombre AS dir_nuevo
      FROM historial_bienes h
      JOIN movimientos_bienes m ON m.id_historial = h.id_historial
      JOIN bienes b             ON b.id_bien      = m.id_bien
      LEFT JOIN empleados ea    ON ea.idEmpleado  = m.empleado_anterior
      LEFT JOIN empleados en    ON en.idEmpleado  = m.empleado_nuevo
      LEFT JOIN direcciones da  ON da.idDireccion = ea.idDireccion
      LEFT JOIN direcciones dn  ON dn.idDireccion = en.idDireccion
     WHERE h.id_historial = p_id_historial
     ORDER BY m.id_mov_bien;
END$$

CREATE PROCEDURE baja_bien(IN p_id_bien INT, IN p_comentarios VARCHAR(255))
BEGIN
    UPDATE bienes SET activo = 0, comentarios = p_comentarios WHERE id_bien = p_id_bien;
END$$

CREATE PROCEDURE agregar_bien(
    IN p_id_cat INT, IN p_etiqueta VARCHAR(50), IN p_descripcion VARCHAR(255), IN p_comentarios VARCHAR(255),
    IN p_serie VARCHAR(100), IN p_fabricante VARCHAR(100), IN p_modelo VARCHAR(100), IN p_fecha_factura VARCHAR(20),
    IN p_factura VARCHAR(50), IN p_proveedor VARCHAR(150), IN p_orden_compra VARCHAR(50), IN p_idEmpleado INT,
    IN p_ubicacion VARCHAR(150), IN p_observaciones VARCHAR(255))
BEGIN
    INSERT INTO bienes (id_cat, etiqueta, descripcion, comentarios, serie, fabricante, modelo, fecha_factura,
                        factura, proveedor, orden_compra, idEmpleado, ubicacion, observaciones, activo)
    VALUES (NULLIF(p_id_cat, 0), p_etiqueta, p_descripcion, p_comentarios, p_serie, p_fabricante, p_modelo,
            NULLIF(p_fecha_factura, ''), p_factura, p_proveedor, p_orden_compra, NULLIF(p_idEmpleado, 0),
            p_ubicacion, p_observaciones, 1);
END$$

CREATE PROCEDURE categoria_bienes()
BEGIN
    SELECT id_cat, nombre FROM categorias_bienes ORDER BY nombre;
END$$

CREATE PROCEDURE modificar_bien(
    IN p_id_bien INT, IN p_etiqueta VARCHAR(50), IN p_id_cat INT, IN p_descripcion VARCHAR(255),
    IN p_comentarios VARCHAR(255), IN p_fabricante VARCHAR(100), IN p_modelo VARCHAR(100), IN p_serie VARCHAR(100),
    IN p_factura VARCHAR(50), IN p_fecha_factura VARCHAR(20), IN p_proveedor VARCHAR(150),
    IN p_orden_compra VARCHAR(50), IN p_ubicacion VARCHAR(150), IN p_observaciones VARCHAR(255))
BEGIN
    UPDATE bienes
       SET etiqueta = p_etiqueta, id_cat = NULLIF(p_id_cat, 0), descripcion = p_descripcion,
           comentarios = p_comentarios, fabricante = p_fabricante, modelo = p_modelo, serie = p_serie,
           factura = p_factura, fecha_factura = NULLIF(p_fecha_factura, ''), proveedor = p_proveedor,
           orden_compra = p_orden_compra, ubicacion = p_ubicacion, observaciones = p_observaciones
     WHERE id_bien = p_id_bien;
END$$

-- ---------------------- REQUERIMIENTOS EXTERNOS ----------------------

-- Devuelve el folio nuevo (la app lee $row->idExterno)
CREATE PROCEDURE alta_externo_geq(
    IN p_idEmpleado INT, IN p_presupuesto DECIMAL(14,2), IN p_justificacion TEXT, IN p_estatus VARCHAR(15),
    IN p_nombreC VARCHAR(150), IN p_numeroC VARCHAR(50), IN p_idArea INT, IN p_archivo VARCHAR(255))
BEGIN
    INSERT INTO externos (idEmpleado, tipo, presupuesto, justificacion, estatus, nombre_contacto,
                          numero_contacto, idArea, archivo, fecha_recibido,
                          fecha_revisado)
    VALUES (p_idEmpleado, 'GEQ', p_presupuesto, p_justificacion, p_estatus, p_nombreC,
            p_numeroC, p_idArea, IFNULL(p_archivo, 'NA'), NOW(),
            IF(p_estatus = 'REVISADO', NOW(), NULL));
    SELECT LAST_INSERT_ID() AS idExterno;
END$$

CREATE PROCEDURE alta_externo_fiprotur(
    IN p_idEmpleado INT, IN p_presupuesto DECIMAL(14,2), IN p_justificacion TEXT, IN p_estatus VARCHAR(15),
    IN p_nombreC VARCHAR(150), IN p_numeroC VARCHAR(50), IN p_reunion VARCHAR(255), IN p_idServicio INT,
    IN p_idArea INT, IN p_archivo VARCHAR(255))
BEGIN
    INSERT INTO externos (idEmpleado, tipo, presupuesto, justificacion, estatus, nombre_contacto,
                          numero_contacto, reunion, idServicio, idArea, archivo, fecha_recibido,
                          fecha_revisado)
    VALUES (p_idEmpleado, 'FIPROTUR', p_presupuesto, p_justificacion, p_estatus, p_nombreC,
            p_numeroC, p_reunion, NULLIF(p_idServicio, 0), p_idArea, IFNULL(p_archivo, 'NA'), NOW(),
            IF(p_estatus = 'REVISADO', NOW(), NULL));
    SELECT LAST_INSERT_ID() AS idExterno;
END$$

CREATE PROCEDURE guardar_desc(IN p_idExterno INT, IN p_contenido TEXT)
BEGIN
    INSERT INTO externo_descripcion (idExterno, contenido) VALUES (p_idExterno, p_contenido);
END$$

-- Historial propio del solicitante
CREATE PROCEDURE externo_persona(IN p_idEmpleado INT)
BEGIN
    SELECT idExterno, tipo, justificacion, estatus,
           DATE_FORMAT(fecha_recibido, '%d/%m/%Y') AS fecha_formato
      FROM externos
     WHERE idEmpleado = p_idEmpleado
     ORDER BY idExterno DESC;
END$$

CREATE PROCEDURE externo_persona_rechazado(IN p_idEmpleado INT)
BEGIN
    SELECT idExterno, tipo, estatus, observaciones,
           DATE_FORMAT(fecha_recibido, '%d/%m/%Y') AS fecha_formato
      FROM externos
     WHERE idEmpleado = p_idEmpleado AND estatus = 'RECHAZADO'
     ORDER BY idExterno DESC;
END$$

-- Todos los requerimientos (area 9 "Finalizar" y reporte general de sistema)
CREATE PROCEDURE externo_todos()
BEGIN
    SELECT x.idExterno, x.tipo, x.estatus,
           DATE_FORMAT(x.fecha_recibido, '%d/%m/%Y') AS fecha_recibido,
           CONCAT_WS(' ', e.Nombre, e.Apaterno, e.Amaterno) AS nombre_completo,
           a.area,
           LEFT(x.justificacion, 120) AS resumen
      FROM externos x
      JOIN empleados e ON e.idEmpleado = x.idEmpleado
      JOIN areas a     ON a.idArea     = x.idArea
     ORDER BY x.idExterno DESC;
END$$

-- Una fila por descripcion (la app toma los datos generales de la primera fila
-- y usa todas las filas como lista de descripciones)
CREATE PROCEDURE cargar_detalle_externo(IN p_idExterno INT)
BEGIN
    SELECT x.idExterno, x.idEmpleado, x.tipo, x.estatus, x.presupuesto,
           CONCAT('$', FORMAT(x.presupuesto, 2)) AS presupuesto_formato,
           x.justificacion, x.nombre_contacto, x.numero_contacto, x.idArea, x.idServicio,
           x.archivo, x.observaciones, x.reunion,
           x.fecha_recibido,
           DATE_FORMAT(x.fecha_recibido, '%d/%m/%Y') AS fecha_recibido_formato,
           DATE_FORMAT(x.fecha_revisado, '%d/%m/%Y') AS fecha_revisado,
           DATE_FORMAT(x.fecha_aprobado, '%d/%m/%Y') AS fecha_aprobado,
           CONCAT_WS(' ', e.Nombre, e.Apaterno, e.Amaterno) AS nombre_empleado,
           d.Nombre AS direccion,
           a.area   AS area_designada,
           f.proyecto AS nombre_proyecto,
           ds.idDescripcion, ds.contenido AS descripcion
      FROM externos x
      JOIN empleados e              ON e.idEmpleado  = x.idEmpleado
      LEFT JOIN direcciones d       ON d.idDireccion = e.idDireccion
      LEFT JOIN areas a             ON a.idArea      = x.idArea
      LEFT JOIN catalogo_fiprotur f ON f.idServicio  = x.idServicio
      LEFT JOIN externo_descripcion ds ON ds.idExterno = x.idExterno
     WHERE x.idExterno = p_idExterno
     ORDER BY ds.idDescripcion;
END$$

CREATE PROCEDURE ver_catalogo_fiprotur()
BEGIN
    SELECT idServicio, proyecto FROM catalogo_fiprotur ORDER BY proyecto;
END$$

CREATE PROCEDURE cargar_cuentas(IN p_idExterno INT)
BEGIN
    SELECT cuenta, monto FROM externo_cuentas WHERE idExterno = p_idExterno ORDER BY idCuenta;
END$$

CREATE PROCEDURE ver_areas()
BEGIN
    SELECT idArea, area, responsable FROM areas ORDER BY area;
END$$

-- Bandeja "Pendientes" de un area: lo que le llego y aun no revisa
CREATE PROCEDURE consulta_area(IN p_idArea INT)
BEGIN
    SELECT x.idExterno, x.estatus, x.tipo,
           CONCAT_WS(' ', e.Nombre, e.Apaterno, e.Amaterno) AS solicitante,
           DATE_FORMAT(x.fecha_recibido, '%d/%m/%Y') AS fecha_formato
      FROM externos x
      JOIN empleados e ON e.idEmpleado = x.idEmpleado
     WHERE x.idArea = p_idArea AND x.estatus = 'RECIBIDO'
     ORDER BY x.idExterno;
END$$

-- Bandeja del area 4: todo lo REVISADO de cualquier area
CREATE PROCEDURE consulta_area_revisado()
BEGIN
    SELECT x.idExterno, x.estatus, x.tipo,
           CONCAT_WS(' ', e.Nombre, e.Apaterno, e.Amaterno) AS solicitante,
           DATE_FORMAT(x.fecha_recibido, '%d/%m/%Y') AS fecha_formato
      FROM externos x
      JOIN empleados e ON e.idEmpleado = x.idEmpleado
     WHERE x.estatus = 'REVISADO'
     ORDER BY x.idExterno;
END$$

CREATE PROCEDURE rechazar_externo(IN p_idExterno INT, IN p_obs TEXT)
BEGIN
    UPDATE externos SET estatus = 'RECHAZADO', observaciones = p_obs
     WHERE idExterno = p_idExterno AND estatus IN ('RECIBIDO', 'REVISADO');
END$$

CREATE PROCEDURE revisar_externo(IN p_idExterno INT)
BEGIN
    UPDATE externos SET estatus = 'REVISADO', fecha_revisado = NOW()
     WHERE idExterno = p_idExterno AND estatus = 'RECIBIDO';
END$$

-- La usan el area 5 (al revisar) y el area 4 (al aprobar con cuentas)
CREATE PROCEDURE aprobar_externo(IN p_idExterno INT)
BEGIN
    UPDATE externos
       SET estatus = 'APROBADO', fecha_aprobado = NOW(),
           fecha_revisado = IFNULL(fecha_revisado, NOW())
     WHERE idExterno = p_idExterno AND estatus IN ('RECIBIDO', 'REVISADO');
END$$

CREATE PROCEDURE aprobar_cuentas(IN p_idExterno INT, IN p_cuenta VARCHAR(100), IN p_monto DECIMAL(14,2))
BEGIN
    INSERT INTO externo_cuentas (idExterno, cuenta, monto) VALUES (p_idExterno, p_cuenta, p_monto);
END$$

-- Reenvio de un requerimiento rechazado. 'NA' en archivo = conservar el anterior.
CREATE PROCEDURE update_externo(
    IN p_idExterno INT, IN p_idArea INT, IN p_presupuesto DECIMAL(14,2), IN p_justificacion TEXT,
    IN p_estatus VARCHAR(15), IN p_nombreC VARCHAR(150), IN p_numeroC VARCHAR(50), IN p_archivo VARCHAR(255))
BEGIN
    UPDATE externos
       SET idArea = p_idArea, presupuesto = p_presupuesto, justificacion = p_justificacion,
           estatus = p_estatus, nombre_contacto = p_nombreC, numero_contacto = p_numeroC,
           archivo = IF(p_archivo IS NULL OR p_archivo = 'NA', archivo, p_archivo),
           fecha_recibido = NOW(), fecha_revisado = IF(p_estatus = 'REVISADO', NOW(), NULL),
           fecha_aprobado = NULL
     WHERE idExterno = p_idExterno AND estatus = 'RECHAZADO';
END$$

CREATE PROCEDURE update_externo_fiprotur(
    IN p_idExterno INT, IN p_idArea INT, IN p_idServicio INT, IN p_presupuesto DECIMAL(14,2),
    IN p_justificacion TEXT, IN p_estatus VARCHAR(15), IN p_nombreC VARCHAR(150), IN p_numeroC VARCHAR(50),
    IN p_archivo VARCHAR(255))
BEGIN
    UPDATE externos
       SET idArea = p_idArea, idServicio = NULLIF(p_idServicio, 0), presupuesto = p_presupuesto,
           justificacion = p_justificacion, estatus = p_estatus, nombre_contacto = p_nombreC,
           numero_contacto = p_numeroC,
           archivo = IF(p_archivo IS NULL OR p_archivo = 'NA', archivo, p_archivo),
           fecha_recibido = NOW(), fecha_revisado = IF(p_estatus = 'REVISADO', NOW(), NULL),
           fecha_aprobado = NULL
     WHERE idExterno = p_idExterno AND estatus = 'RECHAZADO';
END$$

CREATE PROCEDURE update_descripcion_externo(IN p_idDescripcion INT, IN p_contenido TEXT)
BEGIN
    UPDATE externo_descripcion SET contenido = p_contenido WHERE idDescripcion = p_idDescripcion;
END$$

CREATE PROCEDURE aprobacion_final(IN p_idExterno INT)
BEGIN
    UPDATE externos SET estatus = 'FINALIZADO', fecha_finalizado = NOW()
     WHERE idExterno = p_idExterno AND estatus = 'APROBADO';
END$$

-- "Historial asignados": todo lo que se le asigno al area
CREATE PROCEDURE cargar_historial_area(IN p_idArea INT)
BEGIN
    SELECT x.idExterno AS folio, x.idExterno, x.tipo, x.estatus,
           CONCAT_WS(' ', e.Nombre, e.Apaterno, e.Amaterno) AS solicitante,
           DATE_FORMAT(x.fecha_recibido, '%d/%m/%Y') AS fecha_formato
      FROM externos x
      JOIN empleados e ON e.idEmpleado = x.idEmpleado
     WHERE x.idArea = p_idArea
     ORDER BY x.idExterno DESC;
END$$

CREATE PROCEDURE eliminar_externo(IN p_idExterno INT)
BEGIN
    -- descripciones y cuentas se borran por ON DELETE CASCADE
    DELETE FROM externos WHERE idExterno = p_idExterno;
END$$

-- Totales por estatus (grafica de sistema)
CREATE PROCEDURE grafica_admvos()
BEGIN
    SELECT SUM(estatus = 'RECIBIDO')   AS recibido,
           SUM(estatus = 'REVISADO')   AS revisado,
           SUM(estatus = 'APROBADO')   AS aprobado,
           SUM(estatus = 'FINALIZADO') AS finalizado,
           SUM(estatus = 'RECHAZADO')  AS rechazado
      FROM externos;
END$$

-- Totales por area y estatus
CREATE PROCEDURE grafica_2()
BEGIN
    SELECT a.area,
           COALESCE(SUM(x.estatus = 'RECIBIDO'), 0)   AS recibido,
           COALESCE(SUM(x.estatus = 'REVISADO'), 0)   AS revisado,
           COALESCE(SUM(x.estatus = 'APROBADO'), 0)   AS aprobado,
           COALESCE(SUM(x.estatus = 'FINALIZADO'), 0) AS finalizado,
           COALESCE(SUM(x.estatus = 'RECHAZADO'), 0)  AS rechazado
      FROM areas a
      LEFT JOIN externos x ON x.idArea = a.idArea
     GROUP BY a.idArea, a.area
     ORDER BY a.area;
END$$

DELIMITER ;


-- =====================================================================
--  DATOS INICIALES
--  Catalogos minimos para poder entrar. Reemplazar con los datos reales.
-- =====================================================================

INSERT INTO tipos_usuario (id_usuario, tipo) VALUES
    (1, 'Administrador'),
    (2, 'Area / Externo'),
    (3, 'Sistema');

-- SUPUESTO: nombres de ejemplo. Los ids 4, 5, 8 y 9 tienen reglas en el codigo
-- (ver comentario de la tabla `areas`); conservar esos ids con el area correcta.
INSERT INTO areas (idArea, area, responsable) VALUES
    (1, 'AREA 1 (CAPTURAR NOMBRE)', NULL),
    (2, 'AREA 2 (CAPTURAR NOMBRE)', NULL),
    (3, 'AREA 3 (CAPTURAR NOMBRE)', NULL),
    (4, 'AREA 4 - REVISION Y CUENTAS', NULL),
    (5, 'AREA 5 - APROBACION DIRECTA', NULL),
    (6, 'AREA 6 (CAPTURAR NOMBRE)', NULL),
    (7, 'AREA 7 (CAPTURAR NOMBRE)', NULL),
    (8, 'AREA 8 - SIN BANDEJA DE PENDIENTES', NULL),
    (9, 'AREA 9 - APROBACION FINAL', NULL);

INSERT INTO direcciones (idDireccion, Nombre, clave) VALUES (1, 'DIRECCION (CAPTURAR)', 'DIR');
INSERT INTO departamentos (idDepto, idDireccion, Nombre, clave) VALUES (1, 1, 'DEPARTAMENTO (CAPTURAR)', 'DEP');

-- Usuario administrador inicial.
-- Contraseña: la misma por defecto que usa alta_usuario en la app ("turismo").
-- Nuevo = 1 obliga a cambiarla en el primer inicio de sesion.
INSERT INTO empleados (NumEmp, Nombre, Apaterno, Amaterno, idDireccion, idDepto, idArea, puesto,
                       email, contrasenia, id_usuario, activo, Nuevo)
VALUES ('0001', 'ADMINISTRADOR', 'SISTEMA', NULL, 1, 1, NULL, 'ADMINISTRADOR',
        'admin@cambiar.local', '$2y$10$bls08EDd4iPYVBBcbk/queZQkdMeeAswc8mnawRtMxWkohGa07egu', 1, 's', 1);
