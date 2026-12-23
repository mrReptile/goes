-- Más datos de PRUEBA para las gráficas de inicio, "Todos" y "Productos con pocas unidades".
-- Ejecutar DESPUÉS de datos_prueba_reporte.sql y solo en la base local. Se puede repetir: no duplica.
-- Todo queda ligado a empleados / productos / proyectos DEMO: se quita con database/quitar_datos_prueba.sql
USE inventario;
SET NAMES utf8mb4;
START TRANSACTION;

-- Borra solo lo que creó este mismo archivo
DELETE FROM externos WHERE numero_contacto = 'graficas@demo.local';
DELETE FROM requerimiento WHERE observacion LIKE '[DEMO-GRAFICAS]%';
DELETE p FROM productos p LEFT JOIN movimientos m ON m.id_prod = p.id_prod LEFT JOIN orden_compra o ON o.id_prod = p.id_prod WHERE p.clave LIKE 'DEMO-G%' AND m.id_mov IS NULL AND o.id_orden IS NULL;

SELECT MIN(idServicio) INTO @p1 FROM catalogo_fiprotur WHERE proyecto LIKE '[DEMO]%';

-- Requerimientos administrativos
INSERT INTO externos (idEmpleado,tipo,presupuesto,justificacion,estatus,nombre_contacto,numero_contacto,idArea,idServicio,reunion,observaciones,fecha_recibido,fecha_revisado,fecha_aprobado,fecha_finalizado)
SELECT e.idEmpleado,t.tipo,t.pres,t.jus,t.est,'Contacto de prueba','graficas@demo.local',t.area,IF(t.proy IS NULL,NULL,@p1 + t.proy - 1),t.reu,t.obs,t.f1,t.f2,t.f3,t.f4
  FROM (
    SELECT 'DEMO-09' AS emp, 'FIPROTUR' AS tipo, 120000 AS pres, 'Señalización de senderos en la Sierra Gorda.' AS jus, 'APROBADO' AS est, 4 AS area, 1 AS proy, 'CUARTA' AS reu, NULL AS obs, '2026-01-22 14:43:00' AS f1, '2026-01-26 14:43:00' AS f2, '2026-01-29 14:43:00' AS f3, NULL AS f4
    UNION ALL SELECT 'DEMO-06', 'GEQ', 185000, 'Compra de equipo fotográfico para el banco de imágenes del estado.', 'FINALIZADO', 4, NULL, NULL, NULL, '2026-01-24 11:46:00', '2026-01-27 11:46:00', '2026-01-31 11:46:00', '2026-02-01 11:46:00'
    UNION ALL SELECT 'DEMO-08', 'GEQ', 28600, 'Señalización de senderos en la Sierra Gorda.', 'APROBADO', 3, NULL, NULL, NULL, '2026-02-02 17:18:00', '2026-02-05 17:18:00', '2026-02-08 17:18:00', NULL
    UNION ALL SELECT 'DEMO-01', 'GEQ', 9800, 'Renta de mobiliario y sonido para la presentación de la ruta del queso y el vino.', 'FINALIZADO', 6, NULL, NULL, NULL, '2026-02-03 13:59:00', '2026-02-05 13:59:00', '2026-02-07 13:59:00', '2026-02-08 13:59:00'
    UNION ALL SELECT 'DEMO-01', 'GEQ', 46000, 'Mantenimiento de los módulos de información turística.', 'FINALIZADO', 1, NULL, NULL, NULL, '2026-02-06 17:03:00', '2026-02-09 17:03:00', '2026-02-12 17:03:00', '2026-02-13 17:03:00'
    UNION ALL SELECT 'DEMO-09', 'FIPROTUR', 9800, 'Servicio de traducción de guías turísticas al inglés y francés.', 'FINALIZADO', 6, 3, 'PRIMERA', NULL, '2026-03-04 13:08:00', '2026-03-07 13:08:00', '2026-03-11 13:08:00', '2026-03-12 13:08:00'
    UNION ALL SELECT 'DEMO-08', 'GEQ', 15250, 'Compra de equipo fotográfico para el banco de imágenes del estado.', 'APROBADO', 3, NULL, NULL, NULL, '2026-03-08 11:26:00', '2026-03-12 11:26:00', '2026-03-16 11:26:00', NULL
    UNION ALL SELECT 'DEMO-04', 'GEQ', 73500, 'Servicio de traducción de guías turísticas al inglés y francés.', 'APROBADO', 3, NULL, NULL, NULL, '2026-03-11 13:57:00', '2026-03-12 13:57:00', '2026-03-17 13:57:00', NULL
    UNION ALL SELECT 'DEMO-03', 'FIPROTUR', 9800, 'Señalización de senderos en la Sierra Gorda.', 'FINALIZADO', 6, 1, 'TERCERA', NULL, '2026-03-21 12:45:00', '2026-03-22 12:45:00', '2026-03-27 12:45:00', '2026-04-02 12:45:00'
    UNION ALL SELECT 'DEMO-09', 'GEQ', 15250, 'Señalización de senderos en la Sierra Gorda.', 'FINALIZADO', 7, NULL, NULL, NULL, '2026-03-28 09:34:00', '2026-03-31 09:34:00', '2026-04-02 09:34:00', '2026-04-05 09:34:00'
    UNION ALL SELECT 'DEMO-01', 'FIPROTUR', 15250, 'Mantenimiento de los módulos de información turística.', 'FINALIZADO', 6, 2, 'SEGUNDA', NULL, '2026-03-28 10:04:00', '2026-03-30 10:04:00', '2026-04-03 10:04:00', '2026-04-09 10:04:00'
    UNION ALL SELECT 'DEMO-05', 'GEQ', 185000, 'Impresión de carteles y trípticos para la temporada alta de turismo.', 'FINALIZADO', 4, NULL, NULL, NULL, '2026-03-29 15:16:00', '2026-03-31 15:16:00', '2026-04-01 15:16:00', '2026-04-05 15:16:00'
    UNION ALL SELECT 'DEMO-01', 'FIPROTUR', 28600, 'Servicio de traducción de guías turísticas al inglés y francés.', 'FINALIZADO', 7, 2, 'CUARTA', NULL, '2026-04-05 14:39:00', '2026-04-09 14:39:00', '2026-04-12 14:39:00', '2026-04-14 14:39:00'
    UNION ALL SELECT 'DEMO-03', 'FIPROTUR', 73500, 'Papelería y consumibles para el segundo semestre.', 'FINALIZADO', 2, 2, 'SEGUNDA', NULL, '2026-04-07 11:43:00', '2026-04-10 11:43:00', '2026-04-12 11:43:00', '2026-04-14 11:43:00'
    UNION ALL SELECT 'DEMO-09', 'GEQ', 46000, 'Impresión de carteles y trípticos para la temporada alta de turismo.', 'APROBADO', 7, NULL, NULL, NULL, '2026-04-12 09:00:00', '2026-04-14 09:00:00', '2026-04-15 09:00:00', NULL
    UNION ALL SELECT 'DEMO-09', 'GEQ', 73500, 'Impresión de carteles y trípticos para la temporada alta de turismo.', 'APROBADO', 2, NULL, NULL, NULL, '2026-04-18 13:13:00', '2026-04-20 13:13:00', '2026-04-24 13:13:00', NULL
    UNION ALL SELECT 'DEMO-02', 'FIPROTUR', 4500, 'Campaña en redes sociales para promover los Pueblos Mágicos.', 'APROBADO', 1, 3, 'SEGUNDA', NULL, '2026-04-25 14:18:00', '2026-04-28 14:18:00', '2026-05-03 14:18:00', NULL
    UNION ALL SELECT 'DEMO-01', 'GEQ', 15250, 'Compra de equipo fotográfico para el banco de imágenes del estado.', 'RECHAZADO', 5, NULL, NULL, 'Falta la cotización actualizada.', '2026-04-25 17:32:00', '2026-04-28 17:32:00', NULL, NULL
    UNION ALL SELECT 'DEMO-06', 'GEQ', 46000, 'Servicio de hospedaje para periodistas invitados al viaje de familiarización.', 'RECHAZADO', 7, NULL, NULL, 'Falta la cotización actualizada.', '2026-04-28 15:32:00', '2026-05-02 15:32:00', NULL, NULL
    UNION ALL SELECT 'DEMO-09', 'GEQ', 73500, 'Papelería y consumibles para el segundo semestre.', 'FINALIZADO', 2, NULL, NULL, NULL, '2026-05-03 15:01:00', '2026-05-05 15:01:00', '2026-05-07 15:01:00', '2026-05-13 15:01:00'
    UNION ALL SELECT 'DEMO-02', 'GEQ', 28600, 'Impresión de carteles y trípticos para la temporada alta de turismo.', 'FINALIZADO', 7, NULL, NULL, NULL, '2026-05-10 13:38:00', '2026-05-11 13:38:00', '2026-05-12 13:38:00', '2026-05-13 13:38:00'
    UNION ALL SELECT 'DEMO-04', 'FIPROTUR', 185000, 'Impresión de carteles y trípticos para la temporada alta de turismo.', 'FINALIZADO', 6, 2, 'CUARTA', NULL, '2026-05-15 15:27:00', '2026-05-18 15:27:00', '2026-05-22 15:27:00', '2026-05-24 15:27:00'
    UNION ALL SELECT 'DEMO-06', 'GEQ', 9800, 'Servicio de hospedaje para periodistas invitados al viaje de familiarización.', 'FINALIZADO', 7, NULL, NULL, NULL, '2026-05-26 10:20:00', '2026-05-30 10:20:00', '2026-06-02 10:20:00', '2026-06-08 10:20:00'
    UNION ALL SELECT 'DEMO-02', 'GEQ', 15250, 'Compra de equipo fotográfico para el banco de imágenes del estado.', 'FINALIZADO', 2, NULL, NULL, NULL, '2026-06-03 14:55:00', '2026-06-04 14:55:00', '2026-06-09 14:55:00', '2026-06-11 14:55:00'
    UNION ALL SELECT 'DEMO-05', 'GEQ', 9800, 'Campaña en redes sociales para promover los Pueblos Mágicos.', 'FINALIZADO', 2, NULL, NULL, NULL, '2026-06-05 16:11:00', '2026-06-08 16:11:00', '2026-06-09 16:11:00', '2026-06-11 16:11:00'
    UNION ALL SELECT 'DEMO-07', 'GEQ', 185000, 'Servicio de traducción de guías turísticas al inglés y francés.', 'RECHAZADO', 2, NULL, NULL, 'Falta la cotización actualizada.', '2026-06-15 14:55:00', '2026-06-16 14:55:00', NULL, NULL
    UNION ALL SELECT 'DEMO-07', 'FIPROTUR', 28600, 'Impresión de carteles y trípticos para la temporada alta de turismo.', 'RECHAZADO', 2, 1, 'SEGUNDA', 'Falta la cotización actualizada.', '2026-06-15 17:37:00', '2026-06-19 17:37:00', NULL, NULL
    UNION ALL SELECT 'DEMO-04', 'GEQ', 46000, 'Renta de mobiliario y sonido para la presentación de la ruta del queso y el vino.', 'APROBADO', 6, NULL, NULL, NULL, '2026-06-17 17:02:00', '2026-06-19 17:02:00', '2026-06-22 17:02:00', NULL
    UNION ALL SELECT 'DEMO-02', 'FIPROTUR', 15250, 'Capacitación para prestadores de servicios turísticos.', 'RECHAZADO', 6, 2, 'TERCERA', 'Falta la cotización actualizada.', '2026-06-26 09:39:00', '2026-06-29 09:39:00', NULL, NULL
    UNION ALL SELECT 'DEMO-01', 'GEQ', 15250, 'Mantenimiento de los módulos de información turística.', 'APROBADO', 6, NULL, NULL, NULL, '2026-06-30 13:53:00', '2026-07-02 13:53:00', '2026-07-07 13:53:00', NULL
    UNION ALL SELECT 'DEMO-01', 'GEQ', 73500, 'Compra de equipo fotográfico para el banco de imágenes del estado.', 'APROBADO', 2, NULL, NULL, NULL, '2026-07-20 10:31:00', '2026-07-24 10:31:00', '2026-07-25 10:31:00', NULL
    UNION ALL SELECT 'DEMO-05', 'GEQ', 4500, 'Mantenimiento de los módulos de información turística.', 'FINALIZADO', 9, NULL, NULL, NULL, '2026-07-23 14:21:00', '2026-07-27 14:21:00', '2026-08-01 14:21:00', '2026-08-07 14:21:00'
    UNION ALL SELECT 'DEMO-03', 'GEQ', 15250, 'Servicio de hospedaje para periodistas invitados al viaje de familiarización.', 'RECHAZADO', 3, NULL, NULL, 'Falta la cotización actualizada.', '2026-08-14 17:36:00', '2026-08-18 17:36:00', NULL, NULL
    UNION ALL SELECT 'DEMO-06', 'GEQ', 28600, 'Impresión de carteles y trípticos para la temporada alta de turismo.', 'RECHAZADO', 1, NULL, NULL, 'Falta la cotización actualizada.', '2026-08-16 15:06:00', '2026-08-17 15:06:00', NULL, NULL
    UNION ALL SELECT 'DEMO-04', 'GEQ', 4500, 'Campaña en redes sociales para promover los Pueblos Mágicos.', 'FINALIZADO', 2, NULL, NULL, NULL, '2026-08-21 11:09:00', '2026-08-22 11:09:00', '2026-08-25 11:09:00', '2026-08-26 11:09:00'
  ) t JOIN empleados e ON e.NumEmp = t.emp;
