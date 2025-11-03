# III. EL PROBLEMA

## Situación Problemática

En la aplicación **Agenda Personal 3C**, inicialmente solo se contaba con funcionalidades para crear y consultar información de contactos (amigos). Sin embargo, faltaba una pieza fundamental en el sistema de gestión: la capacidad de **modificar** la información existente de los contactos.

### Diagnóstico de la Situación Actual

La aplicación presentaba las siguientes limitaciones:

1. **Ausencia de Funcionalidad de Modificación**: No existía una interfaz ni lógica de negocio para actualizar datos de contactos ya registrados en el sistema.

2. **Información Estática**: Una vez creado un contacto, su información quedaba inmutable, obligando a los usuarios a eliminar y recrear contactos para corregir errores o actualizar datos.

3. **Falta de Gestión de Fotografías**: El sistema no contaba con mecanismos para subir, actualizar o visualizar fotografías de los contactos, limitando la información almacenada.

4. **Interfaz Incompleta**: No existía una vista que permitiera listar todos los amigos con sus respectivas fotografías y opciones de edición.

### Causas Identificadas

- **Fase de Desarrollo Incompleta**: El proyecto había sido implementado parcialmente, cubriendo solo las operaciones básicas de creación y consulta.

- **Falta de Validación de Archivos**: El sistema no contaba con mecanismos para validar y gestionar la subida de archivos multimedia (fotografías).

- **Arquitectura No Completamente Explotada**: Aunque se tenía una arquitectura de tres capas, no se había implementado todas las operaciones CRUD necesarias para una aplicación completa.

### Pronóstico

Sin la implementación del caso de uso de modificación:
- Los usuarios se verían limitados en la gestión de sus contactos
- La aplicación no cumpliría con los estándares mínimos de un sistema de gestión completo
- No se aprovecharía completamente la arquitectura de tres capas implementada
- El proyecto académico quedaría incompleto según los requisitos de la práctica

## Formulación del Problema

### Pregunta Principal

¿Cómo implementar el caso de uso **Modificar Amigos** en la aplicación Agenda Personal 3C, que permita actualizar información personal (nombre, teléfono, celular, correo electrónico) y gestionar fotografías de contactos, utilizando arquitectura de tres capas y cumpliendo con los requisitos de validación y seguridad?

### Preguntas Específicas

1. ¿Cómo diseñar y desarrollar la plantilla de modificación que muestre los datos existentes del contacto y permita su edición?

2. ¿Qué lógica de negocio es necesaria para recuperar, validar y actualizar la información de los amigos en la capa correspondiente?

3. ¿Cómo implementar un sistema robusto de subida de fotografías que valide tipo, tamaño y formato de archivos, y elimine fotografías anteriores al actualizar?

4. ¿Cómo crear una vista que liste todos los amigos con sus respectivas fotografías y proporcione acceso a la funcionalidad de modificación?

### Alcance del Problema

El problema se limita a:
- La implementación del caso de uso específico de modificación de amigos
- La gestión de fotografías dentro del contexto de este caso de uso
- El funcionamiento dentro de la arquitectura de tres capas existente
- La utilización de JSON como sistema de almacenamiento

### Limitaciones

- El sistema utiliza almacenamiento JSON, no base de datos relacional
- Se mantiene la estructura de tres capas ya implementada
- Se respeta el sistema de autenticación y permisos existente
- Las fotografías deben cumplir con validaciones de tipo y tamaño

---

**Máximo una (1) página**

