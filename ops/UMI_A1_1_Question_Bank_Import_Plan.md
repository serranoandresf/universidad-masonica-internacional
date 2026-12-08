# UMI — plan de importación de bancos de preguntas A1.1

**Curso destino:** `UMI-ENG-A1`  
**Unidad:** A1.1 · First Contact  
**Instancia destino:** Moodle de pruebas, todavía pendiente de despliegue.  
**Estado del plan:** fuentes identificadas y contadas; no importadas.

## 1. Fuentes privadas localizadas

| Banco | Archivo de origen | Cantidad | Tipos |
|---|---|---:|---|
| Práctica | `UMI_A1_1_Practice_Moodle_GIFT_v2.gift` | 50 | 40 selección múltiple + 10 respuesta corta |
| Evaluación final | `UMI_A1_1_Final_Moodle_GIFT_v2.gift` | 20 | 20 selección múltiple |

Los 50 IDs del banco de práctica son únicos dentro de ese archivo; los 20 IDs de la evaluación final también. Los dos archivos son fuentes separadas y deben permanecer en almacenamiento privado de trabajo. No copiarlos a este repositorio público porque incluyen las respuestas correctas y retroalimentación.

## 2. Ajustes necesarios antes de importar

El GIFT de práctica contiene la categoría:

`$CATEGORY: $course$/English A1.1/Practice and Final`

Como es el banco de práctica, preparar una copia de importación y cambiar únicamente su ruta de categoría a:

`$CATEGORY: $course$/English A1.1/Practice`

No modificar el original privado; conservar su SHA-256 y registrar el hash de la copia normalizada. La evaluación final debe ir a una categoría separada:

`$course$/English A1.1/Final assessment`

## 3. Tratamiento del ítem SA10

El banco de práctica incluye la pregunta corta SA10, que solicita una expresión cortés para pedir que repitan algo. El propio comentario de la fuente indica que pueden aceptarse equivalentes.

No configurar esa pregunta como calificación automática de coincidencia literal única. Antes de abrir el curso, un docente bilingüe debe optar por una de estas alternativas:
- convertirla en entrega de respuesta abierta con calificación manual; o
- aprobar una lista documentada de variantes válidas y probarlas en Moodle.

La decisión y la versión aprobada deben quedar registradas en el control académico del curso.

## 4. Procedimiento de carga en Moodle

1. Esperar a que exista una instancia Moodle 5.3.2 de pruebas con copia de seguridad operativa.
2. Mantener `UMI-ENG-A1` oculto para estudiantes.
3. Crear/confirmar categoría `A1.1 / Practice` y categoría `A1.1 / Final assessment`.
4. Cargar la copia normalizada del GIFT de práctica solo en la primera categoría.
5. Previsualizar y comprobar 50 preguntas; validar acentos, apóstrofes, opciones correctas, distractores y retroalimentación.
6. Cargar el GIFT final solo en la categoría de evaluación.
7. Previsualizar y comprobar 20 preguntas; validar identificadores, contenido y retroalimentación.
8. Confirmar que el banco de preguntas muestra exactamente 70 entradas sumando las dos categorías y que no hay duplicados.
9. Crear por separado el cuestionario de práctica y el cuestionario final. La importación GIFT no crea actividades de cuestionario, intentos, tiempo, ponderaciones, retroalimentación global ni criterios de finalización.
10. Ejecutar pruebas con una cuenta docente y otra estudiante de prueba, en un curso que siga oculto al público.
11. Guardar capturas de configuración, conteos, informe de importación y hash de los archivos fuente/copia de staging.

## 5. Reglas de evaluación

- No activar ponderación sumativa hasta la aprobación formal de la política del programa.
- La práctica debe ser formativa y ofrecer retroalimentación; su nota no debe confundirse con aprobación del nivel.
- La evaluación final objetiva debe convivir con las evidencias abiertas que requiera el diseño curricular.
- No inferir Speaking a partir de una respuesta escrita ni Listening a partir de un transcript sin audio auténtico.
- No conceder finalización del curso solo por abrir una lectura o importar el banco.
- No importar en el mismo contexto una copia consolidada y las copias individuales que repitan los mismos ítems.

## 6. Límites de evidencia

La localización de los bancos demuestra que existen dos fuentes de preguntas. No demuestra que:
- se haya localizado el paquete completo A1.1;
- estén disponibles o aprobadas todas las guías de estudiante y docente;
- se hayan importado los bancos a Moodle;
- exista un cuestionario Moodle configurado;
- las preguntas hayan pasado revisión pedagógica;
- el nivel A1 completo esté listo para matrícula.

Los seis paquetes curriculares A1.1–A1.6 deben seguir en estado de recuperación documental hasta localizar y auditar sus expedientes completos.
