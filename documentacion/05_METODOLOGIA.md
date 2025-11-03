# V. METODOLOGÍA

## Enfoque Metodológico

Para el desarrollo del caso de uso **Modificar Amigos**, se aplicó una metodología de desarrollo iterativa e incremental, complementada con principios de **programación estructurada** y **arquitectura de tres capas**. Se siguió un enfoque práctico orientado a la implementación funcional inmediata.

## Metodología de Desarrollo de Software

### Arquitectura de Tres Capas

El proyecto se basa en la separación clara de tres capas:

#### 1. Capa de Presentación (Presentation Layer)
- **Responsabilidad**: Interfaz de usuario, formularios, visualización de datos
- **Tecnologías**: HTML5, CSS3, PHP (como motor de templates)
- **Archivos**: `pages/`, `admin/`, `templates/`
- **Función en el proyecto**: Mostrar formularios de modificación y listados de amigos

#### 2. Capa de Negocio (Business Layer)
- **Responsabilidad**: Lógica de negocio, validaciones, reglas de aplicación
- **Tecnologías**: PHP (funciones y clases)
- **Archivos**: `includes/auth.php`, `includes/functions.php`
- **Función en el proyecto**: Validar datos, gestionar sesiones, aplicar reglas de negocio para modificación

#### 3. Capa de Datos (Data Layer)
- **Responsabilidad**: Almacenamiento y recuperación de datos
- **Tecnologías**: JSON (archivo), Sistema de archivos
- **Archivos**: `includes/json_storage.php`, `database/data.json`, `uploads/fotos/`
- **Función en el proyecto**: Leer y escribir datos de amigos, gestionar archivos de fotos

### Proceso de Desarrollo Iterativo

#### Fase 1: Análisis y Diseño
1. Identificación de requisitos específicos del caso de uso
2. Diseño de la estructura del formulario de modificación
3. Planificación de la lógica de negocio necesaria
4. Definición de validaciones requeridas

#### Fase 2: Implementación de la Plantilla
1. Creación del formulario HTML con todos los campos
2. Integración con el sistema de templates existente
3. Aplicación de estilos CSS para presentación adecuada
4. Implementación de visualización de foto actual

#### Fase 3: Implementación de la Lógica de Negocio
1. Desarrollo de funciones para recuperar datos del contacto
2. Implementación de validaciones de permisos
3. Creación de funciones para procesar actualizaciones
4. Desarrollo de lógica de gestión de fotografías

#### Fase 4: Implementación de la Capa de Datos
1. Mejora de funciones de lectura/escritura JSON
2. Implementación de funciones específicas para actualización
3. Gestión de archivos físicos de fotografías
4. Implementación de eliminación de archivos antiguos

#### Fase 5: Implementación del Listado
1. Desarrollo de vista de listado de amigos
2. Integración de visualización de fotografías
3. Implementación de enlaces de modificación
4. Corrección de rutas dinámicas para diferentes entornos

#### Fase 6: Validación y Corrección
1. Pruebas en entorno local (XAMPP)
2. Corrección de problemas de rutas y URLs
3. Validación de subida de archivos
4. Pruebas en servidor remoto del docente
5. Corrección de problemas de detección de rutas en subdirectorios

## Técnicas y Recursos Utilizados

### Técnicas de Programación

1. **Programación Estructurada**: Código organizado en funciones modulares y reutilizables
2. **Separación de Responsabilidades**: Cada función tiene una responsabilidad única y bien definida
3. **Validación en Múltiples Capas**: Validación tanto en cliente (HTML5) como en servidor (PHP)
4. **Manejo de Errores**: Gestión adecuada de errores con mensajes informativos

### Recursos Tecnológicos

1. **PHP 7.4+**: Lenguaje del lado del servidor
2. **JSON**: Sistema de almacenamiento estructurado
3. **Sistema de Archivos**: Para almacenamiento físico de fotografías
4. **Sesiones PHP**: Para gestión de autenticación y permisos
5. **HTML5/CSS3**: Para interfaces de usuario
6. **Git**: Para control de versiones del proyecto

### Estrategias Metodológicas

#### Desarrollo Incremental
- Se implementó funcionalidad por funcionalidad
- Cada incremento era probado antes de continuar
- Se corrigían problemas inmediatamente al detectarlos

#### Refactorización Continua
- Se mejoraron funciones existentes cuando fue necesario
- Se optimizaron rutas y URLs para funcionar en múltiples entornos
- Se consolidó código duplicado

#### Pruebas en Múltiples Entornos
- Desarrollo en localhost (XAMPP)
- Despliegue y pruebas en servidor remoto
- Validación en múltiples navegadores

## Procedimientos Específicos por Objetivo

### Para la Plantilla de Modificación
1. Análisis del template layout existente
2. Diseño del formulario con todos los campos requeridos
3. Integración con sistema de mensajes y validaciones
4. Pruebas de visualización en diferentes navegadores

### Para el Código de Negocio
1. Revisión de funciones existentes en `auth.php`
2. Implementación de función `obtenerAmigo()` si no existe
3. Creación de función `actualizarAmigo()` con validaciones
4. Integración con sistema de almacenamiento JSON

### Para la Gestión de Fotografías
1. Análisis de función `subirArchivo()` existente
2. Mejora de validaciones (tipo MIME, extensión, tamaño)
3. Implementación de eliminación de archivo anterior
4. Generación de nombres únicos para archivos

### Para el Listado de Amigos
1. Utilización de función `listarAmigos()` existente
2. Desarrollo de loop para mostrar cada amigo
3. Integración de función `urlFoto()` para rutas correctas
4. Implementación de enlaces de modificación

## Validación y Verificación

### Criterios de Validación
- ✅ Todos los campos del formulario se muestran correctamente
- ✅ Los datos existentes se cargan en el formulario
- ✅ Las validaciones funcionan (campos requeridos, formato de email, etc.)
- ✅ La subida de fotografías funciona con validación adecuada
- ✅ Las fotografías se visualizan correctamente
- ✅ El listado muestra todos los amigos con sus fotos
- ✅ Las rutas funcionan tanto en localhost como en servidor remoto

### Herramientas de Validación
- Validación HTML: https://validator.w3.org/
- Pruebas en múltiples navegadores (Chrome, Firefox, Edge, Safari)
- Pruebas en ambos sistemas operativos (Windows, Linux)
- Verificación en servidor remoto del docente

---

**Máximo dos (2) páginas**

