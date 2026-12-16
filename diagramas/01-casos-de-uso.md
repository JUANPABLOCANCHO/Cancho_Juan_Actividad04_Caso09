# Casos de uso — Actividad 04
```mermaid
flowchart LR
 O[Operador] --> C1([CU01 Consultar ticket])
 O --> C2([CU02 Abrir permanencia])
 O --> C3([CU03 Liquidar salida])
 S[Supervisor] --> C1
 S --> C4([CU04 Anular cobro])
 A[Auditoría] --> C1
 A --> C5([CU05 Consultar resumen])
 C2 -. include .-> C6([CU06 Validar permiso y ámbito])
 C3 -. include .-> C6
 C4 -. include .-> C6
 C1 -. include .-> C6
 C5 -. include .-> C6
 C7([CU07 Exportar CSV]) -. extend .-> C5
```
CU03 excluye Supervisión y Auditoría. Dos operadores del mismo rol, operador_centro y operador_terminal, tienen respuestas distintas sobre E-01 porque su ámbito está en la base de datos. El primero puede liquidar; el segundo recibe 403 sin escrituras. La consulta CU01 también restringe el ámbito.
