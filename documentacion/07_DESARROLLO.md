# VII. DESARROLLO

## Actividades de Desarrollo Según Metodología

El desarrollo del caso de uso **Modificar Amigos** se realizó siguiendo la metodología de desarrollo iterativa con arquitectura de tres capas. A continuación se detallan las actividades implementadas:

## 1. Desarrollo de la Plantilla de Modificación

### 1.1 Análisis de Templates Existentes

Se analizó la estructura del template layout (`templates/layout.html`) para mantener consistencia visual y funcional con el resto de la aplicación.

### 1.2 Diseño del Formulario

Se creó el formulario de modificación en `pages/personas.php` con los siguientes campos:

- **Nombre completo** (`per_nom`, `per_appm`): Campos de texto para nombre y apellidos
- **Teléfono fijo** (`per_telf`): Campo de texto para teléfono
- **Celular** (`per_cel`): Campo de texto para número celular
- **Correo electrónico** (`per_email`): Campo de tipo email con validación HTML5
- **Fotografía** (`per_foto`): Campo de tipo file para subir imagen
- **Visualización de foto actual**: Se muestra la foto existente (si hay) antes de la subida

### 1.3 Integración con Sistema de Mensajes

Se integró el sistema de mensajes existente (`mostrarMensaje()`) para informar al usuario sobre:
- Éxito en la actualización
- Errores en validación
- Problemas en subida de archivos

## 2. Implementación de la Lógica de Negocio

### 2.1 Funciones en Capa de Negocio

#### Archivo: `includes/auth.php`

**Función `obtenerAmigo($per_cod)`**:
- Recupera los datos de un amigo específico desde la capa de datos
- Utiliza `obtenerAmigoJSON()` para acceder al almacenamiento JSON
- Retorna array con todos los datos del contacto

**Función `listarAmigos()`**:
- Obtiene la lista completa de amigos
- Utiliza `listarAmigosJSON()` para recuperar desde JSON
- Retorna array de arrays con datos de todos los contactos

**Función `actualizarAmigo($per_cod, $datos)`**:
- Procesa la actualización de datos de un amigo
- Valida permisos (propietario puede modificar todos, amigo solo a sí mismo)
- Llama a `actualizarAmigoJSON()` para persistir cambios

**Funciones de Permisos**:
- `esPropietario()`: Verifica si el usuario tiene nivel de propietario (nivel 2)
- `esAmigo()`: Verifica si el usuario es amigo (nivel 1)

### 2.2 Funciones de Utilidad

#### Archivo: `includes/functions.php`

**Función `subirArchivo($archivo, $directorio)`**:
- Valida tipo de archivo (solo imágenes: JPG, PNG, GIF)
- Valida tamaño máximo (5MB)
- Valida extensión del archivo
- Valida tipo MIME real del archivo
- Genera nombre único para evitar sobrescritura
- Crea directorio si no existe
- Mueve archivo al directorio de destino
- Retorna nombre del archivo o false en caso de error

**Función `limpiarDatos($datos)`**:
- Sanitiza datos de entrada
- Previene inyección de código
- Elimina espacios en blanco

**Función `mostrarMensaje($mensaje, $tipo)`**:
- Genera mensajes de éxito o error
- Utiliza clases CSS para estilizado

**Función `validarSesion()`**:
- Verifica que el usuario tenga sesión activa
- Redirige a login si no hay sesión
- Utiliza rutas dinámicas con `path()`

## 3. Desarrollo de la Capa de Datos

### 3.1 Sistema de Almacenamiento JSON

#### Archivo: `includes/json_storage.php`

**Función `leerDatosJSON()`**:
- Lee el archivo `database/data.json`
- Decodifica el JSON a array PHP
- Inicializa estructura vacía si el archivo no existe
- Maneja errores de lectura

**Función `guardarDatosJSON($datos)`**:
- Codifica array PHP a formato JSON
- Escribe en `database/data.json`
- Formatea JSON con indentación para legibilidad
- Maneja errores de escritura

**Función `obtenerAmigoJSON($per_cod)`**:
- Busca un amigo específico en el array de personas
- Compara por código de persona (`per_cod`)
- Retorna datos del amigo o false si no existe

**Función `listarAmigosJSON()`**:
- Filtra personas con estado activo (`per_est == true`)
- Retorna array con todos los amigos disponibles

**Función `actualizarAmigoJSON($per_cod, $datos)`**:
- Busca el amigo en el array
- Actualiza los campos proporcionados
- Mantiene campos que no se modifican
- Guarda cambios en JSON
- Retorna true si éxito, false si error

### 3.2 Gestión de Archivos Físicos

**Directorio**: `uploads/fotos/`
- Almacena físicamente las fotografías subidas
- Se crea automáticamente si no existe
- Permisos: 755 (lectura y escritura)

