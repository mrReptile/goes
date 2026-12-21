-- Quita los datos de prueba creados por database/datos_prueba_reporte.sql
-- y los de la prueba de flujos (productos/categorías DEMO, pedidos de almacén y órdenes de compra de prueba)
USE inventario;
START TRANSACTION;
DELETE c FROM externo_cuentas c JOIN externos x ON x.idExterno = c.idExterno JOIN empleados e ON e.idEmpleado = x.idEmpleado WHERE e.NumEmp LIKE 'DEMO-%';
DELETE d FROM externo_descripcion d JOIN externos x ON x.idExterno = d.idExterno JOIN empleados e ON e.idEmpleado = x.idEmpleado WHERE e.NumEmp LIKE 'DEMO-%';
DELETE x FROM externos x JOIN empleados e ON e.idEmpleado = x.idEmpleado WHERE e.NumEmp LIKE 'DEMO-%';
-- Almacén: pedidos de los empleados DEMO y productos / órdenes / categorías DEMO
DELETE m FROM movimientos m JOIN requerimiento r ON r.id_req = m.id_req JOIN empleados e ON e.idEmpleado = r.idEmpleado WHERE e.NumEmp LIKE 'DEMO-%';
DELETE m FROM movimientos m JOIN productos p ON p.id_prod = m.id_prod WHERE p.clave LIKE 'DEMO-%';
DELETE r FROM requerimiento r JOIN empleados e ON e.idEmpleado = r.idEmpleado WHERE e.NumEmp LIKE 'DEMO-%';
DELETE o FROM orden_compra o JOIN productos p ON p.id_prod = o.id_prod WHERE p.clave LIKE 'DEMO-%';
DELETE FROM productos WHERE clave LIKE 'DEMO-%';
DELETE FROM categorias WHERE nombre LIKE '[DEMO]%';
DELETE FROM catalogo_fiprotur WHERE proyecto LIKE '[DEMO]%';
DELETE FROM empleados WHERE NumEmp LIKE 'DEMO-%';
COMMIT;
