# Evidencias de pruebas — Actividad 04 · Caso 09

**Estudiante:** Juan Pablo Cancho Carcasi  
**Institución:** IESTP Benjamín Franklin  
**Curso:** Taller de Programación Web — VI ciclo  
**Docente:** Ing. Fernando Leandro Flores Coayla  
**Actividad:** Tarifación de permanencias en estacionamiento  
**Fecha de ejecución local:** 15 de diciembre de 2026 (fechas simuladas: 10 y 11 de diciembre de 2026).

## Control de versiones y alcance

Repositorio previsto: https://github.com/JUANPABLOCANCHO/Cancho_Juan_Actividad04_Caso09 (pendiente de publicación).

El campo `PENDIENTE_COMMIT` identifica el commit de publicación del código probado; debe reemplazarse por el identificador real después de publicar el proyecto completo. No se dispone todavía de dicho identificador.

Se conservaron los archivos de código del ZIP original. Las 18 capturas proceden de la ejecución del estudiante; se convirtieron de WebP a PNG sin editar su contenido. Las pruebas unitarias y sintaxis se revisaron en el entorno de preparación; la integración y la consulta MySQLi fueron ejecutadas en XAMPP por el estudiante. Composer no ha sido validado con su ejecutable.

## Instalación

- Requisito: esquema, datos ficticios y procedimiento almacenado.
- Cuenta: administrador local de phpMyAdmin.
- Datos iniciales: base nueva de práctica `estacionamiento_caso09`.
- Pasos: importar `01-esquema.sql`; seleccionar explícitamente la base; importar `02-datos.sql` y `03-resumen.sql`.
- Esperado: siete tablas, dos locales, seis cuentas, seis asignaciones de ámbito, cuatro tarifas y dos tickets de partida; procedimiento `resumen_local`.
- Real: el esquema informó nueve consultas; hubo avisos #1046 y un primer intento de datos sin base seleccionada. Tras seleccionar la base, la importación de datos fue exitosa. El procedimiento se creó; la nota #1305 correspondía al intento de eliminar un procedimiento aún inexistente.
- Estado posterior MySQL: siete tablas visibles; sistema operativo y procedimiento confirmado mediante el resumen de auditoría.
- Commit: `PENDIENTE_COMMIT`.

![01-instalacion-esquema](evidencias/01-instalacion-esquema.png)

![02-instalacion-datos](evidencias/02-instalacion-datos.png)

![03-procedimiento-almacenado](evidencias/03-procedimiento-almacenado.png)

## Datos comunes y restauración

E-01 (Centro) y E-02 (Terminal) entran el 10/12/2026 a las 23:55:00. Ambos guardan tarifa de 200 céntimos, gracia de 10 minutos y bloque de 30 minutos. Desde el 11/12/2026 a las 00:00:00 la tarifa vigente pasa a 300. Los escenarios independientes parten de tickets Abiertos, sin salida, cargo ni historial; se restauró E-01 entre pruebas y se conservaron las capturas previas. P05 continúa con la liquidación y la anulación del mismo ticket. La integración crea una base independiente `estacionamiento_caso09_pruebas` y restaura sus fixtures entre escenarios. No se debe aplicar la restauración a una base real.

## P01 — Límite gratuito

- Requisito: RF03, R01.
- Cuenta: `operador_centro`.
- Datos iniciales: E-01 Abierto, tarifa 200, gracia 10, bloque 30.
- Pasos: consultar E-01, fijar salida 11/12/2026 00:05:00 y liquidar; consultar MySQL. Un primer intento sin reloj fijo produjo 6949 minutos y 46400 céntimos; se restauró el fixture y se repitió con la hora correcta.
- Esperado: 10 minutos, cero bloques, cargo 0 y estado Liquidado; un cargo y un movimiento.
- Real: navegador informó 10 minutos, 0 bloques, 0 céntimos. Integración confirmó el cargo y rechazó una segunda liquidación.
- Estado posterior MySQL: Liquidado, salida 00:05:00, tarifa 200, cargo 0, una fila de cargo y una de historial.
- Commit: `PENDIENTE_COMMIT`.

![04-P01-limite-gratuito](evidencias/04-P01-limite-gratuito.png)

![05-P01-verificacion-mysql](evidencias/05-P01-verificacion-mysql.png)

## P02 — Primer minuto cobrable

