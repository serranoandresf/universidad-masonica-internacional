# Universidad Masónica Internacional (UMI)

Este repositorio contiene **únicamente el producto institucional UMI**: su campus, configuración, documentación académica, herramientas de validación y despliegue. No es un repositorio de una aplicación genérica de academia.

## Plataforma central

- **Campus y expediente académico:** Moodle 5.3.2.
- **Base de datos:** PostgreSQL 18 persistente.
- **Sesiones y caché:** Redis.
- **Archivos de cursos y entregas:** almacenamiento persistente de Moodle.
- **Interfaz institucional:** tema Boost configurado con identidad visual UMI.
- **Idioma inicial:** español.
- **Zona horaria:** America/Bogota.

Moodle/PostgreSQL será la fuente de verdad académica. Los datos del navegador no serán fuente de progreso oficial.

## Estructura del proyecto

- `services/moodle/`: imagen y configuración del campus.
- `ops/`: catálogo de categorías/cursos, estrategia de importación, gobernanza, apariencia, validación y aceptación.
- `.github/workflows/umi-ci.yml`: validación de catálogos y construcción automatizada de la imagen.

## Provisión académica

- `ops/UMI_Mapa_Categorias_Moodle_v1.csv`: mapa de categorías académicas.
- `ops/UMI_Moodle_Course_Upload_Shells_v1.csv`: 18 cascarones ocultos.
- `ops/UMI_Course_Migration_Matrix.md`: estrategia de migración por nivel.
- `ops/UMI_A1_1_Question_Bank_Import_Plan.md`: plan de importación de los bancos de preguntas A1.1.
- `ops/UMI_Source_Data_Import_Guide.md`: procedimiento para examinar datos fuente exportados de navegadores antes de decidir si son migrables.
- `ops/audit_source_backup.py`: auditor de integridad estructural; no adjudica calificaciones.
- `ops/UMI_Campus_Deployment_and_Acceptance.md`: configuración y pruebas de aceptación.
- `ops/UMI_Admissions_Privacy_and_Governance_Gate.md`: control de admisiones, privacidad y protección de menores.
- `ops/UMI_Boost_Raw_SCSS_v1.scss`: propuesta visual para Boost.

## Estado real

El código está preparado en la rama principal y ha superado la validación de catálogos, la prueba interna del auditor y la construcción automatizada de la imagen Moodle. **Eso no significa que el campus esté desplegado, publicado o listo para matricular estudiantes.** Aún se requieren la instalación en Railway, dominio y HTTPS, cuenta administrativa, respaldos restaurables, política de admisiones, importación piloto y pruebas de persistencia entre dispositivos.

Todos los cursos de provisión están ocultos. No abrir matrículas ni activar autoinscripción hasta completar las puertas de aceptación.

Moodle se descarga desde su sitio oficial y conserva su licencia GPL-3.0-or-later. Las imágenes base y dependencias mantienen sus licencias respectivas.