INSERT INTO externos (idEmpleado,tipo,presupuesto,justificacion,estatus,nombre_contacto,numero_contacto,idArea,idServicio,reunion,observaciones,fecha_recibido,fecha_revisado,fecha_aprobado,fecha_finalizado)
SELECT e.idEmpleado,t.tipo,t.pres,t.jus,t.est,'Contacto de prueba','graficas@demo.local',t.area,IF(t.proy IS NULL,NULL,@p1 + t.proy - 1),t.reu,t.obs,t.f1,t.f2,t.f3,t.f4
  FROM (
    SELECT 'DEMO-05' AS emp, 'FIPROTUR' AS tipo, 185000 AS pres, 'Servicio de traducción de guías turísticas al inglés y francés.' AS jus, 'FINALIZADO' AS est, 5 AS area, 2 AS proy, 'CUARTA' AS reu, NULL AS obs, '2026-09-15 10:16:00' AS f1, '2026-09-19 10:16:00' AS f2, '2026-09-22 10:16:00' AS f3, '2026-09-23 10:16:00' AS f4
    UNION ALL SELECT 'DEMO-08', 'GEQ', 15250, 'Papelería y consumibles para el segundo semestre.', 'FINALIZADO', 5, NULL, NULL, NULL, '2026-10-01 14:04:00', '2026-10-03 14:04:00', '2026-10-08 14:04:00', '2026-10-09 14:04:00'
    UNION ALL SELECT 'DEMO-02', 'GEQ', 185000, 'Mantenimiento de los módulos de información turística.', 'APROBADO', 7, NULL, NULL, NULL, '2026-10-06 13:36:00', '2026-10-09 13:36:00', '2026-10-12 13:36:00', NULL
    UNION ALL SELECT 'DEMO-04', 'FIPROTUR', 185000, 'Señalización de senderos en la Sierra Gorda.', 'FINALIZADO', 4, 1, 'CUARTA', NULL, '2026-10-07 12:23:00', '2026-10-11 12:23:00', '2026-10-14 12:23:00', '2026-10-16 12:23:00'
    UNION ALL SELECT 'DEMO-09', 'FIPROTUR', 9800, 'Papelería y consumibles para el segundo semestre.', 'FINALIZADO', 5, 3, 'SEGUNDA', NULL, '2026-10-25 10:03:00', '2026-10-26 10:03:00', '2026-10-30 10:03:00', '2026-11-02 10:03:00'
    UNION ALL SELECT 'DEMO-08', 'FIPROTUR', 4500, 'Servicio de traducción de guías turísticas al inglés y francés.', 'REVISADO', 4, 3, 'CUARTA', NULL, '2026-11-16 10:00:00', '2026-11-18 10:00:00', NULL, NULL
    UNION ALL SELECT 'DEMO-05', 'GEQ', 46000, 'Campaña en redes sociales para promover los Pueblos Mágicos.', 'REVISADO', 4, NULL, NULL, NULL, '2026-11-16 17:00:00', '2026-11-18 17:00:00', NULL, NULL
    UNION ALL SELECT 'DEMO-04', 'FIPROTUR', 185000, 'Servicio de hospedaje para periodistas invitados al viaje de familiarización.', 'RECIBIDO', 2, 3, 'CUARTA', NULL, '2026-11-17 10:00:00', NULL, NULL, NULL
    UNION ALL SELECT 'DEMO-01', 'GEQ', 120000, 'Papelería y consumibles para el segundo semestre.', 'RECIBIDO', 1, NULL, NULL, NULL, '2026-11-17 14:00:00', NULL, NULL, NULL
    UNION ALL SELECT 'DEMO-03', 'GEQ', 4500, 'Señalización de senderos en la Sierra Gorda.', 'RECIBIDO', 7, NULL, NULL, NULL, '2026-11-19 17:00:00', NULL, NULL, NULL
    UNION ALL SELECT 'DEMO-04', 'GEQ', 185000, 'Mantenimiento de los módulos de información turística.', 'RECIBIDO', 6, NULL, NULL, NULL, '2026-11-19 17:00:00', NULL, NULL, NULL
    UNION ALL SELECT 'DEMO-08', 'GEQ', 4500, 'Compra de equipo fotográfico para el banco de imágenes del estado.', 'RECIBIDO', 1, NULL, NULL, NULL, '2026-11-22 12:00:00', NULL, NULL, NULL
    UNION ALL SELECT 'DEMO-08', 'FIPROTUR', 9800, 'Impresión de carteles y trípticos para la temporada alta de turismo.', 'REVISADO', 2, 1, 'TERCERA', NULL, '2026-11-22 14:00:00', '2026-11-23 14:00:00', NULL, NULL
    UNION ALL SELECT 'DEMO-09', 'GEQ', 9800, 'Señalización de senderos en la Sierra Gorda.', 'RECIBIDO', 5, NULL, NULL, NULL, '2026-11-23 11:00:00', NULL, NULL, NULL
    UNION ALL SELECT 'DEMO-03', 'FIPROTUR', 120000, 'Capacitación para prestadores de servicios turísticos.', 'FINALIZADO', 5, 2, 'PRIMERA', NULL, '2026-11-23 11:39:00', '2026-11-26 11:39:00', '2026-11-28 11:39:00', '2026-11-29 11:39:00'
    UNION ALL SELECT 'DEMO-03', 'GEQ', 120000, 'Capacitación para prestadores de servicios turísticos.', 'REVISADO', 3, NULL, NULL, NULL, '2026-11-24 12:00:00', '2026-11-28 12:00:00', NULL, NULL
    UNION ALL SELECT 'DEMO-07', 'GEQ', 9800, 'Campaña en redes sociales para promover los Pueblos Mágicos.', 'RECIBIDO', 5, NULL, NULL, NULL, '2026-11-24 15:00:00', NULL, NULL, NULL
    UNION ALL SELECT 'DEMO-03', 'FIPROTUR', 15250, 'Renta de mobiliario y sonido para la presentación de la ruta del queso y el vino.', 'REVISADO', 3, 2, 'SEGUNDA', NULL, '2026-11-25 09:00:00', '2026-11-27 09:00:00', NULL, NULL
    UNION ALL SELECT 'DEMO-06', 'FIPROTUR', 73500, 'Renta de mobiliario y sonido para la presentación de la ruta del queso y el vino.', 'REVISADO', 7, 3, 'TERCERA', NULL, '2026-11-26 10:00:00', '2026-11-29 10:00:00', NULL, NULL
    UNION ALL SELECT 'DEMO-08', 'GEQ', 4500, 'Señalización de senderos en la Sierra Gorda.', 'REVISADO', 2, NULL, NULL, NULL, '2026-11-27 12:00:00', '2026-11-28 12:00:00', NULL, NULL
    UNION ALL SELECT 'DEMO-09', 'GEQ', 9800, 'Renta de mobiliario y sonido para la presentación de la ruta del queso y el vino.', 'RECIBIDO', 9, NULL, NULL, NULL, '2026-11-27 14:00:00', NULL, NULL, NULL
    UNION ALL SELECT 'DEMO-02', 'GEQ', 15250, 'Servicio de traducción de guías turísticas al inglés y francés.', 'FINALIZADO', 1, NULL, NULL, NULL, '2026-11-28 11:07:00', '2026-12-01 11:07:00', '2026-12-06 11:07:00', '2026-12-11 11:07:00'
    UNION ALL SELECT 'DEMO-07', 'GEQ', 28600, 'Renta de mobiliario y sonido para la presentación de la ruta del queso y el vino.', 'RECIBIDO', 4, NULL, NULL, NULL, '2026-11-29 15:00:00', NULL, NULL, NULL
    UNION ALL SELECT 'DEMO-08', 'GEQ', 46000, 'Compra de equipo fotográfico para el banco de imágenes del estado.', 'RECIBIDO', 7, NULL, NULL, NULL, '2026-11-30 16:00:00', NULL, NULL, NULL
    UNION ALL SELECT 'DEMO-05', 'GEQ', 15250, 'Papelería y consumibles para el segundo semestre.', 'RECIBIDO', 3, NULL, NULL, NULL, '2026-12-01 12:00:00', NULL, NULL, NULL
    UNION ALL SELECT 'DEMO-05', 'FIPROTUR', 28600, 'Campaña en redes sociales para promover los Pueblos Mágicos.', 'RECIBIDO', 6, 3, 'PRIMERA', NULL, '2026-12-01 17:00:00', NULL, NULL, NULL
    UNION ALL SELECT 'DEMO-09', 'GEQ', 4500, 'Campaña en redes sociales para promover los Pueblos Mágicos.', 'REVISADO', 2, NULL, NULL, NULL, '2026-12-02 15:00:00', '2026-12-04 15:00:00', NULL, NULL
    UNION ALL SELECT 'DEMO-09', 'FIPROTUR', 46000, 'Señalización de senderos en la Sierra Gorda.', 'REVISADO', 6, 3, 'TERCERA', NULL, '2026-12-03 16:00:00', '2026-12-06 16:00:00', NULL, NULL
    UNION ALL SELECT 'DEMO-06', 'GEQ', 46000, 'Servicio de traducción de guías turísticas al inglés y francés.', 'REVISADO', 7, NULL, NULL, NULL, '2026-12-06 15:00:00', '2026-12-09 15:00:00', NULL, NULL
    UNION ALL SELECT 'DEMO-02', 'FIPROTUR', 73500, 'Papelería y consumibles para el segundo semestre.', 'REVISADO', 7, 3, 'PRIMERA', NULL, '2026-12-07 10:00:00', '2026-12-09 10:00:00', NULL, NULL
    UNION ALL SELECT 'DEMO-06', 'FIPROTUR', 28600, 'Papelería y consumibles para el segundo semestre.', 'RECIBIDO', 2, 1, 'CUARTA', NULL, '2026-12-07 13:00:00', NULL, NULL, NULL
    UNION ALL SELECT 'DEMO-01', 'GEQ', 9800, 'Papelería y consumibles para el segundo semestre.', 'REVISADO', 6, NULL, NULL, NULL, '2026-12-07 17:00:00', '2026-12-10 17:00:00', NULL, NULL
    UNION ALL SELECT 'DEMO-05', 'GEQ', 46000, 'Impresión de carteles y trípticos para la temporada alta de turismo.', 'RECIBIDO', 7, NULL, NULL, NULL, '2026-12-08 17:00:00', NULL, NULL, NULL
    UNION ALL SELECT 'DEMO-01', 'FIPROTUR', 28600, 'Renta de mobiliario y sonido para la presentación de la ruta del queso y el vino.', 'RECIBIDO', 4, 1, 'SEGUNDA', NULL, '2026-12-09 11:00:00', NULL, NULL, NULL
    UNION ALL SELECT 'DEMO-07', 'GEQ', 73500, 'Mantenimiento de los módulos de información turística.', 'REVISADO', 2, NULL, NULL, NULL, '2026-12-09 15:00:00', '2026-12-12 15:00:00', NULL, NULL
  ) t JOIN empleados e ON e.NumEmp = t.emp;
