# Módulo Vídeo UMI

Actividad Moodle 5.3 para vídeo protegido, reanudación entre dispositivos y registro de tiempo visto único.

- Los archivos se almacenan en el área privada de Moodle y se sirven mediante pluginfile tras comprobar inicio de sesión y capacidad del módulo.
- La posición de reanudación y los intervalos vistos se guardan en PostgreSQL.
- Los rangos solapados se fusionan, por lo que repetir un tramo no suma tiempo de cobertura dos veces.
- El profesor puede activar la regla nativa `completion\custom_completion` de Moodle 5.3 para definir el porcentaje único requerido.
- La API de privacidad exporta y elimina el progreso personal.
- El contenido y el vídeo se incluyen en respaldos/restauraciones de curso con los archivos de clases en las rutas oficiales *_stepslib.php.

Limitación del piloto: la duración procede del reproductor HTML5 y la telemetría es informada por el navegador. Se limitan los segmentos y se eliminan solapamientos, pero un cliente modificado podría falsificar eventos. No debe usarse como prueba infalible de atención o anti-trampa.

Requiere validación funcional en Moodle 5.3.2 con PostgreSQL antes de habilitar estudiantes. El análisis sintáctico, las pruebas independientes de intervalos y la construcción Docker no sustituyen las pruebas reales de permisos, reproducción y restauración.
