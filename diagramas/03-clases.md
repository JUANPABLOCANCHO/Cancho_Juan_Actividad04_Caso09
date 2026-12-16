# Clases y entidades — implementación
```mermaid
classDiagram
 class ControladorPHP {
   public/index.php
   POST / GET
 }
 class ServicioCaso {
   +abrir()
   +liquidar()
   +anular()
   +autorizar()
   +detalle()
   +resumen()
 }
 class RepositorioCaso {
   <<interface>>
   +buscar()
   +guardarOperacion()
 }
 class RepositorioPDO {
   +iniciar()
   +confirmar()
   +revertir()
   +permiso()
   +filas()
 }
 class Reglas {
   +fecha()
   +calcular()
 }
 class TicketEstadia {
   entrada: datetime
   salida: datetime
   tarifa_id: int
   gracia_min: int
   bloque_min: int
   tarifa_centimos: int
   estado: enum
 }
 class TarifaVersion {
   vigente_desde: datetime
   gracia_min: int
   bloque_min: int
   precio_centimos: int
 }
 class CargoEstadia {
   tipo: enum
   importe_centimos: int
 }
 class Movimiento {
   actor_id: int
   accion: enum
   registrado_en: datetime
   motivo: string
 }
 class Estacionamiento
 class Cuenta
 class Ambito {
   rol: enum
 }
 class ReporteCaso {
   <<abstract>>
   +render(filas)
 }
 class ReporteVista
 class ReporteCsv
 ControladorPHP --> ServicioCaso
 ServicioCaso --> RepositorioPDO
 RepositorioCaso <|.. RepositorioPDO
 ServicioCaso --> Reglas
 Estacionamiento "1" --> "0..*" TicketEstadia
 Estacionamiento "1" --> "0..*" TarifaVersion
 TarifaVersion "1" --> "0..*" TicketEstadia
 TicketEstadia "1" *-- "0..2" CargoEstadia
 TicketEstadia "1" --> "0..3" Movimiento
 Cuenta "1" --> "0..*" Movimiento
 Cuenta "1" --> "0..*" Ambito
 Estacionamiento "1" --> "0..*" Ambito
 ReporteCaso <|-- ReporteVista
 ReporteCaso <|-- ReporteCsv
 ControladorPHP --> ReporteCaso
```
Las entidades persistidas se representan mediante arreglos asociativos PDO, no clases de dominio separadas. El controlador es un archivo PHP procedural. La multiplicidad 0..2 de cargos permite máximo un Cargo y una Compensacion por ticket: UNIQUE(ticket_id,tipo) en MySQL, guardas de estado en PHP y SELECT FOR UPDATE dentro de la transacción. El historial permite una fila por acción; los fixtures iniciales no tienen Apertura porque son estados de partida. El ticket conserva su versión de tarifa y copia de valores. ReporteVista y ReporteCsv consumen las mismas filas del servicio.
