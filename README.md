# Sprint 3 — POO y Patrones de Diseño

Ejercicios de patrones de diseño en PHP, organizados por principio SOLID aplicado.

## Estructura

```
01Task_L1_E1/
├── S/   → Single Responsibility — Olympic Games
└── D/   → Dependency Inversion  — Payment Methods

01Task_L1_E2/
├── O/   → Open/Closed           — Instruments (Strategy)
└── I/   → Interface Segregation — Home Appliances
```

---

## L1_E1 · S — Olympic Games

Gestión de atletas, eventos y resultados en unas Olimpiadas.

**Clases:** `Athlete`, `Event`, `Result`, `OlympicGame`

**Concepto:** cada clase tiene una única responsabilidad; `OlympicGame` actúa como contenedor que gestiona colecciones. Validación con excepciones en constructores.

```bash
php 01Task_L1_E1/S/index.php
```

---

## L1_E1 · D — Payment Methods

Sistema de pagos con múltiples métodos intercambiables.

**Clases:** `PaymentMethode` (interfaz), `BankTransfer`, `PaypalPaymentGateway`, `StripePaymentGateway`, `PaymentProcessor`

**Concepto:** `PaymentProcessor` depende de la abstracción (`PaymentMethode`), no de implementaciones concretas. Nuevos métodos de pago se añaden sin modificar el procesador.

```bash
php 01Task_L1_E1/D/classes/index.php
```

---

## L1_E2 · O — Instruments (Strategy Pattern)

Diferentes instrumentos implementan la misma interfaz y son usados de forma intercambiable.

**Clases:** `InstrumentInterface`, `Piano`, `Drums`, `Guitar`, `InstrumentPlayer`

**Concepto:** abierto a extensión (nuevos instrumentos), cerrado a modificación. `InstrumentPlayer` recibe la estrategia por inyección.

```bash
php 01Task_L1_E2/O/index.php
```

---

## L1_E2 · I — Home Appliances (Interface Segregation)

Electrodomésticos con interfaces pequeñas y específicas en lugar de una única interfaz genérica.

**Interfaces:** `IMachinePowerControl` (`turnOn`, `turnOff`), `IMachineWash`, `IMachineHeat`

**Clases:** `WashingMachine` implementa `IMachinePowerControl + IMachineWash`; `ElectricHeater` implementa `IMachinePowerControl + IMachineHeat`.

**Concepto:** ninguna clase se ve obligada a implementar métodos que no usa. `ElectricHeater` no sabe nada de `wash()`, ni `WashingMachine` de `heat()`.

```bash
php 01Task_L1_E2/I/index.php
```

---

## Patrones y principios aplicados

| Ejercicio | Principio SOLID | Patrón |
|-----------|----------------|--------|
| S — Olympic Games | Single Responsibility | Encapsulación / Colecciones |
| D — Payments | Dependency Inversion | Strategy + DI |
| O — Instruments | Open/Closed | Strategy + Interface |
| I — Appliances | Interface Segregation | Múltiples interfaces específicas |

**Requisitos:** PHP 8.0+
