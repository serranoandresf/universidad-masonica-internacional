# Módulo Vídeo UMI

Complemento de actividad instalado en `public/mod/umivideo` en la distribución Moodle 5.3. Actividad para vídeo protegido, reanudación entre dispositivos y registro de tiempo visto único.

- Los archivos se almacenan en el área privada de Moodle y se sirven mediante pluginfile tras comprobar inicio de sesión y capacidad del módulo.
- La posición de reanudación y los intervalos vistos se guardan en PostgreSQL.
- Los rangos solapados se fusionan, por lo que repetir un tramo no suma tiempo de cobertura dos veces.
- El servidor exige que exista un archivo de vídeo y limita la cobertura nueva según el tiempo transcurrido entre reportes (hasta 2x con tolerancia).
- El profesor puede activar la regla nativa `completion\custom_completion` de Moodle 5.3 para definir el porcentaje único requerido.
- La API de privacidad exporta y elimina el progreso personal; al borrar registros también recalcula la finalización automática para evitar estados obsoletos.
- El contenido y el vídeo se incluyen en respaldos/restauraciones de curso con los archivos de clases en las rutas oficiales *_stepslib.php.

Limitación del piloto: la duración procede del reproductor HTML5 y la telemetría sigue siendo informada por el navegador. La limitación temporal dificulta los reportes instantáneos, pero un cliente modificado aún puede falsificar eventos o simular reproducción a tiempo real. No debe usarse como prueba infalible de atención o anti-trampa.

Requiere validación funcional en Moodle 5.3.2 con PostgreSQL antes de habilitar estudiantes. El análisis sintáctico, las pruebas independientes de intervalos y la construcción Docker no sustituyen las pruebas reales de permisos, reproducción y restauración.
