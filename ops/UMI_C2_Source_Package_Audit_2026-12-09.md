# UMI — auditoría de paquetes fuente C2

**Fecha de revisión:** 9 de diciembre de 2026  
**Ámbito:** archivos visibles en la biblioteca privada UMI y verificación local de los paquetes C2.1 y C2.2.  
**Límite:** esta revisión acredita presencia e integridad técnica de los archivos examinados; no equivale a aprobación académica ni a importación en Moodle.

## Resultado ejecutivo

| Unidad | Evidencia localizada | Integridad | Banco de práctica | Evaluación final | Estado Moodle |
|---|---|---|---:|---:|---|
| C2.1 | ZIP completo y manifiesto interno | CRC correcto; SHA-256 8/8 | 40 preguntas, IDs únicos | 20 preguntas, IDs únicos | No importada |
| C2.2 | ZIP completo y manifiesto interno | CRC correcto; SHA-256 8/8 | 40 preguntas, IDs únicos | 20 preguntas, IDs únicos | No importada |
| C2.3 | Siete archivos sueltos: guía estudiante, guía docente, dos GIFT, mapa de actividades, instrucciones y clave/rúbricas | No hay ZIP ni manifiesto visibles en su carpeta consultada | Banco localizado | Banco localizado | No importada |
| C2.4 | El registro maestro enumera archivos, pero la carpeta visible consultada no contiene archivos | No verificable con los archivos actuales | Declarado en registro | Declarado en registro | No importada |
| C2.5 | El registro maestro enumera archivos, pero la carpeta visible consultada no contiene archivos | No verificable con los archivos actuales | Declarado en registro | Declarado en registro | No importada |
| C2.6 | El registro maestro enumera archivos, pero la carpeta visible consultada no contiene archivos | No verificable con los archivos actuales | Declarado en registro | Declarado en registro | No importada |

## Comprobaciones reproducibles

### C2.1

- Archivo: `UMI_C2.1_Paquete_Completo_v1.zip`
- Tamaño: 308.246 bytes
- SHA-256 del ZIP: `f2c94de7628c67a3b42957629971212324063cb188585c7004e08b191d83cc53`
- Prueba ZIP/CRC: PASS
- Entradas del ZIP: 9 (ocho recursos y el manifiesto)
- Manifiesto interno: 8 de 8 archivos coinciden con SHA-256.
- Banco de práctica: 40 registros con nombre y 40 IDs únicos.
- Evaluación final: 20 registros con nombre y 20 IDs únicos.

### C2.2

- Archivo: `UMI_C2.2_Paquete_Completo_v1.zip`
- Tamaño: 281.245 bytes
- SHA-256 del ZIP: `a9d391933d5d70192c6457514efa21ccadb88229992b731efaa03c6768d83a89`
- Prueba ZIP/CRC: PASS
- Entradas del ZIP: 9 (ocho recursos y el manifiesto)
- Manifiesto interno: 8 de 8 archivos coinciden con SHA-256.
- Banco de práctica: 40 registros con nombre y 40 IDs únicos.
- Evaluación final: 20 registros con nombre y 20 IDs únicos.

## Tratamiento de material sensible

Los ZIP C2.1 y C2.2 incluyen claves de respuestas y rúbricas destinadas exclusivamente a docentes. Los archivos originales y sus contenidos no se copiaron a este repositorio público. Deben mantenerse en almacenamiento privado y, cuando Moodle esté operativo, cargarse en un área/categoría con permisos restringidos al personal docente.

## Diferencia entre registro y archivos disponibles

El inventario maestro `UMI_C2_Resource_File_Register_v1.csv` contiene metadatos de archivos previstos para C2.4, C2.5 y C2.6. Sin embargo, en la consulta de la biblioteca realizada el 9 de diciembre de 2026, las carpetas correspondientes no devolvieron archivos. Por eso esos recursos se describen como **registrados pero no localizados en la biblioteca visible**, no como inexistentes en todos los repositorios.

C2.3 tiene siete archivos sueltos visibles, pero no se encontró allí un paquete ZIP ni un manifiesto SHA-256. Se requiere reconstruir o recibir un contenedor versionado y un manifiesto antes de declararlo equivalente a C2.1/C2.2.

## Próximos pasos de control

1. Conservar C2.1 y C2.2 como candidatos a piloto; mantenerlos ocultos hasta revisión docente y aceptación de evaluación.
2. Recuperar o reconstruir el paquete versionado de C2.3 y sus hashes.
3. Recuperar los archivos efectivos de C2.4–C2.6 desde el custodio/fuente correspondiente; contrastar cada archivo contra el inventario.
4. Comprobar licencias, accesibilidad, audio, rúbricas, coherencia curricular y separación de claves docentes antes de importar.
5. Importar únicamente en una instancia de pruebas y capturar evidencia Moodle de la creación real de recursos y preguntas.

**Conclusión:** C2.1 y C2.2 tienen evidencia técnica sólida de paquete completo e íntegro. La evidencia visible actual no permite declarar completo el nivel C2 ni autorizar su publicación.
