# UMI — despliegue y aceptación del campus

**Producto:** Universidad Masónica Internacional (UMI)  
**Rama de implementación:** `main`  
**Núcleo:** Moodle 5.3.2  
**Estado:** instalación limpia y registro del módulo verificados en CI; prueba ampliada de integración del módulo en ejecución; despliegue de producción y aceptación en navegador aún pendientes.

## Identidad del sitio

| Ajuste | Valor |
|---|---|
| Nombre completo | Universidad Masónica Internacional |
| Nombre corto | UMI |
| Idioma inicial | Español (`es`) |
| Zona horaria de PHP y del sitio | `America/Bogota` |
| Tema | Boost |
| Azul institucional | `#17324D` |
| Dorado institucional | `#B69A62` |
| Idiomas de interfaz por fases | Español, inglés, portugués y francés |

El archivo `UMI_Boost_Raw_SCSS_v1.scss` se aplica desde los ajustes avanzados del tema Boost. No se instala un tema PHP de terceros ni se sustituyen plantillas del núcleo.

## Servicios e infraestructura

- Moodle/Apache/PHP 8.4.28: servicio web público por HTTPS en el proxy de Railway.
- PostgreSQL 18: privado, con volumen persistente.
- Redis 8.2: privado, con contraseña generada y volumen persistente.
- `moodledata`: volumen persistente montado en `/var/moodledata`.
- Cron de Moodle: ejecutado dentro del contenedor Moodle cada 60 segundos.

No exponer PostgreSQL ni Redis a Internet. No escalar Moodle a varias réplicas mientras `moodledata` dependa de un volumen local exclusivo de un servicio.

## Variables del servicio Moodle

Definir en Railway; no registrar secretos en Git:

| Variable | Valor / regla |
|---|---|
| `MOODLE_URL` | URL pública HTTPS exacta |
| `MOODLE_DB_HOST` | dominio privado de PostgreSQL |
| `MOODLE_DB_PORT` | `5432` |
| `MOODLE_DB_NAME` | base de datos del servicio PostgreSQL |
| `MOODLE_DB_USER` | usuario del servicio PostgreSQL |
| `MOODLE_DB_PASSWORD` | referencia secreta al password de PostgreSQL |
| `MOODLE_REDIS_HOST` | dominio privado del servicio Redis |
| `MOODLE_REDIS_PORT` | `6379` |
| `MOODLE_REDIS_PASSWORD` | referencia secreta al password de Redis |
| `MOODLE_ADMIN_EMAIL` | correo institucional confirmado |
| `MOODLE_ADMIN_PASSWORD` | secreto aleatorio generado por Railway |
| `MOODLE_LANG` | `es` |
| `MOODLE_SITE_NAME` | Universidad Masónica Internacional |
| `MOODLE_SITE_SHORTNAME` | UMI |
| `PHP_TIMEZONE` | America/Bogota |
| `MOODLE_CRON_ENABLED` | `true` |
| `MOODLE_CRON_INTERVAL` | `60` |

Nunca incluir valores secretos en commits o documentación pública.

## Pruebas P0 antes de matrículas

1. Build y deployment en estado SUCCESS.
2. Dominio propio, HTTPS válido y URL canónica.
3. Instalación limpia de Moodle y registro de `mod_umivideo` verificados en CI; en producción, instalación inicial completa y login administrativo verificado.
4. Crear curso, reiniciar el servicio y comprobar que persiste.
5. Subir un archivo, reiniciar y volver a descargarlo.
6. Completar una actividad y cuestionario; comprobar el estado en otro navegador/dispositivo.
7. Salir de un cuestionario antes de enviarlo y verificar que el intento queda en estado correcto.
8. Hacer backup de PostgreSQL y `moodledata`; restaurar en un entorno separado.
9. Probar permisos de estudiante, docente y administrador.

No abrir matrículas hasta superar las pruebas críticas. La zona horaria del sitio se fija mediante la CLI oficial de configuración de Moodle en cada arranque.

## Reglas académicas

- Abrir una página no equivale a dominar el contenido.
- Definir las condiciones de finalización por actividad.
- Los cuestionarios deben conservar intentos, respuestas y calificaciones de Moodle.
- Las tareas abiertas siguen pendientes hasta la calificación por rúbrica.
- Para SCORM, verificar estado, score y suspend data.
- No importar simultáneamente XML y GIFT de un mismo banco.
- No eliminar actividades usadas por estudiantes sin migrar finalizaciones y calificaciones.

## Límites abiertos

- Seguimiento de vídeo: `mod_umivideo` ya pasó la instalación limpia, el registro del módulo, la comprobación de sus tablas y el descubrimiento de la regla de finalización. El CI actual añade una prueba de uso que cubre archivo privado, API de progreso, unión de intervalos, limitación de reportes, reanudación y finalización automática; resultado pendiente. También faltan vídeo decodificable en navegador, cambio de dispositivo real, sustitución del archivo y respaldo/restauración funcional de un curso.
- Admisión masónica/familiar: diseñar verificación mínima separada del expediente académico.
- Política jurídica y de privacidad: aprobación legal pendiente.
- Cursos A1/A2/B1: localizar 18 paquetes individuales no encontrados en la auditoría del espacio compartido.
- B2.1–B2.6: aprobar formalmente el mapa a U19–U24.
- B2.7–B2.10 son materiales suplementarios, no unidades del índice base de 36.
- Audio C2: una pista por aprobar y 22 no generadas, según inventario.
