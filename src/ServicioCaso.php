<?php
declare(strict_types=1);
final class ServicioCaso {
 public function __construct(public RepositorioPDO $r){}
 public function autorizar(int $actor,int $local,array $roles): void {if(!$this->r->permiso($actor,$local,$roles))throw new Prohibido('No autorizado para este local y operación.');}
 private function atomica(callable $f): mixed {$this->r->iniciar();try{$v=$f();$this->r->confirmar();return $v;}catch(Throwable $e){$this->r->revertir();throw $e;}}
 private function historial(int $id,int $actor,string $accion,string $fecha,?string $motivo=null): void {$this->r->guardarOperacion('INSERT INTO movimiento(ticket_id,actor_id,accion,registrado_en,motivo) VALUES(?,?,?,?,?)',[$id,$actor,$accion,$fecha,$motivo]);}
 public function abrir(int $actor,int $local,DateTimeImmutable $ahora): int {
  $this->autorizar($actor,$local,['operador']);$fecha=$ahora->format('Y-m-d H:i:s');
  return $this->atomica(function()use($actor,$local,$fecha){
   $this->autorizar($actor,$local,['operador']);$v=$this->r->filas('SELECT * FROM tarifa_version WHERE local_id=? AND vigente_desde<=? ORDER BY vigente_desde DESC LIMIT 1',[$local,$fecha]);if(!$v)throw new Conflicto('No existe tarifa vigente.');$v=$v[0];
   $codigo='E-'.strtoupper(bin2hex(random_bytes(6)));$this->r->guardarOperacion('INSERT INTO ticket_estadia(codigo,local_id,tarifa_id,entrada,gracia_min,bloque_min,tarifa_centimos) VALUES(?,?,?,?,?,?,?)',[$codigo,$local,$v['id'],$fecha,$v['gracia_min'],$v['bloque_min'],$v['precio_centimos']]);$id=(int)$this->r->db->lastInsertId();$this->historial($id,$actor,'Apertura',$fecha);return $id;
  });
 }
 public function liquidar(int $actor,int $id,DateTimeImmutable $salida): array {
  $this->autorizar($actor,(int)$this->r->buscar($id)['local_id'],['operador']);
  return $this->atomica(function()use($actor,$id,$salida){$t=$this->r->buscar($id,true);$this->autorizar($actor,(int)$t['local_id'],['operador']);if($t['estado']!=='Abierto')throw new Conflicto('El ticket no está Abierto.');$v=Reglas::calcular($t,$salida);$f=$salida->format('Y-m-d H:i:s');
   $this->r->guardarOperacion("UPDATE ticket_estadia SET estado='Liquidado',salida=?,cargo_centimos=? WHERE id=?",[$f,$v['cargo'],$id]);
   $this->r->guardarOperacion("INSERT INTO cargo_estadia(ticket_id,tipo,importe_centimos,registrado_en) VALUES(?,'Cargo',?,?)",[$id,$v['cargo'],$f]);$this->historial($id,$actor,'Liquidacion',$f);return $v;
  });
 }
 public function anular(int $actor,int $id,string $motivo,DateTimeImmutable $ahora): void {
  $this->autorizar($actor,(int)$this->r->buscar($id)['local_id'],['supervisor']);$motivo=trim($motivo);if($motivo===''||strlen($motivo)>500)throw new InvalidArgumentException('Motivo obligatorio (máximo 500 bytes).');
  $this->atomica(function()use($actor,$id,$motivo,$ahora){$t=$this->r->buscar($id,true);$this->autorizar($actor,(int)$t['local_id'],['supervisor']);if($t['estado']!=='Liquidado')throw new Conflicto('Solo se anula un ticket Liquidado.');if($ahora<Reglas::fecha($t['salida']))throw new Conflicto('Ajuste anterior a liquidación.');$f=$ahora->format('Y-m-d H:i:s');
   $this->r->guardarOperacion("INSERT INTO cargo_estadia(ticket_id,tipo,importe_centimos,registrado_en) VALUES(?,'Compensacion',?,?)",[$id,-(int)$t['cargo_centimos'],$f]);$this->r->guardarOperacion("UPDATE ticket_estadia SET estado='Anulado' WHERE id=?",[$id]);$this->historial($id,$actor,'Anulacion',$f,$motivo);
  });
 }
 public function detalle(int $actor,int $id): array {$t=$this->r->buscar($id);$this->autorizar($actor,(int)$t['local_id'],['operador','supervisor','auditoria']);return [$t,$this->r->filas('SELECT * FROM cargo_estadia WHERE ticket_id=? ORDER BY id',[$id]),$this->r->filas('SELECT m.*,c.nombre FROM movimiento m JOIN cuenta c ON c.id=m.actor_id WHERE ticket_id=? ORDER BY m.id',[$id])];}
 public function listado(int $actor): array {return $this->r->filas('SELECT t.*,e.nombre AS local FROM ticket_estadia t JOIN estacionamiento e ON e.id=t.local_id WHERE EXISTS(SELECT 1 FROM ambito a WHERE a.cuenta_id=? AND a.local_id=t.local_id) ORDER BY t.id',[$actor]);}
 public function resumen(int $actor,int $local,string $desde,string $hasta): array {$this->autorizar($actor,$local,['auditoria']);Reglas::fecha($desde.' 00:00:00');Reglas::fecha($hasta.' 00:00:00');if($desde>$hasta)throw new InvalidArgumentException('Rango inválido.');$q=$this->r->db->prepare('CALL resumen_local(?,?,?,?)');$q->execute([$actor,$local,$desde,$hasta]);$rows=$q->fetchAll(PDO::FETCH_ASSOC);$q->closeCursor();return $rows;}
}
