# IV. OBJETIVOS

## Objetivo General

Implementar el caso de uso **Modificar Amigos** en la aplicación Agenda Personal 3C, utilizando arquitectura de tres capas, que permita actualizar información personal de contactos (nombre, teléfono, celular, correo electrónico) y gestionar la subida de fotografías con validación adecuada, cumpliendo con los requisitos académicos de la práctica U4-3 SC.

## Objetivos Específicos

### 1. Elaborar la Plantilla de Modificación de Amigos

**Verbo**: Elaborar  
**Acción**: Desarrollar el formulario HTML necesario para el caso de uso Modificar Amigos que incluya:
- Campo para nombre completo
- Campo para teléfono fijo
- Campo para celular
- Campo para correo electrónico
- Campo para subir/actualizar fotografía
- Visualización de la fotografía actual (si existe)
- Botones de acción (Guardar, Cancelar)

**Relación causa-efecto**: La plantilla es la interfaz necesaria para que el usuario pueda visualizar y editar los datos del contacto.

**Alcanzable con la metodología**: Utilizando HTML5 y el sistema de templates existente, se puede crear el formulario con todos los campos requeridos.

### 2. Implementar el Código de Negocio para Visualizar la Plantilla de Modificación

**Verbo**: Implementar  
**Acción**: Desarrollar la lógica en la capa de negocio que:
- Recupere los datos del contacto seleccionado desde la capa de datos
- Valide los permisos del usuario para modificar el contacto
- Prepare los datos para ser mostrados en la plantilla
- Maneje la lógica de visualización del formulario

**Relación causa-efecto**: El código de negocio es necesario para conectar la capa de presentación con la capa de datos y aplicar reglas de negocio.

**Alcanzable con la metodología**: Utilizando PHP y las funciones existentes en `includes/auth.php`, se puede implementar la recuperación y preparación de datos.

### 3. Desarrollar el Código para Actualizar los Datos de los Amigos

**Verbo**: Desarrollar  
**Acción**: Crear la funcionalidad que:
- Valide los datos recibidos del formulario
- Actualice la información en el sistema de almacenamiento (JSON)
- Maneje la actualización de la fotografía (si se proporciona una nueva)
- Elimine la fotografía anterior cuando se suba una nueva
- Muestre mensajes de éxito o error según corresponda

**Relación causa-efecto**: Esta funcionalidad permite persistir los cambios realizados por el usuario en el sistema de almacenamiento.

**Alcanzable con la metodología**: Utilizando las funciones de `json_storage.php` y `functions.php`, se puede implementar la lógica de actualización.

### 4. Implementar el Sistema de Subida de Fotografías con Validación

**Verbo**: Implementar  
**Acción**: Desarrollar el mecanismo que:
- Valide el tipo de archivo (solo imágenes: JPG, PNG, GIF)
- Valide el tamaño del archivo (máximo 5MB)
- Genere nombres únicos para evitar sobrescritura
- Almacene físicamente el archivo en el directorio `uploads/fotos/`
- Actualice la referencia en el almacenamiento JSON
- Elimine archivos anteriores al actualizar

**Relación causa-efecto**: La validación previene errores y problemas de seguridad, mientras que la gestión adecuada de archivos asegura la integridad de los datos.

**Alcanzable con la metodología**: Utilizando la función `subirArchivo()` mejorada y validaciones PHP, se puede implementar este sistema de forma robusta.

### 5. Crear el Código para Listar los Amigos con sus Respectivas Fotografías

**Verbo**: Crear  
**Acción**: Desarrollar la vista que:
- Recupere todos los amigos desde la capa de datos
- Muestre la lista de amigos en formato tabular o de tarjetas
- Visualice las fotografías de cada amigo (o un placeholder si no tiene foto)
- Proporcione un botón o enlace para modificar cada amigo
- Maneje correctamente las rutas de las imágenes (considerando subdirectorios)

**Relación causa-efecto**: El listado permite al usuario visualizar todos sus contactos y acceder fácilmente a la funcionalidad de modificación.

**Alcanzable con la metodología**: Utilizando el template layout existente y las funciones de `json_storage.php`, se puede crear esta vista completa.

### 6. Validar y Probar el Funcionamiento Completo del Sistema

**Verbo**: Validar  
**Acción**: Verificar que:
- Todas las funcionalidades implementadas trabajen correctamente
- Las validaciones funcionen como se espera
- Las rutas y URLs se generen correctamente en diferentes entornos (localhost y servidor)
- El sistema funcione tanto en entorno local como en el servidor del docente

**Relación causa-efecto**: La validación asegura que el sistema cumple con los requisitos y funciona correctamente en diferentes entornos.

**Alcanzable con la metodología**: Mediante pruebas sistemáticas en múltiples navegadores y en ambos entornos (local y servidor remoto).

---

**Cada objetivo específico contribuye directamente al logro del objetivo general, formando una cadena lógica de implementación.**

---

**Máximo una (1) página**

