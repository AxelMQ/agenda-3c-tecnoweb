# XII. ANEXOS

## Anexo A: Estructura del Proyecto

### Árbol de Directorios Completo

```
agenda3c/
├── admin/
│   └── usuarios.php              # Gestión de usuarios (solo propietario)
├── assets/
│   └── css/
│       └── styles.css            # Estilos de la aplicación
├── config/
│   ├── database.php              # Configuración de BD (no usado - JSON)
│   └── paths.php                 # Funciones de rutas y URLs dinámicas
├── database/
│   └── data.json                 # ⭐ Almacenamiento JSON principal
├── documentacion/                # ⭐ Documentación del proyecto
│   ├── 01_INTRODUCCION.md
│   ├── 02_ANTECEDENTES_JUSTIFICACION.md
│   ├── 03_PROBLEMA.md
│   ├── 04_OBJETIVOS.md
│   ├── 05_METODOLOGIA.md
│   ├── 06_MARCO_TEORICO.md
│   ├── 07_DESARROLLO.md
│   ├── 08_RESULTADOS.md
│   ├── 09_CONCLUSIONES.md
│   ├── 10_RECOMENDACIONES.md
│   ├── 11_BIBLIOGRAFIA.md
│   └── 12_ANEXOS.md
├── includes/
│   ├── auth.php                  # Autenticación y gestión de usuarios
│   ├── functions.php             # Funciones de utilidad
│   ├── json_storage.php          # ⭐ Sistema de almacenamiento JSON
│   └── logout.php                # Cierre de sesión
├── pages/
│   ├── index.php                 # Página principal
│   ├── login.php                 # Autenticación
│   ├── menu.php                  # Menú principal
│   └── personas.php              # ⭐ Gestión de amigos (CRUD)
├── templates/
│   └── layout.html               # Template base HTML
├── uploads/
│   └── fotos/                    # Directorio de fotografías
│       └── .gitkeep              # Mantener directorio en Git
├── .gitignore                    # Archivos ignorados por Git
├── index.php                     # Punto de entrada (redirección)
├── README.md                      # Documentación principal
└── README_SERVIDOR.md            # Guía de despliegue
```

## Anexo B: Estructura del Archivo JSON

### Ejemplo de `database/data.json`

```json
{
    "personas": [
        {
            "per_cod": "3924689",
            "per_nom": "Juan",
            "per_appm": "Pérez García",
            "per_prof": "Desarrollador",
            "per_telf": "3334444",
            "per_cel": "70012345",
            "per_email": "juan.perez@email.com",
            "per_dir": "Calle Principal #123",
            "per_fnac": "1990-05-15",
            "per_lnac": "Santa Cruz",
            "per_foto": "foto_3924689_1234567890.jpg",
            "per_est": true
        }
    ],
    "grupos": [
        {
            "grup_cod": 1,
            "grup_name": "Amigos"
        },
        {
            "grup_cod": 2,
            "grup_name": "Propietario"
        }
    ],
    "permisos": [
        {
            "per_cod": "3924689",
            "grup_cod": 2,
            "perm_pass": "654321",
            "perm_fini": "2024-01-01",
            "perm_ffin": "2025-12-31",
            "perm_est": true
        }
    ]
}
```

## Anexo C: Credenciales del Sistema

### Usuarios por Defecto

| Rol | CI | Contraseña | Grupo |
|-----|-----|-----------|-------|
| Propietario | 3924689 | 654321 | Propietario (Nivel 2) |
| Amigo 1 | 3885821 | 123456 | Amigos (Nivel 1) |
| Amigo 2 | 4012065 | 123456 | Amigos (Nivel 1) |

### Niveles de Acceso

- **Nivel 2 (Propietario)**: Acceso completo, puede modificar todos los contactos y gestionar usuarios
- **Nivel 1 (Amigo)**: Solo puede ver y modificar su propio perfil

## Anexo D: Funciones Principales del Sistema

### Funciones de Autenticación (`includes/auth.php`)

```php
autenticarUsuario($ci, $password)      // Autentica usuario
obtenerUsuarioActual()                  // Obtiene datos del usuario en sesión
obtenerAmigo($per_cod)                  // Obtiene un amigo específico
listarAmigos()                          // Lista todos los amigos
actualizarAmigo($per_cod, $datos)       // Actualiza datos de amigo
esPropietario()                         // Verifica si es propietario
esAmigo()                               // Verifica si es amigo
```

### Funciones de Utilidad (`includes/functions.php`)

```php
subirArchivo($archivo, $directorio)     // Sube archivo con validación
limpiarDatos($datos)                    // Sanitiza datos de entrada
mostrarMensaje($mensaje, $tipo)         // Muestra mensaje al usuario
generarMenu($items, $path)              // Genera menú de navegación
generarTarjetasCredenciales($tipo)      // Genera tarjetas de credenciales
validarSesion()                         // Valida sesión activa
renderTemplate($template, $data)        // Renderiza template HTML
```

### Funciones de Almacenamiento (`includes/json_storage.php`)

```php
leerDatosJSON()                         // Lee datos del JSON
guardarDatosJSON($datos)                // Guarda datos en JSON
autenticarUsuarioJSON($ci, $password)   // Autentica desde JSON
obtenerAmigoJSON($per_cod)              // Obtiene amigo desde JSON
listarAmigosJSON()                      // Lista amigos desde JSON
actualizarAmigoJSON($per_cod, $datos)   // Actualiza amigo en JSON
```

