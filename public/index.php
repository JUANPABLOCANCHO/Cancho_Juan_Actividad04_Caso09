<?php
declare(strict_types=1);
require __DIR__.'/../src/bootstrap.php';
session_start();
$c=config();$demo=$c['demo']&&in_array($_SERVER['REMOTE_ADDR']??'',['127.0.0.1','::1'],true);
$_SESSION['csrf']??=bin2hex(random_bytes(32));
function go(string $q=''): never {header('Location: index.php'.$q,true,303);exit;}
function id(mixed $v): int {if(!is_scalar($v)||!filter_var($v,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]))throw new InvalidArgumentException('Identificador inválido.');return (int)$v;}
function ahora(bool $demo): DateTimeImmutable {return $demo&&!empty($_POST['reloj'])?Reglas::fecha((string)$_POST['reloj']):new DateTimeImmutable();}
$error='';$actor=(int)($_SESSION['actor']??0);$tickets=[];$ambitos=[];$detalle=null;$resumen=null;$nombre='';$local=0;$desde='2026-12-10';$hasta='2026-12-31';
try {
 $r=new RepositorioPDO(conectar($c));$s=new ServicioCaso($r);
 if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!hash_equals($_SESSION['csrf'],(string)($_POST['csrf']??'')))throw new Prohibido('Formulario caducado.');
  $accion=$_POST['accion']??'';
  if($accion==='login'){$rows=$r->filas('SELECT * FROM cuenta WHERE usuario=?',[(string)($_POST['usuario']??'')]);if(!$rows||!password_verify((string)($_POST['clave']??''),$rows[0]['clave_hash']))throw new Prohibido('Cuenta o contraseña incorrecta.');session_regenerate_id(true);$_SESSION['actor']=(int)$rows[0]['id'];$_SESSION['csrf']=bin2hex(random_bytes(32));go();}
  if(!$actor)go();
  if($accion==='logout'){$_SESSION=[];session_destroy();go();}
  if($accion==='abrir'){$n=$s->abrir($actor,id($_POST['local']??null),ahora($demo));$_SESSION['mensaje']='Ticket abierto.';go('?id='.$n);}
  if($accion==='liquidar'){$n=id($_POST['id']??null);$v=$s->liquidar($actor,$n,ahora($demo));$_SESSION['mensaje']='Liquidado: '.$v['minutos'].' minutos, '.$v['bloques'].' bloques, '.$v['cargo'].' céntimos.';go('?id='.$n);}
  if($accion==='anular'){$n=id($_POST['id']??null);$s->anular($actor,$n,(string)($_POST['motivo']??''),ahora($demo));$_SESSION['mensaje']='Cobro anulado; cargo original conservado.';go('?id='.$n);}
  throw new InvalidArgumentException('Operación desconocida.');
 }
} catch(Prohibido $e){http_response_code(403);$error=$e->getMessage();}catch(Conflicto $e){http_response_code(409);$error=$e->getMessage();}catch(InvalidArgumentException $e){http_response_code(400);$error=$e->getMessage();}catch(Throwable $e){http_response_code(500);$error='Error controlado de conexión o persistencia. Revisa MySQL y la configuración.';error_log($e->getMessage());}
if($actor&&isset($r,$s))try{
 $nombre=$r->filas('SELECT nombre FROM cuenta WHERE id=?',[$actor])[0]['nombre']??'';
 $ambitos=$r->filas('SELECT a.*,e.nombre FROM ambito a JOIN estacionamiento e ON e.id=a.local_id WHERE a.cuenta_id=?',[$actor]);$tickets=$s->listado($actor);
 if(isset($_GET['id']))$detalle=$s->detalle($actor,id($_GET['id']));
 if(isset($_GET['resumen'])){$local=id($_GET['local']??null);$desde=(string)($_GET['desde']??'');$hasta=(string)($_GET['hasta']??'');$resumen=$s->resumen($actor,$local,$desde,$hasta);if(isset($_GET['csv'])&&$error===''){(new ReporteCsv())->render($resumen);exit;}}
}catch(Prohibido $e){http_response_code(403);$error=$e->getMessage();}catch(InvalidArgumentException $e){http_response_code(400);$error=$e->getMessage();}catch(Throwable $e){http_response_code(500);$error='Error al consultar. Comprueba la instalación SQL.';error_log($e->getMessage());}
$mensaje=$_SESSION['mensaje']??'';unset($_SESSION['mensaje']);
require __DIR__.'/../vistas/panel.php';
