<?php
declare(strict_types=1);
interface RepositorioCaso { public function buscar(int $id,bool $bloquear=false): array; public function guardarOperacion(string $sql,array $params): void; }
final class RepositorioPDO implements RepositorioCaso {
 public function __construct(public PDO $db){}
 public function filas(string $sql,array $params=[]): array { $q=$this->db->prepare($sql); $q->execute($params); return $q->fetchAll(PDO::FETCH_ASSOC); }
 public function buscar(int $id,bool $bloquear=false): array { $t=$this->filas('SELECT * FROM ticket_estadia WHERE id=?'.($bloquear?' FOR UPDATE':''),[$id]); if(!$t) throw new Prohibido('Ticket inexistente o sin acceso.'); return $t[0]; }
 public function guardarOperacion(string $sql,array $params): void { $q=$this->db->prepare($sql); $q->execute($params); }
 public function iniciar(): void {$this->db->beginTransaction();} public function confirmar(): void {$this->db->commit();} public function revertir(): void {if($this->db->inTransaction())$this->db->rollBack();}
 public function permiso(int $actor,int $local,array $roles): bool { foreach($this->filas('SELECT rol FROM ambito WHERE cuenta_id=? AND local_id=?',[$actor,$local]) as $r) if(in_array($r['rol'],$roles,true))return true; return false; }
}
