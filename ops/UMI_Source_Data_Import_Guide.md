# UMI — preservación de datos de la aplicación fuente anterior

**Objetivo:** rescatar, con evidencia, los materiales y el estado de estudio que permanezcan en los navegadores donde se utilizó la PWA anterior.  
**Importante:** la exportación no significa que esos datos ya estén incorporados a Moodle.

## 1. Por qué hay que hacerlo antes de cerrar la PWA

La aplicación anterior guarda:
- Estado de estudio y progreso local en `localStorage`, bajo la clave `academia-ingles-v1:estado`.
- Paquetes de curso en IndexedDB, base `academia-ingles-v1`, almacén `packs`.
- Medios locales en IndexedDB, almacén `media`.

Estos datos pertenecen al origen web y al perfil del navegador que los creó. No se sincronizan automáticamente entre navegadores o dispositivos. Una exportación realizada en un dispositivo no contiene los datos que solo existan en otro.

## 2. Qué exportación sirve

Dentro de la PWA, abre **Ajustes / Perfil → App y datos → Exportar copia completa**.

El archivo descargado debe llamarse de forma similar a:

`academia-respaldo-AAAA-MM-DD.json`

La exportación manual completa incluye:
- `packs`: paquetes de cursos no embebidos.
- `estado`: progreso, respuestas y demás estado local guardado.
- `media`: medios almacenados por la aplicación.

La copia automática diaria es distinta: el código de la PWA guarda el objeto de estado `S` en el almacén IndexedDB `media` como `auto::fecha`. Esa copia automática **no** incluye los paquetes ni la colección completa de medios; por tanto, no sustituye la exportación manual completa.

## 3. Procedimiento de rescate

1. Usar el mismo equipo, perfil de navegador y dirección web con los que se estudiaba. No abrir una copia del sitio en otro dominio esperando encontrar esos datos.
2. Abrir la PWA y comprobar que aparecen los cursos, unidades y progreso habituales.
3. Entrar en Ajustes / Perfil, localizar “Exportar copia completa” y descargar el JSON.
4. Confirmar que el archivo existe y que su tamaño no es cero.
5. Guardar dos copias privadas: una en almacenamiento seguro y otra en un respaldo separado.
6. Repetir el procedimiento en cada dispositivo y perfil de navegador donde se haya estudiado. Conservar los archivos por separado y anotar el dispositivo/origen y la fecha de exportación.
7. No borrar datos del sitio, desinstalar la PWA, limpiar el navegador ni cambiar de dominio hasta verificar los respaldos.
8. Entregar el archivo únicamente por un canal privado y autorizado para el proceso de migración. No publicarlo en repositorios Git ni enlaces públicos.

## 4. Reglas de migración al expediente UMI

El JSON de la aplicación fuente es una fuente histórica local, no un expediente académico oficial. Antes de incorporarlo:

- Validar que `app` sea `academia-ingles-v1`.
- Registrar nombre/hash del archivo de respaldo, fecha de recepción y origen declarado.
- Inspeccionar paquetes y medios; verificar integridad y duplicados.
- Mapear curso, unidad y actividad a los IDs de Moodle solo cuando exista correspondencia inequívoca.
- Mantener separado el progreso de práctica local de las calificaciones y resultados de evaluación supervisada.
- No fabricar calificaciones, intentos, fechas ni finalizaciones que no puedan sustentarse con datos exportados.
- Mantener el original inalterado y trabajar sobre una copia.
- Generar un informe de elementos migrados, no migrados, ambiguos y descartados, con motivo.

Cuando no haya evidencia fiable para reproducir un estado antiguo en Moodle, conservarlo como antecedente importado o referencia de aprendizaje previo, sin transformarlo en una calificación oficial.

## 5. Comprobaciones del archivo

El exportador de la PWA crea un JSON con la forma general:

```json
{
  "app": "academia-ingles-v1",
  "packs": [],
  "estado": {},
  "media": []
}
```

Esta forma sirve como primera validación, pero no garantiza que cada paquete abra, que todos los medios estén completos o que exista una correspondencia directa con las actividades Moodle. La migración exige pruebas por paquete y por actividad.

## 6. Criterio de cierre del legado

La PWA solo podrá retirarse después de:
1. Recibir y verificar las exportaciones pertinentes de todos los dispositivos/perfiles usados.
2. Crear un inventario de paquetes, medios y estado local recuperado.
3. Aprobar el mapeo de las actividades con el equipo académico.
4. Ejecutar una importación piloto en Moodle de pruebas.
5. Comparar resultados y dejar acta de datos migrados y no migrados.

Hasta entonces, el archivo `legacy/academia-pwa/` permanece como código de referencia y las exportaciones locales permanecen bajo custodia privada.
