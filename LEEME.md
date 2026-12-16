# Actividad 04 — Caso 09 | Tarifación de permanencias en estacionamiento
Juan Pablo Cancho Carcasi · IESTP Benjamín Franklin · VI ciclo · Taller de Programación Web · Ing. Fernando Leandro Flores Coayla.

## Instalación en XAMPP (PHP 8.1+ / MySQL o MariaDB con InnoDB)
1. Copiar `estacionamiento_caso09` a `C:\xampp\htdocs`.
2. Iniciar Apache y MySQL. Entrar a http://localhost/phpmyadmin/ e importar `sql/01-esquema.sql` una sola vez.
3. Seleccionar `estacionamiento_caso09` y luego importar `sql/02-datos.sql` y `sql/03-resumen.sql` (en ese orden). No reimportar sobre datos existentes.
4. La configuración de ejemplo usa root sin contraseña exclusivamente para XAMPP local. Si tu instalación difiere, copia `config/ejemplo.php` a `config/local.php` y modifica los datos allí. No publiques local.php ni credenciales reales.
5. Abrir http://localhost/estacionamiento_caso09/public/index.php. Si se cambia el nombre de carpeta, ajustar la URL. No se necesita vendor: no hay paquetes externos. Composer requiere ext-pdo_mysql y ext-mysqli; si está instalado, ejecutar `composer validate` y `composer install`.

| Usuario | Contraseña ficticia | Rol y local |
|---|---|---|
| operador_centro | Demo09! | Operación, Centro |
| operador_terminal | Demo09! | Operación, Terminal |
| supervisor_centro | Demo09! | Supervisión, Centro |
| auditoria_centro | Demo09! | Auditoría, Centro |
| supervisor_terminal | Demo09! | Supervisión, Terminal |
| auditoria_terminal | Demo09! | Auditoría, Terminal |

## Reglas y reloj
Los tickets E-01 y E-02 entraron el 10/12/2026 23:55 y conservan 200 céntimos por bloque, 10 min de gracia y bloque de 30 min. La tarifa vigente desde 11/12 a 00:00 es 300. Las fechas se interpretan en America/Lima. Se cuentan minutos completos: `intdiv(segundos,60)`; luego `ceil((minutos-gracia)/bloque)` equivalente por división entera. El dinero se guarda en céntimos, nunca float.
En operación normal la hora de entrada, salida y ajuste es la del servidor. El modo académico permite un reloj fijo únicamente desde loopback y si demo=true (configuración de ejemplo). Dejar el campo vacío usa hora real. Desactivar demo para cualquier uso distinto de una práctica local. No exponer esta instalación con las cuentas de demostración ni root.

## Pruebas
En CMD: `cd /d C:\xampp\htdocs\estacionamiento_caso09`.
- `C:\xampp\php\php.exe pruebas\reglas.php`: cálculo sin base.
- `C:\xampp\php\php.exe pruebas\integracion.php`: crea una base NUEVA `estacionamiento_caso09_pruebas`, instala esquema/datos/procedimiento y ejecuta P01–P07 y variación. Si ya existe, el script se detiene para no destruir evidencia. Para repetir, exportar y eliminar manualmente SOLO la base de pruebas si ya no se necesita. No eliminar la base principal. P07 usa un trigger temporal en movimiento, no un botón de fallo en la aplicación. Requiere permisos CREATE DATABASE, CREATE PROCEDURE y TRIGGER en la base de pruebas.
- `C:\xampp\php\php.exe pruebas\consulta_mysqli.php E-01`: consulta de solo lectura de la base principal. Añadir `--pruebas` al final para consultar la base de integración.

Para las capturas de navegador, empezar con E-01 Abierto, iniciar sesión operador_centro, pulsar Consultar en E-01, elegir reloj fijo y Liquidar. Restaurar entre escenarios salvo continuidad. En base exclusivamente de práctica, para restaurar E-01, ejecutar en phpMyAdmin tras seleccionar la base principal:
```sql
START TRANSACTION;
DELETE FROM movimiento WHERE ticket_id=1;
DELETE FROM cargo_estadia WHERE ticket_id=1;
UPDATE ticket_estadia SET estado='Abierto',salida=NULL,cargo_centimos=NULL WHERE id=1;
COMMIT;
```
No aplicar en datos reales. Conservar capturas antes de restaurar. P03 usar dos tickets Centro: E-01 y otro abierto con reloj 10/12/2026 23:55. P06 comparar cuenta Centro y Terminal (CLI reproduce POST lógico desde el servicio; para GET ajeno probar `?id=1` como operador_terminal). Para un POST ajeno desde navegador se puede modificar el id oculto a 1 en el formulario del ticket E-02 usando herramientas del navegador, con la cuenta Terminal y CSRF propio. No modificar código del servidor. Debe responder 403 y conservar los datos.

## Variación docente
Abrir un ticket Centro con reloj 11/12/2026 00:59 antes de cambiar gracia, luego insertar una nueva versión mediante SQL:
```sql
INSERT INTO tarifa_version(local_id,vigente_desde,gracia_min,bloque_min,precio_centimos)
VALUES(1,'2026-12-11 01:00:00',12,30,300);
```
Abrir otro a 01:00. Liquidar el primero a 01:10 y el nuevo a 01:11: ambos 11 minutos, el anterior cobra 300 y el nuevo 0. E-01, si está Abierto, también conserva sus 200 y gracia 10. No editar la versión previa ni las copias del ticket. El script de integración compara E-01 a 200 con un nuevo ticket a 0.

## Diseño y seguridad
- `public/index.php`: controlador GET consulta, POST modifica, sesión y CSRF. HTTP 400, 403, 409 y 500; éxito POST 303.
- `src/ServicioCaso.php`: rol y local se consultan con id de sesión, recurso obtenido de MySQL; `atomica()` ejecuta rollback ante cualquier Throwable. `liquidar()` relee ticket con bloqueo y comprueba estado antes de tres escrituras.
- `src/RepositorioPDO.php`: PDO preparado, transacción InnoDB; `src/Reglas.php`: fechas y cálculo.
- `src/ReporteCaso.php`: clase abstracta y dos salidas; ambas reciben el mismo conjunto de filas de `resumen_local` con cuenta, local y fecha de movimiento. Compensaciones se representan negativas. Neto = cargos + compensaciones.
- `sql/01-esquema.sql`: FKs, CHECK y UNIQUE(ticket_id,tipo). Diagramas Mermaid en diagramas/ (GitHub renderiza Markdown).
- Consultas MySQLi en `pruebas/consulta_mysqli.php` (solo CLI y lectura).

## Entrega
Completar `evidencias.md` con resultados reales y capturas o salidas, publicar repo `Cancho_Juan_Actividad04_Caso09`, copiar commit que contiene código probado y actualizar documento. Descargar ZIP definitivo y renombrar a `Cancho_Juan_Actividad04_Caso09.zip`. No incluir local.php. Las pruebas MySQL, navegador, CSV y MySQLi se ejecutaron localmente; consulta evidencias.md y las capturas. Pendiente validar Composer y registrar el commit real de publicación.