INSERT INTO externo_descripcion (idExterno,contenido) SELECT idExterno,'Servicio o material de prueba según cotización' FROM externos WHERE numero_contacto = 'graficas@demo.local';
INSERT INTO externo_cuentas (idExterno,cuenta,monto) SELECT idExterno,'3611-001 Difusión por radio, TV y otros medios',presupuesto FROM externos WHERE numero_contacto = 'graficas@demo.local' AND estatus IN ('APROBADO','FINALIZADO');

-- Productos de almacén (varios con 5 unidades o menos)
INSERT INTO productos (clave,descripcion,tipo_unidad,saldo_actual,activo,id_cat) SELECT 'DEMO-G01','Café molido 1 kg','BOLSA',4,'si',MIN(id_cat) FROM categorias WHERE nombre = '[DEMO] CONSUMIBLES' AND NOT EXISTS (SELECT 1 FROM productos WHERE clave = 'DEMO-G01') HAVING MIN(id_cat) IS NOT NULL;
INSERT INTO productos (clave,descripcion,tipo_unidad,saldo_actual,activo,id_cat) SELECT 'DEMO-G02','Tóner negro HP 85A','PIEZA',2,'si',MIN(id_cat) FROM categorias WHERE nombre = '[DEMO] CONSUMIBLES' AND NOT EXISTS (SELECT 1 FROM productos WHERE clave = 'DEMO-G02') HAVING MIN(id_cat) IS NOT NULL;
INSERT INTO productos (clave,descripcion,tipo_unidad,saldo_actual,activo,id_cat) SELECT 'DEMO-G03','Papel higiénico jumbo','PAQUETE',0,'si',MIN(id_cat) FROM categorias WHERE nombre = '[DEMO] LIMPIEZA' AND NOT EXISTS (SELECT 1 FROM productos WHERE clave = 'DEMO-G03') HAVING MIN(id_cat) IS NOT NULL;
INSERT INTO productos (clave,descripcion,tipo_unidad,saldo_actual,activo,id_cat) SELECT 'DEMO-G04','Bolígrafo azul punto medio','CAJA',18,'si',MIN(id_cat) FROM categorias WHERE nombre = '[DEMO] PAPELERIA' AND NOT EXISTS (SELECT 1 FROM productos WHERE clave = 'DEMO-G04') HAVING MIN(id_cat) IS NOT NULL;
INSERT INTO productos (clave,descripcion,tipo_unidad,saldo_actual,activo,id_cat) SELECT 'DEMO-G05','Papel bond carta','CAJA',5,'si',MIN(id_cat) FROM categorias WHERE nombre = '[DEMO] PAPELERIA' AND NOT EXISTS (SELECT 1 FROM productos WHERE clave = 'DEMO-G05') HAVING MIN(id_cat) IS NOT NULL;
INSERT INTO productos (clave,descripcion,tipo_unidad,saldo_actual,activo,id_cat) SELECT 'DEMO-G06','Jabón líquido para manos 5 L','GALON',1,'si',MIN(id_cat) FROM categorias WHERE nombre = '[DEMO] LIMPIEZA' AND NOT EXISTS (SELECT 1 FROM productos WHERE clave = 'DEMO-G06') HAVING MIN(id_cat) IS NOT NULL;
INSERT INTO productos (clave,descripcion,tipo_unidad,saldo_actual,activo,id_cat) SELECT 'DEMO-G07','Folder tamaño carta','PAQUETE',25,'si',MIN(id_cat) FROM categorias WHERE nombre = '[DEMO] PAPELERIA' AND NOT EXISTS (SELECT 1 FROM productos WHERE clave = 'DEMO-G07') HAVING MIN(id_cat) IS NOT NULL;
INSERT INTO productos (clave,descripcion,tipo_unidad,saldo_actual,activo,id_cat) SELECT 'DEMO-G08','Vaso biodegradable 8 oz','PAQUETE',3,'si',MIN(id_cat) FROM categorias WHERE nombre = '[DEMO] CONSUMIBLES' AND NOT EXISTS (SELECT 1 FROM productos WHERE clave = 'DEMO-G08') HAVING MIN(id_cat) IS NOT NULL;
INSERT INTO productos (clave,descripcion,tipo_unidad,saldo_actual,activo,id_cat) SELECT 'DEMO-G09','Cloro 1 L','PIEZA',12,'si',MIN(id_cat) FROM categorias WHERE nombre = '[DEMO] LIMPIEZA' AND NOT EXISTS (SELECT 1 FROM productos WHERE clave = 'DEMO-G09') HAVING MIN(id_cat) IS NOT NULL;
INSERT INTO productos (clave,descripcion,tipo_unidad,saldo_actual,activo,id_cat) SELECT 'DEMO-G10','Marcatextos amarillo','CAJA',0,'si',MIN(id_cat) FROM categorias WHERE nombre = '[DEMO] PAPELERIA' AND NOT EXISTS (SELECT 1 FROM productos WHERE clave = 'DEMO-G10') HAVING MIN(id_cat) IS NOT NULL;
INSERT INTO productos (clave,descripcion,tipo_unidad,saldo_actual,activo,id_cat) SELECT 'DEMO-G11','Pilas AA','PAQUETE',5,'si',MIN(id_cat) FROM categorias WHERE nombre = '[DEMO] CONSUMIBLES' AND NOT EXISTS (SELECT 1 FROM productos WHERE clave = 'DEMO-G11') HAVING MIN(id_cat) IS NOT NULL;
INSERT INTO productos (clave,descripcion,tipo_unidad,saldo_actual,activo,id_cat) SELECT 'DEMO-G12','Toalla interdoblada','CAJA',9,'si',MIN(id_cat) FROM categorias WHERE nombre = '[DEMO] LIMPIEZA' AND NOT EXISTS (SELECT 1 FROM productos WHERE clave = 'DEMO-G12') HAVING MIN(id_cat) IS NOT NULL;
INSERT INTO productos (clave,descripcion,tipo_unidad,saldo_actual,activo,id_cat) SELECT 'DEMO-G13','Cinta adhesiva transparente','PIEZA',2,'si',MIN(id_cat) FROM categorias WHERE nombre = '[DEMO] PAPELERIA' AND NOT EXISTS (SELECT 1 FROM productos WHERE clave = 'DEMO-G13') HAVING MIN(id_cat) IS NOT NULL;
INSERT INTO productos (clave,descripcion,tipo_unidad,saldo_actual,activo,id_cat) SELECT 'DEMO-G14','Azúcar 2 kg','BOLSA',14,'si',MIN(id_cat) FROM categorias WHERE nombre = '[DEMO] CONSUMIBLES' AND NOT EXISTS (SELECT 1 FROM productos WHERE clave = 'DEMO-G14') HAVING MIN(id_cat) IS NOT NULL;

