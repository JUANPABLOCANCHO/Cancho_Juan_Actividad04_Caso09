# Secuencia — CU03
```mermaid
sequenceDiagram
 actor C as Cuenta
 participant W as public/index.php
 participant S as ServicioCaso
 participant R as RepositorioPDO
 participant D as MySQL
 C->>W: POST id + CSRF + reloj de prueba opcional
 W->>S: liquidar(actor de sesión,id,salida)
 S->>R: buscar y permiso
 R->>D: SELECT parametrizado
 alt Rol o local no autorizado
 S-->>W: Prohibido
 W-->>C: HTTP 403
 else Autorizado
 S->>R: iniciar
 R->>D: BEGIN y SELECT FOR UPDATE
 R-->>S: Ticket y permiso releídos
 alt Estado no abierto o salida anterior
 S->>R: revertir
 R->>D: ROLLBACK
 W-->>C: HTTP 409
 else Válido
 S->>S: Reglas::calcular con tarifa copiada
 S->>R: UPDATE ticket + INSERT cargo + INSERT movimiento
 R->>D: Escrituras parametrizadas
 alt Fallo de escritura
 D-->>R: Excepción
 S->>R: revertir
 R->>D: ROLLBACK
 W-->>C: HTTP 500 controlado
 else Éxito
 S->>R: confirmar
 R->>D: COMMIT
 W-->>C: HTTP 303 a GET del detalle
 end
 end
 end
```
Sin sesión un POST de modificación redirige al acceso. Los datos mal formados se rechazan antes de la escritura. En la segunda lectura se comprueba nuevamente el permiso y el estado.