- Requisito: RF03, R01 y R02.
- Cuenta: `operador_centro`.
- Datos iniciales: E-01 restaurado, condiciones originales.
- Pasos: liquidar el 11/12/2026 a las 00:06:00; consultar detalle. La integración repite el escenario y comprueba persistencia y doble liquidación.
- Esperado: 11 minutos, 1 bloque, cargo 200 (no 300).
- Real: el navegador mostró Liquidado, versión 1, tarifa copiada 200, cargo 200 e historial de liquidación; integración OK.
- Estado posterior MySQL: integración confirmó Liquidado, cargo 200, una fila de cargo y un movimiento, sin cambios ante segundo intento. No se tomó una captura SQL independiente de P02 en la base principal antes de restaurarla; la salida de integración respalda el estado.
- Commit: `PENDIENTE_COMMIT`.

![06-P02-primer-minuto-cobrable](evidencias/06-P02-primer-minuto-cobrable.png)

## P03 — Borde del bloque

- Requisito: RF03, R01 y R02.
- Cuentas: `operador_centro`, `operador_terminal` (navegador); `operador_centro` (integración).
- Datos iniciales: E-01 y E-02 equivalentes con entrada a 23:55 y tarifa 200; en integración se abrió otro ticket equivalente de Centro.
- Pasos: restaurar E-01 y liquidar a 00:35; iniciar sesión Terminal y liquidar E-02 a 00:36; comparar ambos en MySQL.
- Esperado: 40 minutos = 200; 41 minutos = 400.
- Real: ambos importes correctos, también en integración.
- Estado posterior MySQL: E-01 y E-02 Liquidados, tarifas originales de 200, cargos 200 y 400; cada uno con una fila de cargo y una de historial.
- Commit: `PENDIENTE_COMMIT`.

![07-P03-borde-40-minutos](evidencias/07-P03-borde-40-minutos.png)

![08-P03-borde-41-minutos](evidencias/08-P03-borde-41-minutos.png)

![09-P03-verificacion-mysql](evidencias/09-P03-verificacion-mysql.png)

## P04 — Fecha anterior

- Requisito: RF03, R02.
- Cuenta: `operador_centro`.
- Datos iniciales: E-01 restaurado, entrada 10/12/2026 23:55:00.
- Pasos: intentar liquidar con salida 10/12/2026 23:54:00; consultar MySQL.
- Esperado: conflicto 409, ninguna escritura confirmada.
- Real: mensaje «La salida es anterior a la entrada. (HTTP 409)»; integración comprobó igualdad de instantáneas antes y después.
- Estado posterior MySQL: Abierto, salida NULL, cargo NULL, cero filas de cargo y cero movimientos.
- Commit: `PENDIENTE_COMMIT`.

![10-P04-fecha-anterior](evidencias/10-P04-fecha-anterior.png)

![11-P04-verificacion-mysql](evidencias/11-P04-verificacion-mysql.png)

## P05 — Anulación y compensación

- Requisito: RF03, RF04, RF05.
- Cuentas: `operador_centro`, `supervisor_centro`.
- Datos iniciales: E-01 Abierto tras P04.
- Pasos: liquidar el 11/12 a 00:36; anular a 00:37 con motivo «Anulación de cobro por prueba académica P05.»; consultar SQL. En integración se repite la anulación a 00:38.
- Esperado: Anulado, cargo original 400, compensación única -400, neto 0; segundo intento rechazado sin cambios.
- Real: navegador confirmó «Cobro anulado; cargo original conservado». La segunda anulación fue rechazada por el servicio en integración (excepción Conflicto y comparación de instantáneas); no se realizó un segundo POST manual en navegador.
- Estado posterior MySQL: tarifa 200, cargo original 400, dos filas de cargo (400 y -400), dos movimientos, neto 0. La integración confirmó que la segunda anulación no modifica ninguna fila.
- Commit: `PENDIENTE_COMMIT`.

![12-P05-liquidacion](evidencias/12-P05-liquidacion.png)

![13-P05-anulacion-correcta](evidencias/13-P05-anulacion-correcta.png)

![14-P05-verificacion-mysql](evidencias/14-P05-verificacion-mysql.png)

## P06 — Mismo rol, recurso ajeno

