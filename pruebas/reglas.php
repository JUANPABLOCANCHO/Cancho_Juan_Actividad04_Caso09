<?php
require __DIR__.'/../src/bootstrap.php';
$t=['entrada'=>'2026-12-10 23:55:00','gracia_min'=>10,'bloque_min'=>30,'tarifa_centimos'=>200];
$n=0;function comprobar(bool $ok,string $msg):void{global $n;if(!$ok)throw new RuntimeException($msg);echo 'OK '.$msg.PHP_EOL;$n++;}
foreach(['2026-12-10 23:55:00'=>0,'2026-12-11 00:05:00'=>0,'2026-12-11 00:05:59'=>0,'2026-12-11 00:06:00'=>200,'2026-12-11 00:35:00'=>200,'2026-12-11 00:36:00'=>400] as $f=>$v)comprobar(Reglas::calcular($t,Reglas::fecha($f))['cargo']===$v,$f.' = '.$v.' centimos');
try{Reglas::calcular($t,Reglas::fecha('2026-12-10 23:54:00'));comprobar(false,'fecha anterior');}catch(Conflicto $e){comprobar(true,'fecha anterior rechazada');}
try{Reglas::fecha('2026-02-30 00:00:00');comprobar(false,'fecha imposible');}catch(InvalidArgumentException $e){comprobar(true,'fecha imposible rechazada');}
$t2=array_replace($t,['gracia_min'=>12,'tarifa_centimos'=>300]);comprobar(Reglas::calcular($t2,Reglas::fecha('2026-12-11 00:06:00'))['cargo']===0,'variacion gracia 12 a 11 min');comprobar(Reglas::calcular($t,Reglas::fecha('2026-12-11 00:06:00'))['cargo']===200,'ticket previo conserva gracia 10');
echo "TOTAL: $n pruebas correctas\n";