### Funciones de Rutas (`config/paths.php`)

```php
obtenerRutaBase()                        // Obtiene ruta base del proyecto
obtenerUrlBaseProyecto()                 // Obtiene URL base completa
path($ruta)                             // Genera ruta dinámica
urlFoto($nombre_foto)                   // Genera URL de foto
```

## Anexo E: Validaciones Implementadas

### Validaciones de Formulario

1. **Campos Requeridos**: Nombre, teléfono, celular, email
2. **Formato de Email**: Validación HTML5 y PHP
3. **Teléfonos**: Formato válido de números

### Validaciones de Archivos

1. **Tipo MIME**: Solo `image/jpeg`, `image/jpg`, `image/png`, `image/gif`
2. **Extensión**: `.jpg`, `.jpeg`, `.png`, `.gif`
3. **Tamaño Máximo**: 5MB (5 * 1024 * 1024 bytes)
4. **Verificación Real**: Comprobación de tipo MIME real del archivo

## Anexo F: Configuración del Servidor

### Requisitos del Servidor

- **PHP**: Versión 7.4 o superior
- **Extensiones PHP**: 
  - `json` (para manejo de JSON)
  - `session` (para gestión de sesiones)
  - `fileinfo` (para validación de archivos)
- **Permisos**: Directorio `uploads/fotos/` debe tener permisos 755 o 777

### Configuración PHP Recomendada

```ini
upload_max_filesize = 10M
post_max_size = 10M
memory_limit = 128M
session.save_path = "/tmp"
```

## Anexo G: Diagrama de Flujo de Modificación

### Proceso de Modificación de Amigo

```
1. Usuario accede a listado de amigos
   ↓
2. Hace clic en "Modificar" de un amigo
   ↓
3. Sistema verifica permisos (esPropietario o esAmigo propio)
   ↓
4. Si tiene permisos:
   - Carga datos actuales del amigo
   - Muestra formulario precargado
   ↓
5. Usuario modifica datos y/o sube foto
   ↓
6. Usuario hace clic en "Guardar Cambios"
   ↓
7. Sistema valida datos:
   - Campos requeridos
   - Formato de email
   - Archivo (si se subió): tipo, tamaño
   ↓
8. Si validación exitosa:
   - Actualiza datos en JSON
   - Si hay nueva foto: elimina anterior y guarda nueva
   - Muestra mensaje de éxito
   ↓
9. Redirige a listado de amigos
```

## Anexo H: URLs del Sistema

### Rutas Principales

- **Inicio**: `/pages/index.php`
- **Login**: `/pages/login.php`
- **Menú**: `/pages/menu.php`
- **Gestión de Amigos**: `/pages/personas.php`
- **Listado**: `/pages/personas.php?opcion=1`
- **Modificar**: `/pages/personas.php?opcion=3&per_cod={CI}`
- **Gestión de Usuarios**: `/admin/usuarios.php` (solo propietario)

### Ejemplos de URLs Completas

**En localhost**:
- `http://localhost/agenda3c/pages/personas.php`
- `http://localhost/agenda3c/pages/personas.php?opcion=3&per_cod=3924689`

**En servidor del docente**:
- `http://tecnoweb.org.bo/inf513/grupo17sc/practica4/AxelMamani/agenda3c/pages/personas.php`
- `http://tecnoweb.org.bo/inf513/grupo17sc/practica4/AxelMamani/agenda3c/pages/personas.php?opcion=3&per_cod=3924689`

## Anexo I: Código de Ejemplo

### Ejemplo de Actualización de Amigo

```php
// En pages/personas.php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'actualizar') {
    $per_cod = limpiarDatos($_POST['per_cod']);
    $datos = [
        'nombre' => limpiarDatos($_POST['nombre']),
        'telefono' => limpiarDatos($_POST['telefono']),
        'celular' => limpiarDatos($_POST['celular']),
        'email' => limpiarDatos($_POST['email'])
    ];
    
    // Procesar foto si se subió
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
        $nombre_foto = subirArchivo($_FILES['foto'], __DIR__ . '/../uploads/fotos/');
        if ($nombre_foto) {
            $datos['foto'] = $nombre_foto;
        }
    }
    
    if (actualizarAmigo($per_cod, $datos)) {
        $mensaje = mostrarMensaje("Amigo actualizado correctamente", "success");
    }
}
```

## Anexo J: Checklist de Entrega

### Requisitos de la Práctica

- [x] Plantilla de modificación con todos los campos
- [x] Código de negocio para visualizar plantilla
- [x] Código para actualizar datos
- [x] Sistema de subida de fotografías con validación
- [x] Listado de amigos con fotografías
- [x] Conclusión incluida en el reporte

### Funcionalidades Adicionales Implementadas

- [x] Sistema de mensajes al usuario
- [x] Validación de permisos
- [x] Rutas dinámicas (funciona en cualquier entorno)
- [x] Eliminación automática de fotos antiguas
- [x] Generación dinámica de credenciales
- [x] Documentación completa

---

**Los anexos proporcionan información de referencia técnica y estructural del proyecto.**

---