- Requisito: RF03, CU06.
- Cuentas: `operador_terminal` y `operador_centro`.
- Datos iniciales: E-01 Abierto de Centro, restaurado en base de integración.
- Pasos: ejecutar `pruebas/integracion.php`; el script captura ticket, cargos e historial, intenta liquidar E-01 a 00:06 con actor Terminal (id 2) y compara las tres colecciones. Luego repite con Centro (id 1).
- Esperado: Terminal denegado por ámbito (Prohibido, equivalente a 403 en el controlador), sin cambios; Centro autorizado, cargo 200.
- Real: consola `OK P06 otro ambito sin cambios` y `OK P06 mismo rol autorizado`.
- Estado posterior MySQL: la instantánea completa fue idéntica tras el rechazo; el intento autorizado dejó cargo 200. Es una prueba del servicio contra MySQL, no una captura HTTP 403 del navegador.
- Commit: `PENDIENTE_COMMIT`.

![15-pruebas-integracion](evidencias/15-pruebas-integracion.png)

## P07 — Fallo de escritura y rollback

- Requisito: RF03, operación atómica.
- Cuenta: `operador_centro` (actor de prueba).
- Datos iniciales: E-01 Abierto sin cargos ni historial, en base aislada.
- Pasos: crear temporalmente en la base de pruebas un trigger `BEFORE INSERT ON movimiento` que lanza `SIGNAL SQLSTATE '45000'` con mensaje `Fallo intencional P07`. Ejecutar liquidación a 00:06. El servicio ya había ejecutado UPDATE del ticket e INSERT del cargo cuando intenta registrar el movimiento. Comparar instantáneas, eliminar el trigger en `finally`, repetir sin fallo.
- Esperado: reversión de ticket, cargo e historial; tras retirar el trigger, cargo 200.
- Real: consola `OK P07 rollback de ticket, cargo e historial` y `OK P07 repeticion sin fallo`.
- Estado posterior MySQL: instantánea igual antes/después del fallo; repetición con cargo 200. El fallo se provocó únicamente en la base de pruebas. El escenario ejecuta el servicio, no un error 500 capturado desde navegador.
- Commit: `PENDIENTE_COMMIT`.

![15-pruebas-integracion](evidencias/15-pruebas-integracion.png)

## Variación individual — Gracia de 12 minutos

- Requisito: RF02, RF03, R02.
- Cuenta: `operador_centro` (integración).
- Datos iniciales: E-01 conserva gracia 10 y tarifa 200; nuevo tarifario de Centro desde 11/12 a 01:00, gracia 12, bloque 30 y tarifa 300.
- Pasos: mantener E-01, insertar nueva versión y abrir un ticket a 01:00; liquidar E-01 a 00:06 y el nuevo a 01:11.
- Esperado: ambos con 11 minutos; E-01 cobra 200, nuevo 0 porque conserva gracia 12.
- Real: `OK Variacion gracia 10 frente a 12`.
- Estado posterior MySQL: liquidaciones confirmadas por servicio contra la base de pruebas, cargos devueltos 200 y 0. No se cambió la base principal ni se realizó demostración manual adicional.
- Commit: `PENDIENTE_COMMIT`.

![15-pruebas-integracion](evidencias/15-pruebas-integracion.png)

## RF05 — Resumen y exportación CSV

- Requisito: RF05, CU05 y CU07.
- Cuenta: `auditoria_centro`.
- Datos iniciales: E-01 Anulado de Centro, cargo 400 y ajuste -400; E-02 de Terminal no pertenece al ámbito.
- Pasos: consultar del 11/12/2026 al 11/12/2026, exportar CSV sin cambiar filtros y abrirlo en Bloc de notas.
- Esperado: Centro, fecha 2026-12-11, cargos 400, compensaciones -400, neto 0, mismos datos en ambas salidas.
- Real: la interfaz y el CSV muestran exactamente esos valores; la integración verificó el resumen.
- Estado posterior MySQL: operación de lectura; el estado previo de E-01 queda conservado (comprobado por MySQLi posterior).
- Commit: `PENDIENTE_COMMIT`.

![16-resumen-auditoria](evidencias/16-resumen-auditoria.png)

![17-exportacion-csv](evidencias/17-exportacion-csv.png)

## Consulta de solo lectura — MySQLi

