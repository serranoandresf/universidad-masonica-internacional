# Universidad Masónica Internacional (UMI)

Este repositorio contiene únicamente el producto institucional UMI: su campus, configuración, documentación académica, herramientas de validación y despliegue. Es el repositorio central del campus y de la operación institucional de UMI.

## Plataforma central

- **Campus y expediente académico:** Moodle 5.3.2.
- **Base de datos:** PostgreSQL 18 persistente.
- **Sesiones y caché:** Redis.
- **Archivos de cursos y entregas:** almacenamiento persistente de Moodle.
- **Interfaz institucional:** tema Boost configurado con identidad visual UMI.
- **Idioma inicial:** español.
- **Zona horaria:** America/Bogota.

Moodle/PostgreSQL será la fuente de verdad académica. Los datos del navegador no serán fuente de progreso oficial.

## Actividad de vídeo UMI

- services/moodle/plugins/mod_umivideo/: código fuente de la actividad Moodle propia, empaquetado en `public/mod/umivideo` dentro de la imagen para vídeo protegido, avance sin duplicados, reanudación entre dispositivos, validación temporal de reportes, privacidad y respaldo.
- Requiere validación funcional en Moodle antes de habilitar estudiantes.

## Estructura del proyecto

- services/moodle/: imagen y configuración del campus.
- ops/: catálogo académico, estrategia de importación, gobernanza, apariencia y validación.
- .github/workflows/umi-ci.yml: validación de catálogos, construcción Docker y prueba de instalación limpia de Moodle con PostgreSQL.

## Provisión académica

- ops/UMI_Mapa_Categorias_Moodle_v1.csv: mapa de categorías.
- ops/UMI_Moodle_Course_Upload_Shells_v1.csv: 18 cascarones ocultos.
- ops/UMI_Course_Migration_Matrix.md: estrategia de migración por nivel.
- ops/UMI_A1_1_Question_Bank_Import_Plan.md: plan de bancos de preguntas A1.1.
- ops/UMI_Campus_Deployment_and_Acceptance.md: pruebas de aceptación.
- ops/UMI_Admissions_Privacy_and_Governance_Gate.md: control de admisiones, privacidad y menores.
- ops/UMI_Boost_Raw_SCSS_v1.scss: propuesta visual para Boost.

## Estado real

La rama principal ya ha superado validaciones de catálogo y construcciones previas de la imagen Moodle. El flujo actual añade una instalación limpia de Moodle con PostgreSQL y verifica el registro del módulo de vídeo, sus tablas, la regla de finalización y las funciones AJAX; la ejecución de esa prueba sigue pendiente de confirmación. Esto no significa que el campus esté desplegado, publicado o listo para matricular estudiantes. Faltan instalación en Railway, dominio y HTTPS, cuenta administrativa, respaldos restaurables, política de admisiones, importación piloto y pruebas reales.

Todos los cursos de provisión están ocultos. No abrir matrículas ni activar autoinscripción hasta completar las puertas de aceptación.

Moodle conserva su licencia GPL-3.0-or-later; las imágenes base y dependencias mantienen sus licencias respectivas.
