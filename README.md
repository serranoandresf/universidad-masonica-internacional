# Universidad Masónica Internacional (UMI)

Este repositorio conserva la transición del proyecto anterior **ACADEMIA** hacia su producto institucional definitivo: **Universidad Masónica Internacional (UMI)**.

## Fuente de verdad
- **Campus y expediente académico:** Moodle 5.3.2.
- **Base de datos:** PostgreSQL 18, persistente.
- **Archivos de cursos y entregas:** volumen persistente de Moodle.
- **Sesiones:** Redis.
- **Interfaz institucional:** tema Boost de Moodle con la identidad visual UMI.
- **Idioma de instalación:** español.
- **Zona horaria de servidor:** America/Bogota.

La aplicación PWA anterior no se utiliza como registro académico definitivo. Sus paquetes y materiales pueden servir como fuentes de migración, pero sus datos de `localStorage` e `IndexedDB` no sustituyen el expediente central de Moodle.

## Código del campus
El servicio Moodle se construye desde `services/moodle/`. La guía de configuración, la identidad visual y las pruebas de aceptación están en `ops/`.

## Estado
La rama `umi-moodle-campus` prepara el código para revisión y despliegue en un entorno de pruebas. La existencia de estos archivos **no significa** que el campus esté publicado, que haya usuarios activos o que se hayan importado cursos.

Antes de abrir matrículas deben completarse, como mínimo: dominio y HTTPS, cuenta administrativa, respaldo restaurable de base de datos y archivos, roles/admisiones, configuración académica, importación piloto y pruebas de persistencia entre dispositivos.
