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

La aplicación PWA anterior se archiva en `legacy/academia-pwa/` como referencia y fuente auxiliar. Sus datos `localStorage` e `IndexedDB` no sustituyen el expediente central de Moodle.

## Provisión académica
- `ops/UMI_Mapa_Categorias_Moodle_v1.csv`: mapa de categorías.
- `ops/UMI_Moodle_Course_Upload_Shells_v1.csv`: 18 cascarones ocultos.
- `ops/UMI_Course_Migration_Matrix.md`: estrategia de migración por nivel.
- `ops/UMI_A1_1_Question_Bank_Import_Plan.md`: plan de importación privada de los bancos GIFT A1.1 localizados; no contiene respuestas.
- `ops/UMI_Legacy_Academia_Data_Preservation.md`: guía de rescate de datos locales antes de abandonar la PWA.
- `ops/audit_legacy_backup.py`: auditor de integridad/inventario del JSON exportado (no modifica el archivo ni adjudica calificaciones).
- `ops/UMI_Campus_Deployment_and_Acceptance.md`: configuración y pruebas.
- `ops/UMI_Admissions_Privacy_and_Governance_Gate.md`: control de decisión de admisiones, privacidad y protección de menores.

## Código del campus
El servicio Moodle se construye desde `services/moodle/`. La rama `umi-moodle-campus` prepara el código para revisión y despliegue en un entorno de pruebas.

## Estado
La existencia de código, CSV o paquetes **no significa** que el campus esté publicado, que haya usuarios activos o que se hayan importado cursos. Antes de abrir matrículas deben completarse dominio y HTTPS, instalación, respaldo restaurable de base de datos y archivos, roles/admisiones, configuración académica, importación piloto y pruebas de persistencia.

Moodle se descarga desde el sitio oficial y conserva su licencia GPL-3.0-or-later. Las imágenes base y dependencias mantienen sus licencias respectivas.
