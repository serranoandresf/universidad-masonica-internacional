# UMI — auditoría de paquetes fuente C1

**Fecha de revisión:** 9 de diciembre de 2026  
**Ámbito:** seis paquetes C1 localizados en la biblioteca privada UMI y verificación local de sus archivos ZIP, manifiestos y bancos GIFT.  
**Límite:** esta revisión acredita presencia e integridad técnica; no equivale a aprobación académica, revisión docente final ni importación en Moodle.

## Resultado

| Unidad | ZIP | CRC | Manifiesto | Práctica | Evaluación final | Estado Moodle |
|---|---:|---|---:|---:|---:|---|
| C1.1 | 296.101 bytes | PASS | 8/8 | 40/40 IDs únicos | 20/20 IDs únicos | No importada |
| C1.2 | 286.334 bytes | PASS | 8/8 | 40/40 IDs únicos | 20/20 IDs únicos | No importada |
| C1.3 | 267.701 bytes | PASS | 8/8 | 40/40 IDs únicos | 20/20 IDs únicos | No importada |
| C1.4 | 264.163 bytes | PASS | 8/8 | 40/40 IDs únicos | 20/20 IDs únicos | No importada |
| C1.5 | 276.824 bytes | PASS | 8/8 | 40/40 IDs únicos | 20/20 IDs únicos | No importada |
| C1.6 | 247.189 bytes | PASS | 8/8 | 40/40 IDs únicos | 20/20 IDs únicos | No importada |

Cada ZIP contiene nueve entradas: ocho recursos y un manifiesto. Los ocho recursos enumerados en cada manifiesto coinciden con el SHA-256 esperado. Los bancos se contaron a partir de registros GIFT con identificador de pregunta `::id::`; el total de IDs únicos coincide con el número de registros.

## SHA-256 de los archivos ZIP

| Unidad | SHA-256 |
|---|---|
| C1.1 | `478ed5f655858bc55cb4e7fa3ae428c6a439860bdd63a943943255020492127b` |
| C1.2 | `a3bee29726d3fe5258b9ec6753495ce3d0187146cf5a7d596a595b039bf6cd74` |
| C1.3 | `8e2715ea7032093c49f46cb240dee2887993e2f4ae1bd7472f158bdf71361494` |
| C1.4 | `dd93414aa10791129d4d2cfbdd61ade96a57648a981e69a1fb24dee08c3853d8` |
| C1.5 | `124d57c3af57a0247987b901a6b53a43f4c759bc2025f0e1e49125015684909e` |
| C1.6 | `f29a504192be7efb4f67c419a2f69a8fc72b248fcf4c794b1035c502acba0618` |

## Contenido sensible y control de publicación

Los paquetes incluyen guías docentes, claves de respuestas y rúbricas. Los ZIP originales no se copiaron a este repositorio público. Deben permanecer en almacenamiento privado y su eventual carga en Moodle debe separar el material de estudiante del material de docentes.

La validación SHA-256 y el recuento de preguntas no sustituyen:
- revisión pedagógica y editorial;
- comprobación de derechos y licencias de los recursos;
- revisión de audio y actividades de Speaking/Listening;
- aprobación institucional de criterios de evaluación y ponderaciones;
- pruebas de accesibilidad y experiencia del estudiante.

## Próximos pasos

1. Mantener C1.1–C1.6 como paquetes técnicamente íntegros, no publicados.
2. Revisar el mapa curricular de cada unidad y obtener aprobación académica.
3. Completar y aprobar medios de audio y evaluación oral donde correspondan.
4. Importar una unidad en staging, validar bancos y permisos, y probar con cuentas ficticias antes de replicar al resto.
5. Mantener claves docentes fuera del curso visible para estudiantes.

**Conclusión:** el nivel C1 dispone de seis paquetes fuente completos e íntegros, con 360 preguntas GIFT contabilizadas en total (240 de práctica y 120 finales). Ningún curso C1 se considera publicado, importado o listo para matrícula hasta cerrar QA y aceptación Moodle.
