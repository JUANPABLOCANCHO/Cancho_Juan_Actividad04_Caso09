<?php
// Consulta de solo lectura; ejecutar por CLI, nunca exponer en public/.
require __DIR__.'/../src/bootstrap.php';
if(PHP_SAPI!=='cli')exit(1);
$c=config();if(in_array('--pruebas',$argv,true))$c['database']='estacionamiento_caso09_pruebas';
mysqli_report(MYSQLI_REPORT_ERROR|MYSQLI_REPORT_STRICT);
$db=new mysqli($c['host'],$c['user'],$c['password'],$c['database'],(int)$c['port']);$db->set_charset('utf8mb4');
$codigo=$argv[1]??'E-01';$q=$db->prepare("SELECT t.codigo,e.nombre AS local,t.estado,t.entrada,t.salida,t.tarifa_id,t.gracia_min,t.bloque_min,t.tarifa_centimos,t.cargo_centimos,(SELECT COUNT(*) FROM cargo_estadia c WHERE c.ticket_id=t.id) AS filas_cargo,(SELECT COALESCE(SUM(c.importe_centimos),0) FROM cargo_estadia c WHERE c.ticket_id=t.id) AS neto,(SELECT COUNT(*) FROM movimiento m WHERE m.ticket_id=t.id) AS filas_historial FROM ticket_estadia t JOIN estacionamiento e ON e.id=t.local_id WHERE t.codigo=?");$q->bind_param('s',$codigo);$q->execute();$rows=$q->get_result()->fetch_all(MYSQLI_ASSOC);echo json_encode($rows,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE).PHP_EOL;
