# UMI — admisiones, privacidad y puerta de gobierno

**Estado:** diseño preventivo; la política institucional de admisión sigue pendiente de resolución.  
**Aplicación:** cualquier portal de solicitud, verificación de elegibilidad y acceso al campus Moodle.

## 1. Contradicción documental que debe resolverse

Se identificaron dos directrices que no deben ejecutarse simultáneamente:

- El diagnóstico maestro del proyecto describe una universidad digital privada con admisión exclusiva para masones y familiares autorizados.
- El borrador del Proyecto Educativo Institucional (PEI) indica que la UMI no condicionará el acceso a la pertenencia a una organización o comunidad y basará la admisión en criterios académicos publicados.

**No se debe codificar una regla de exclusividad definitiva ni abrir solicitudes hasta que el órgano competente apruebe una política única, versionada y documentada en acta.**

La arquitectura técnica se prepara para mantener la elegibilidad separada del expediente, y permitir activar o no una puerta de admisión después de la decisión formal. No se debe inferir que una escuela de estudios masónicos implica por sí misma una restricción de admisión de todo el campus.

## 2. Separación de dominios de información

### 2.1 Sistema de admisiones y elegibilidad

Si la política adoptada requiere verificación de pertenencia o vínculo familiar, esa comprobación se tramitará en el dominio restringido de admisiones. El acceso será limitado al personal expresamente autorizado para verificar solicitudes.

Datos mínimos propuestos:
- Identificador de solicitud.
- Datos de identidad y contacto estrictamente necesarios.
- Tipo de elegibilidad declarado, si la política aprobada lo exige.
- Estado de revisión: pendiente, aprobado, rechazado, suspendido o revocado.
- Fecha, responsable y fundamento de la decisión.
- Referencia protegida al expediente probatorio; no copiar documentos al curso Moodle.

La política de admisión deberá definir qué vínculos familiares califican, quién puede verificarlos, qué evidencia se acepta, por cuánto tiempo se conserva, cómo se corrigen errores y cómo se tramita una apelación.

### 2.2 Sistema académico Moodle

Moodle será la fuente oficial del expediente académico:
- Usuario y credenciales.
- Matrículas y roles académicos.
- Cursos, actividades y finalizaciones.
- Intentos, notas, rúbricas y entregas.
- Historial académico y constancias que correspondan.

Moodle no debe almacenar:
- Afiliación a logias, obediencias u otras entidades.
- Nombres de logia, número de miembro, cargos, rituales o detalles de pertenencia.
- Documentos privados de comprobación de vínculos familiares.
- Notas internas de los verificadores de admisiones.

Cuando proceda, el puente de integración enviará a Moodle únicamente un indicador neutro de elegibilidad o una cohorte autorizada, por ejemplo `umi_eligible=true` o `admission_status=approved`. No enviará la naturaleza de la afiliación ni los documentos probatorios.

## 3. Estados y reglas de acceso propuestas

| Estado | Acceso |
|---|---|
| Solicitud pendiente | Portal de solicitud y seguimiento propio; sin matrícula ni acceso a cursos |
| En revisión | Sin acceso académico; personal autorizado puede revisar el expediente de admisión |
| Aprobado | Puede completarse la creación de cuenta y asignarse el rol académico que corresponda |
| Rechazado | Sin acceso académico; habilitar canal de revisión/apelación conforme a política |
| Suspendido | Suspender nuevos accesos académicos según procedimiento formal; preservar expediente y trazabilidad |
| Revocado | Retirar elegibilidad futura conforme a política y debido proceso; no borrar calificaciones legítimas ya obtenidas |

Estos estados son una propuesta de flujo, no una decisión institucional ya aprobada.

## 4. Protección de familiares y menores

- No habilitar la categoría de Formación Juvenil ni cuentas de menores hasta aprobar una política específica de salvaguarda.
- Definir verificación de edad, consentimiento informado del representante cuando proceda, identidad del acudiente, roles, comunicación segura, moderación, denuncias y respuesta a incidentes.
- Evitar comunicaciones privadas no supervisadas entre adultos y menores.
- Limitar los datos visibles para docentes a lo necesario para enseñar y evaluar.
- No publicar nombres, documentos, parentescos ni pertenencia de una familia en listas o certificados públicos.

## 5. Privacidad y seguridad operativa

- Separar permisos de admisiones, soporte, coordinación académica, docentes y administradores técnicos.
- Activar autenticación multifactor para cuentas privilegiadas.
- Aplicar mínimo privilegio, registro de acceso y revisión periódica de permisos.
- Cifrar tránsito HTTPS y proteger respaldos con control de acceso.
- Definir retención y eliminación por categoría de datos antes de recolectar documentos.
- No copiar documentos de admisión, listados de miembros ni datos familiares a GitHub, issues, logs o backups de desarrollo.
- Usar datos ficticios en staging y pruebas automatizadas.
- Crear un procedimiento de incidentes, recuperación y atención de solicitudes del titular.
- Realizar una revisión jurídica y de protección de datos antes de abrir el registro; este documento no sustituye un concepto jurídico.

## 6. Puertas de aprobación previas al lanzamiento

| Gate | Aprobación requerida | Evidencia de cierre |
|---|---|---|
| GOV-01 | Definir si la UMI será exclusiva o abierta según criterios académicos | Acta/resolución institucional y versión de política |
| GOV-02 | Definir vínculo familiar elegible, si aplica | Reglamento y matriz de evidencia permitida |
| GOV-03 | Aprobar tratamiento de datos de admisión | Aviso, finalidad, base jurídica, retención, acceso y proceso de derechos |
| GOV-04 | Definir política de menores y salvaguarda | Política aprobada, responsables y controles |
| GOV-05 | Definir reconocimiento/alcance legal de la oferta | Revisión jurídica de nombre, publicidad, credenciales y programas |
| GOV-06 | Aprobar integración de elegibilidad con Moodle | Especificación de campos neutros, API autenticada y pruebas de permisos |

No abrir la matrícula, la autoinscripción ni los formularios de elegibilidad hasta cerrar los gates que correspondan.

## 7. Restricciones del MVP

Hasta contar con esas decisiones:
- No crear formulario que pregunte por logia, obediencia, parentesco o número de miembro.
- No sincronizar datos de pertenencia con Moodle.
- No habilitar autoinscripción pública.
- Mantener los cursos ocultos y el registro de estudiantes desactivado.
- Usar únicamente cuentas ficticias en pruebas.
- Aplicar el aviso de que el proyecto y su denominación no equivalen por sí solos a reconocimiento oficial como institución de educación superior ni autorizan a expedir títulos.

## 8. Próxima implementación técnica

Después de la resolución, implementar un pequeño servicio de admisiones separado del LMS, con base de datos y permisos propios. El servicio autenticará al solicitante y al verificador, aplicará el flujo autorizado y emitirá una señal de elegibilidad firmada o autenticada a Moodle. Moodle recibirá solo el dato mínimo para permitir el enrolment. No construir un segundo LMS ni duplicar el historial académico.
