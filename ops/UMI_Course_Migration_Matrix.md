# UMI — matriz de migración y carga académica

## 1. Modelo de cursos

Se adopta un curso Moodle por nivel de inglés (A1, A2, B1, B2, C1, C2), con seis unidades como secciones. Así el estudiante conserva una sola matrícula por nivel y Moodle guarda finalizaciones y calificaciones dentro del expediente del mismo curso. No crear 36 cursos independientes sin una decisión curricular que lo justifique.

Estructura base del curso: sección 0 (bienvenida, resultados, navegación, evaluación y accesibilidad); secciones 1–6 (unidades); sección 7 (prueba de logro y recuperación); sección 8 (glosario, bibliografía y continuidad).

## 2. Catálogo técnico inicial

- 12 cursos generales MAS/FAM/GEN como cascarones ocultos.
- 6 cursos de inglés UMI-ENG-A1 a UMI-ENG-C2 como cascarones ocultos.
- Total: 18 cascarones, todos `visible=0`, formato `topics`, con seguimiento de finalización activado y sin auto-matrícula.
- Las categorías se crean primero y manualmente. La importación CSV de cursos no debe asumirse como creadora de categorías.
- Ejecutar la carga en modo Preview; no permitir borrado ni actualización de cursos existentes.

Archivos de provisión:
- `UMI_Mapa_Categorias_Moodle_v1.csv`
- `UMI_Moodle_Course_Upload_Shells_v1.csv`

## 3. Estado de la evidencia documental

| Nivel | Base documental encontrada | Estado que debe respetarse |
|---|---|---|
| A1 | La auditoría de trazabilidad no localizó los seis expedientes/ZIP completos A1.1–A1.6. Se localizaron por separado dos fuentes GIFT de A1.1: práctica (50 ítems: 40 selección múltiple + 10 respuesta corta) y evaluación final (20 ítems de selección múltiple), ambas con IDs únicos. | Tratar los bancos como fuentes separadas pendientes de revisión/importación. No declarar A1.1 completo: faltan el expediente completo y las guías de estudiante/docente localizadas en esta auditoría. Revisar respuesta corta SA10 manualmente. |
| A2 | Índice curricular y bancos parciales preliminares | Paquetes por unidad no localizados en la auditoría; recuperar desde repositorio/custodio |
| B1 | Índice curricular y bancos parciales preliminares | Paquetes por unidad no localizados en la auditoría; recuperar desde repositorio/custodio |
| B2 | Seis paquetes núcleo B2.1–B2.6; archivos y hashes informados como íntegros | Firmar el mapa B2.1→U19 ... B2.6→U24 antes de liberar; B2.7–B2.10 suplementarios |
| C1 | Seis ZIP de unidad con guías, bancos y mapas Moodle | Auditar medios, ponderaciones y aprobación académica |
| C2 | Seis ZIP de unidad y banco XML/GIFT consolidado de referencia | 22 de 23 pistas pendientes de generación y una por aprobación editorial; no afirmar Listening/Audio completo |

La existencia de un archivo o un hash válido demuestra integridad documental, no aprobación pedagógica ni importación Moodle.

## 4. Cómo importar cada paquete

Para el piloto específico A1.1, seguir `UMI_A1_1_Question_Bank_Import_Plan.md`. Los GIFT localizados son fuentes privadas de preguntas; no copiarlos a este repositorio público. La categoría interna del archivo de práctica requiere normalización en una copia de staging antes de importar.

1. Identificar el shortname del curso-nivel.
2. Confirmar código, título, versión y manifiesto SHA-256.
3. Revisar guía de estudiante y guía docente por separado.
4. Publicar para estudiantes únicamente guía, actividades y recursos destinados al alumno.
5. Mantener claves, rúbricas internas y guías docentes en un repositorio/contexto restringido a los roles correspondientes.
6. Crear las seis secciones y asignar identificadores estables a actividades.
7. Importar un único formato principal del banco (Moodle XML o GIFT); no importar ambos al mismo contexto.
8. Configurar cuestionarios, intentos, revisión, tiempo y notas después de importar el banco.
9. Configurar tareas abiertas y rúbricas de calificación.
10. Probar con cuenta estudiante y docente en staging. Capturar evidencias y mantener oculto hasta la aprobación.

## 5. Progreso y protección del expediente

- La fuente académica de verdad es Moodle/PostgreSQL, no el almacenamiento del navegador.
- Conservar por actividad y unidad: estado de finalización, intentos, respuestas, calificaciones, retroalimentación, fechas y entregas.
- No marcar como aprobado al estudiante por haber abierto una lectura.
- No sustituir ni borrar actividades que ya tengan intentos o calificaciones sin migración explícita.
- Para SCORM, verificar que el paquete comunica completion_status, success_status, score y suspend_data de acuerdo con su estándar.
- Posición y cobertura de vídeo requieren telemetría del lado del servidor y prueba de reconexión/cambio de dispositivo.

## 6. Condición de publicación

Un curso solo se muestra y matricula tras pasar la revisión de integridad, derechos, accesibilidad, alineación curricular, evaluación, importación de prueba, roles y restauración de backup. La provisión de un cascarón oculto no significa que el curso esté aprobado.
