-- Seleccionar la base antes de importar. El procedimiento también verifica ámbito de auditoría.
DROP PROCEDURE IF EXISTS resumen_local;
DELIMITER $$
CREATE PROCEDURE resumen_local(IN p_cuenta INT, IN p_local INT, IN p_desde DATE, IN p_hasta DATE)
READS SQL DATA
BEGIN
 SELECT e.nombre AS local, DATE(c.registrado_en) AS fecha,
 SUM(CASE WHEN c.tipo='Cargo' THEN c.importe_centimos ELSE 0 END) AS cargos,
 SUM(CASE WHEN c.tipo='Compensacion' THEN c.importe_centimos ELSE 0 END) AS compensaciones,
 SUM(c.importe_centimos) AS neto
 FROM cargo_estadia c JOIN ticket_estadia t ON t.id=c.ticket_id JOIN estacionamiento e ON e.id=t.local_id
 WHERE t.local_id=p_local AND EXISTS(SELECT 1 FROM ambito a WHERE a.cuenta_id=p_cuenta AND a.local_id=t.local_id AND a.rol='auditoria')
 AND c.registrado_en>=p_desde AND c.registrado_en<DATE_ADD(p_hasta,INTERVAL 1 DAY)
 GROUP BY e.id,e.nombre,DATE(c.registrado_en) ORDER BY fecha;
END$$
DELIMITER ;