- Requisito: script MySQLi de consulta del mismo esquema (entrega reproducible), RF01.
- Cuenta: conexión local configurada en el proyecto; sin sesión web, ejecución CLI.
- Datos iniciales: E-01 Anulado tras P05 en la base principal.
- Pasos: ejecutar `C:\xampp\php\php.exe pruebas\consulta_mysqli.php E-01` desde la carpeta raíz del proyecto.
- Esperado: mismos datos que el detalle PDO, sin escritura.
- Real: JSON con local Centro, estado Anulado, entrada 2026-12-10 23:55:00, salida 2026-12-11 00:36:00, tarifa_id 1, gracia 10, bloque 30, tarifa 200, cargo 400, filas_cargo 2, neto 0, filas_historial 2.
- Estado posterior MySQL: consulta SELECT parametrizada, sin modificaciones previstas; coincide con el registro comprobado en P05.
- Commit: `PENDIENTE_COMMIT`.

![18-consulta-mysqli](evidencias/18-consulta-mysqli.png)

## Pruebas unitarias, sintaxis e integración

- `php pruebas/reglas.php`: 10 comprobaciones correctas. [Salida](pruebas/resultado-reglas.txt).
- `php -l`: 11 archivos PHP sin errores de sintaxis. [Salida](pruebas/resultado-sintaxis.txt).
- `C:\xampp\php\php.exe pruebas\integracion.php`: 14 líneas OK y mensaje de integración terminada, según captura real. P01–P07 completos, resumen y variación. La base independiente se conserva para inspección; el script no debe repetirse sin preparar otra base de pruebas según LEEME.
- Commit: `PENDIENTE_COMMIT`.

![15-pruebas-integracion](evidencias/15-pruebas-integracion.png)

## Justificación de diseño y ubicación de las reglas

- CU03 excluye Supervisión y Auditoría: solo Operación del local del recurso puede liquidar. Dos cuentas con el mismo rol reciben respuestas diferentes: Operador Terminal es rechazado al intentar liquidar E-01; Operador Centro obtiene cargo 200 (P06).
- `public/index.php` identifica actor desde sesión, separa GET y POST y valida CSRF; el servicio decide permiso usando el local del ticket obtenido de la base, no el local declarado por el cliente.
- `src/ServicioCaso.php`: `autorizar()` consulta ámbito; `liquidar()` relee el ticket con bloqueo dentro de `atomica()` y valida estado; `atomica()` revierte cualquier excepción. P07 prueba el rollback cuando falla la tercera escritura.
- `src/Reglas.php`: `fecha()` valida fecha/hora; `calcular()` toma minutos completos con `intdiv`, aplica gracia y redondeo entero de bloques, usa la tarifa copiada. La salida anterior genera Conflicto.
- `sql/01-esquema.sql`: `UNIQUE(ticket_id,tipo)` garantiza máximo un cargo y una compensación por ticket; las relaciones permiten cero o más movimientos de historial y un máximo de dos filas de cargo bajo los tipos definidos. Las claves foráneas vinculan el ticket con su local y versión de tarifa; CHECK respalda consistencia de estado y fechas. PHP y el bloqueo de filas impiden doble liquidación y doble anulación.
- `src/ReporteCaso.php`: HTML y CSV representan las mismas filas del servicio. `sql/03-resumen.sql` aplica ámbito y fechas a los movimientos económicos.
- Diagramas ajustados al proyecto: [casos de uso](diagramas/01-casos-de-uso.md), [secuencia](diagramas/02-secuencia.md), [clases](diagramas/03-clases.md).

## Declaración de uso de IA

Se utilizó IA para apoyar el desarrollo y la documentación. Se comprobó la sugerencia de calcular minutos completos y bloques enteros, conservando la tarifa original. Las pruebas unitarias de 10 min 59 s y P01–P03 confirmaron los límites; el ajuste consistió en truncar los segundos antes de descontar gracia y usar división entera para redondear hacia arriba, evitando cobrar fracciones de minuto. También se comprobó la sugerencia de agrupar las tres escrituras de liquidación en una transacción mediante P07. El estudiante instaló los SQL en XAMPP, ejecutó las liquidaciones y anulación con reloj fijo, consultó MySQL, ejecutó integración y MySQLi y exportó CSV. Las capturas corresponden a esas acciones.

## Conclusión

RF01–RF05 cuentan con comprobaciones de funcionamiento, P01–P07 se ejecutaron correctamente en integración y se dispone de evidencia de navegador, SQL y CLI según el escenario. La validación del ejecutable Composer y la publicación del repositorio con el commit real permanecen pendientes. No se afirma que P06, P07 o la variación se hayan ejecutado manualmente en navegador.
