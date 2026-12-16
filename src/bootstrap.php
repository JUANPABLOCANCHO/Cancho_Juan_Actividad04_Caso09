<?php
declare(strict_types=1);
date_default_timezone_set('America/Lima');
foreach(['Reglas','RepositorioPDO','ServicioCaso','ReporteCaso'] as $f)require_once __DIR__."/$f.php";
function config(): array {return array_replace(require __DIR__.'/../config/ejemplo.php',is_file(__DIR__.'/../config/local.php')?require __DIR__.'/../config/local.php':[]);}
function conectar(array $c): PDO {return new PDO('mysql:host='.$c['host'].';port='.$c['port'].';dbname='.$c['database'].';charset=utf8mb4',$c['user'],$c['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);}
function h(mixed $v): string {return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