-- Pedidos de almacén
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-03-02 10:00:00','completo','2026-03-04 10:00:00' FROM empleados WHERE NumEmp='DEMO-01';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,1 FROM productos WHERE clave IN ('DEMO-G02','DEMO-G03');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-03-13 11:00:00','completo','2026-03-15 11:00:00' FROM empleados WHERE NumEmp='DEMO-02';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,3 FROM productos WHERE clave IN ('DEMO-G09','DEMO-G07');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-03-24 12:00:00','completo','2026-03-26 12:00:00' FROM empleados WHERE NumEmp='DEMO-03';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,4 FROM productos WHERE clave IN ('DEMO-G03','DEMO-G14');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-04-04 13:00:00','completo','2026-04-06 13:00:00' FROM empleados WHERE NumEmp='DEMO-04';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,3 FROM productos WHERE clave IN ('DEMO-G09','DEMO-G12');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-04-15 14:00:00','completo','2026-04-17 14:00:00' FROM empleados WHERE NumEmp='DEMO-05';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,4 FROM productos WHERE clave IN ('DEMO-G05','DEMO-G04');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-04-26 15:00:00','completo','2026-04-28 15:00:00' FROM empleados WHERE NumEmp='DEMO-06';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,1 FROM productos WHERE clave IN ('DEMO-G04','DEMO-G07');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-05-07 10:00:00','completo','2026-05-09 10:00:00' FROM empleados WHERE NumEmp='DEMO-07';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,2 FROM productos WHERE clave IN ('DEMO-G02','DEMO-G08');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-05-18 11:00:00','completo','2026-05-20 11:00:00' FROM empleados WHERE NumEmp='DEMO-08';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,2 FROM productos WHERE clave IN ('DEMO-G03','DEMO-G07');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-05-29 12:00:00','completo','2026-05-31 12:00:00' FROM empleados WHERE NumEmp='DEMO-09';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,2 FROM productos WHERE clave IN ('DEMO-G03','DEMO-G02');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-06-09 13:00:00','completo','2026-06-11 13:00:00' FROM empleados WHERE NumEmp='DEMO-01';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,3 FROM productos WHERE clave IN ('DEMO-G09','DEMO-G10');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-06-20 14:00:00','completo','2026-06-22 14:00:00' FROM empleados WHERE NumEmp='DEMO-02';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,4 FROM productos WHERE clave IN ('DEMO-G13','DEMO-G12');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-07-01 15:00:00','completo','2026-07-03 15:00:00' FROM empleados WHERE NumEmp='DEMO-03';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,4 FROM productos WHERE clave IN ('DEMO-G14','DEMO-G04');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-07-12 10:00:00','completo','2026-07-14 10:00:00' FROM empleados WHERE NumEmp='DEMO-04';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,1 FROM productos WHERE clave IN ('DEMO-G12','DEMO-G13');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-07-23 11:00:00','completo','2026-07-25 11:00:00' FROM empleados WHERE NumEmp='DEMO-05';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,4 FROM productos WHERE clave IN ('DEMO-G10','DEMO-G14');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-08-03 12:00:00','completo','2026-08-05 12:00:00' FROM empleados WHERE NumEmp='DEMO-06';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,1 FROM productos WHERE clave IN ('DEMO-G05','DEMO-G01');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-08-14 13:00:00','completo','2026-08-16 13:00:00' FROM empleados WHERE NumEmp='DEMO-07';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,2 FROM productos WHERE clave IN ('DEMO-G14','DEMO-G04');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-08-25 14:00:00','completo','2026-08-27 14:00:00' FROM empleados WHERE NumEmp='DEMO-08';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,2 FROM productos WHERE clave IN ('DEMO-G12','DEMO-G04');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-09-05 15:00:00','completo','2026-09-07 15:00:00' FROM empleados WHERE NumEmp='DEMO-09';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,4 FROM productos WHERE clave IN ('DEMO-G09','DEMO-G08');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-09-16 10:00:00','completo','2026-09-18 10:00:00' FROM empleados WHERE NumEmp='DEMO-01';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,2 FROM productos WHERE clave IN ('DEMO-G07','DEMO-G04');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-09-27 11:00:00','completo','2026-09-29 11:00:00' FROM empleados WHERE NumEmp='DEMO-02';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,2 FROM productos WHERE clave IN ('DEMO-G07','DEMO-G14');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-10-08 12:00:00','completo','2026-10-10 12:00:00' FROM empleados WHERE NumEmp='DEMO-03';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,3 FROM productos WHERE clave IN ('DEMO-G07','DEMO-G03');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-10-19 13:00:00','completo','2026-10-21 13:00:00' FROM empleados WHERE NumEmp='DEMO-04';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,3 FROM productos WHERE clave IN ('DEMO-G07','DEMO-G02');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-10-30 14:00:00','completo','2026-11-01 14:00:00' FROM empleados WHERE NumEmp='DEMO-05';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,4 FROM productos WHERE clave IN ('DEMO-G14','DEMO-G04');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-12-10 14:00:00','proceso',NULL FROM empleados WHERE NumEmp='DEMO-06';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,1 FROM productos WHERE clave IN ('DEMO-G05','DEMO-G04');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-12-11 09:00:00','proceso',NULL FROM empleados WHERE NumEmp='DEMO-07';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,1 FROM productos WHERE clave IN ('DEMO-G01','DEMO-G06');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-12-12 10:00:00','proceso',NULL FROM empleados WHERE NumEmp='DEMO-08';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,4 FROM productos WHERE clave IN ('DEMO-G07','DEMO-G06');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-12-13 11:00:00','proceso',NULL FROM empleados WHERE NumEmp='DEMO-09';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,4 FROM productos WHERE clave IN ('DEMO-G02','DEMO-G10');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-12-14 12:00:00','proceso',NULL FROM empleados WHERE NumEmp='DEMO-01';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,1 FROM productos WHERE clave IN ('DEMO-G05','DEMO-G03');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-12-15 13:00:00','proceso',NULL FROM empleados WHERE NumEmp='DEMO-02';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,1 FROM productos WHERE clave IN ('DEMO-G01','DEMO-G12');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-12-16 14:00:00','proceso',NULL FROM empleados WHERE NumEmp='DEMO-03';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,1 FROM productos WHERE clave IN ('DEMO-G13','DEMO-G06');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-12-17 09:00:00','proceso',NULL FROM empleados WHERE NumEmp='DEMO-04';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,3 FROM productos WHERE clave IN ('DEMO-G10','DEMO-G13');
INSERT INTO requerimiento (idEmpleado,observacion,fecha,estatus,fecha_entrega) SELECT idEmpleado,'[DEMO-GRAFICAS] Pedido de prueba','2026-12-18 10:00:00','proceso',NULL FROM empleados WHERE NumEmp='DEMO-05';
SET @r = LAST_INSERT_ID();
INSERT INTO movimientos (id_req,id_prod,cantidad) SELECT @r,id_prod,3 FROM productos WHERE clave IN ('DEMO-G11','DEMO-G04');

COMMIT;