**Proceso de Actualización de Foto**:
1. Si se sube nueva foto, se elimina la anterior
2. Se valida nueva foto
3. Se genera nombre único
4. Se guarda nueva foto
5. Se actualiza referencia en JSON

## 4. Desarrollo del Listado de Amigos

### 4.1 Vista de Listado

En `pages/personas.php`, opción 1 (listado):

- Muestra tabla HTML con todos los amigos
- Columnas: Foto, Código, Nombre, Teléfono, Celular, Email, Acciones
- Botón "Modificar" para cada amigo
- Muestra foto actual o placeholder si no tiene

### 4.2 Generación de URLs de Fotos

**Función `urlFoto($nombre_foto)`** en `config/paths.php`:
- Utiliza `obtenerUrlBaseProyecto()` para detectar ruta base
- Construye URL completa para la foto
- Funciona en localhost y servidor remoto
- Maneja correctamente subdirectorios

## 5. Corrección de Rutas Dinámicas

### 5.1 Problema Identificado

Las rutas estaban hardcodeadas (`/agenda3c/`), causando problemas cuando el proyecto se despliega en subdirectorios del servidor del docente.

### 5.2 Solución Implementada

**Función `path($ruta)`** mejorada en `config/paths.php`:
- Detecta automáticamente el directorio del proyecto desde `$_SERVER['SCRIPT_NAME']`
- Extrae la ruta base dinámicamente
- Genera rutas correctas tanto en localhost como en servidor remoto
- Funciona independientemente de dónde esté el proyecto

**Ejemplo**:
- Localhost: `http://localhost/agenda3c/` → `/agenda3c/pages/login.php`
- Servidor: `http://tecnoweb.org.bo/inf513/grupo17sc/practica4/AxelMamani/agenda3c/` → `/inf513/grupo17sc/practica4/AxelMamani/agenda3c/pages/login.php`

### 5.3 Archivos Corregidos

- `config/paths.php`: Función `path()` mejorada
- `includes/functions.php`: `validarSesion()` usa `path()`
- `index.php`: Redirección usa `path()`
- `pages/personas.php`: Todas las redirecciones usan `path()`
- `admin/usuarios.php`: Enlaces y redirecciones usan `path()`

## 6. Migración de MySQL a JSON

### 6.1 Decisión de Arquitectura

Se decidió migrar de MySQL a JSON para:
- Simplificar despliegue (no requiere configuración de BD)
- Facilitar prácticas académicas
- Mantener funcionalidad completa
- Fácil portabilidad de datos

### 6.2 Implementación

- Se creó `includes/json_storage.php` con todas las funciones de acceso a datos
- Se actualizó `includes/auth.php` para usar funciones JSON
- Se mantuvo misma interfaz de funciones (transparente para capa de negocio)
- Se creó `database/data.json` con estructura de datos inicial

## 7. Generación Dinámica de Credenciales

### 7.1 Problema

Las credenciales estaban hardcodeadas en `pages/login.php` y `pages/index.php`.

### 7.2 Solución

**Función `generarTarjetasCredenciales($tipo)`** en `includes/functions.php`:
- Lee datos desde JSON
- Genera HTML dinámicamente
- Muestra credenciales según tipo de usuario
- Adapta formato para login o index

## 8. Optimización de Documentación

### 8.1 Consolidación

Se consolidaron múltiples archivos `.md` en dos principales:
- `README.md`: Documentación general del proyecto
- `README_SERVIDOR.md`: Guía de despliegue

Se eliminaron archivos redundantes:
- `DOCUMENTACION_BD.md`
- `GUIA_COMPLETAR_PRACTICA.md`
- `README_JSON.md`
- `ACLARACION_SISTEMA.md`
- `VERIFICACION_FINAL.md`
- `RESUMEN_PRACTICA.md`

## Estructura Final del Código

```
agenda3c/
├── admin/
│   └── usuarios.php          # Gestión de usuarios (solo propietario)
├── config/
│   ├── paths.php             # Rutas dinámicas y URLs
│   └── database.php          # (No usado - JSON en su lugar)
├── database/
│   └── data.json             # Almacenamiento JSON
├── includes/
│   ├── auth.php              # Autenticación y permisos
│   ├── functions.php         # Funciones de utilidad
│   └── json_storage.php      # Acceso a datos JSON
├── pages/
│   ├── index.php             # Página principal
│   ├── login.php             # Autenticación
│   ├── menu.php              # Menú principal
│   └── personas.php          # ⭐ GESTIÓN DE AMIGOS (modificación)
├── templates/
│   └── layout.html           # Template base
└── uploads/fotos/             # Fotografías almacenadas
```

---

**Máximo diez (10) páginas**

