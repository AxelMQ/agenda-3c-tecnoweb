# VI. MARCO TEÓRICO

## Contexto Teórico

El desarrollo de aplicaciones web modernas se basa en principios fundamentales de arquitectura de software, diseño de sistemas y mejores prácticas de programación. Este proyecto se enmarca en el contexto de desarrollo web con PHP y arquitectura de tres capas.

## Arquitectura de Tres Capas

### Definición

La **arquitectura de tres capas** (Three-Tier Architecture) es un patrón arquitectónico que separa una aplicación en tres niveles lógicos y físicos:

1. **Capa de Presentación**: Interfaz de usuario y lógica de presentación
2. **Capa de Lógica de Negocio**: Reglas de negocio y procesamiento de datos
3. **Capa de Datos**: Almacenamiento y gestión de información

### Ventajas

- **Separación de Responsabilidades**: Cada capa tiene una función específica y bien definida
- **Mantenibilidad**: Facilita el mantenimiento al aislar cambios en capas específicas
- **Escalabilidad**: Permite escalar cada capa independientemente
- **Reutilización**: La lógica de negocio puede ser reutilizada por diferentes interfaces
- **Testabilidad**: Facilita las pruebas al poder probar cada capa de forma independiente

### Aplicación en el Proyecto

En Agenda3C, esta arquitectura se implementa de la siguiente manera:
- **Presentación**: Templates HTML y páginas PHP que renderizan la interfaz
- **Negocio**: Funciones PHP que implementan la lógica de autenticación, validación y procesamiento
- **Datos**: Sistema JSON para almacenamiento estructurado y sistema de archivos para multimedia

## Desarrollo Web con PHP

### PHP como Lenguaje del Servidor

PHP (Hypertext Preprocessor) es un lenguaje de scripting del lado del servidor diseñado específicamente para desarrollo web. Sus características principales incluyen:

- **Sintaxis Similar a C/Java**: Facilita el aprendizaje para programadores con experiencia
- **Integración HTML**: Se puede incrustar directamente en código HTML
- **Amplia Compatibilidad**: Funciona en múltiples sistemas operativos y servidores web
- **Extensas Bibliotecas**: Proporciona funciones nativas para muchas tareas comunes

### Sesiones en PHP

Las sesiones permiten mantener información del usuario entre múltiples peticiones HTTP. En este proyecto se utilizan para:
- Autenticación de usuarios
- Almacenamiento de información de sesión (CI, nivel de acceso)
- Control de permisos y acceso a funcionalidades

### Manejo de Archivos

PHP proporciona funciones nativas para el manejo de archivos:
- `move_uploaded_file()`: Para mover archivos subidos desde formularios
- `file_exists()`: Para verificar existencia de archivos
- `unlink()`: Para eliminar archivos del sistema
- `$_FILES`: Array superglobal que contiene información de archivos subidos

## Almacenamiento de Datos

### JSON (JavaScript Object Notation)

JSON es un formato de texto ligero para intercambio de datos. Sus características:
- **Legible por Humanos**: Fácil de leer y escribir
- **Ligero**: Más compacto que XML
- **Independiente del Lenguaje**: Puede ser usado por múltiples lenguajes
- **Estructurado**: Permite representar objetos y arrays

En PHP, JSON se maneja con:
- `json_encode()`: Convierte datos PHP a formato JSON
- `json_decode()`: Convierte JSON a datos PHP

### Ventajas de JSON vs Base de Datos Relacional

Para proyectos pequeños o educativos:
- **Simplicidad**: No requiere configuración de servidor de base de datos
- **Portabilidad**: Un solo archivo contiene todos los datos
- **Facilidad de Respaldo**: Solo se necesita copiar un archivo
- **Suficiente para Prototipos**: Adecuado para aplicaciones con volumen bajo de datos

### Limitaciones de JSON

- No es adecuado para grandes volúmenes de datos
- No tiene transacciones ACID
- Consultas complejas son más difíciles de implementar
- Rendimiento puede degradarse con muchos datos

## Validación de Datos

### Validación en Cliente vs Servidor

**Validación en Cliente (HTML5)**:
- Proporciona feedback inmediato al usuario
- Reduce carga en el servidor
- Puede ser deshabilitada, por lo que no es suficiente por sí sola

**Validación en Servidor (PHP)**:
- Esencial para seguridad
- Última línea de defensa contra datos maliciosos
- Siempre debe implementarse, incluso si hay validación en cliente

### Tipos de Validación Implementados

1. **Validación de Campos Requeridos**: Verificación de que campos obligatorios no estén vacíos
2. **Validación de Formato**: Verificación de formato de email, teléfono, etc.
3. **Validación de Archivos**: Verificación de tipo MIME, extensión, tamaño máximo
4. **Validación de Permisos**: Verificación de que el usuario tenga permisos para realizar la acción

## Gestión de Archivos Subidos

### Proceso de Subida

1. **Recepción**: El archivo se recibe en `$_FILES`
2. **Validación**: Verificación de tipo, tamaño, errores
3. **Procesamiento**: Generación de nombre único, verificación de directorio
4. **Almacenamiento**: Movimiento del archivo a directorio permanente
5. **Registro**: Actualización de referencia en sistema de datos

### Seguridad en Subida de Archivos

- Validación de tipo MIME real (no solo extensión)
- Validación de tamaño máximo
- Nombres únicos para evitar sobrescritura
- Almacenamiento fuera del directorio web público (si es posible)
- Sanitización de nombres de archivo

## Estado del Arte en Desarrollo Web

### Frameworks y Librerías Modernas

Aunque este proyecto utiliza PHP puro, el estado del arte incluye:
- Frameworks como Laravel, Symfony, CodeIgniter
- Librerías de frontend como React, Vue, Angular
- ORMs (Object-Relational Mapping) para abstracción de bases de datos
- APIs REST para separación frontend/backend

### Mejores Prácticas Actuales

- **Separación de Responsabilidades**: Cada componente tiene una función específica
- **Principio DRY (Don't Repeat Yourself)**: Evitar código duplicado
- **Validación en Múltiples Niveles**: Cliente y servidor
- **Manejo Adecuado de Errores**: Mensajes informativos sin exponer detalles internos
- **Control de Versiones**: Uso de Git para gestión de código

## Referencias Conceptuales

Este proyecto se basa en conceptos fundamentales de:
- **Ingeniería de Software**: Arquitectura, diseño, patrones
- **Desarrollo Web**: HTTP, formularios, sesiones, seguridad
- **Bases de Datos**: Conceptos de persistencia (aplicados a JSON)
- **Programación Estructurada**: Funciones, módulos, organización de código

---

**Máximo dos (2) páginas**

