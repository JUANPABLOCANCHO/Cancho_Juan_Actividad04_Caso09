<?php
declare(strict_types=1);
final class Conflicto extends RuntimeException {}
final class Prohibido extends RuntimeException {}
final class Reglas {
 public static function fecha(string $s): DateTimeImmutable {
  $s=str_replace('T',' ',$s); if(strlen($s)===16) $s.=':00';
  $d=DateTimeImmutable::createFromFormat('!Y-m-d H:i:s',$s,new DateTimeZone('America/Lima'));
  if(!$d || $d->format('Y-m-d H:i:s')!==$s) throw new InvalidArgumentException('Fecha u hora inválida.'); return $d;
 }
 public static function calcular(array $t, DateTimeImmutable $salida): array {
  $seg=$salida->getTimestamp()-self::fecha($t['entrada'])->getTimestamp();
  if($seg<0) throw new Conflicto('La salida es anterior a la entrada.');
  $min=intdiv($seg,60); $gracia=(int)$t['gracia_min']; $bloque=(int)$t['bloque_min']; $precio=(int)$t['tarifa_centimos'];
  if($gracia<0||$bloque<=0||$precio<0) throw new InvalidArgumentException('Tarifa inválida.');
  $n=$min<=$gracia?0:intdiv($min-$gracia+$bloque-1,$bloque);
  return ['minutos'=>$min,'bloques'=>$n,'cargo'=>$n*$precio];
 }
}
