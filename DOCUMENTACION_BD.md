# 📊 Documentación: Almacenamiento de Fotos en Base de Datos

## 🗄️ Estructura de Almacenamiento

### Tabla `persona`

La tabla `persona` tiene un campo especial para almacenar información de la foto:

```sql
per_foto char(255) DEFAULT NULL
```

## 🔑 Concepto Clave: Solo el Nombre del Archivo

**⚠️ IMPORTANTE**: La base de datos NO almacena la imagen completa, solo el **nombre del archivo**.

### Flujo Completo de Subida de Foto:

1. **Usuario sube archivo** → El formulario envía el archivo al servidor
2. **Validación** → Se valida tipo, tamaño y formato
3. **Almacenamiento físico** → El archivo se guarda en: `uploads/fotos/nombre_unico.jpg`
4. **Almacenamiento en BD** → Solo se guarda el nombre del archivo en `per_foto`

### Ejemplo Real:

```
Usuario sube: "mi-foto.jpg"
├── Archivo físico: uploads/fotos/foto_69075de20ac44_1762090466.jpg
└── BD campo per_foto: "foto_69075de20ac44_1762090466.jpg"
```

## 📝 Proceso Detallado

### 1. Subida de Archivo (`pages/personas.php` líneas 70-96)

```php
// Usuario sube archivo
$nombre_foto = subirArchivo($_FILES['foto'], __DIR__ . '/../uploads/fotos/');

// El archivo se guarda físicamente en: uploads/fotos/foto_69075de20ac44_1762090466.jpg
// Se genera un nombre único para evitar conflictos
```

### 2. Actualización en BD (`includes/auth.php` líneas 190-192)

```php
if (isset($datos['foto'])) {
    $campos[] = "per_foto = ?";
    $valores[] = $datos['foto']; // Solo el nombre: "foto_69075de20ac44_1762090466.jpg"
}
```

**Query SQL resultante:**
```sql
UPDATE persona SET per_foto = 'foto_69075de20ac44_1762090466.jpg' WHERE per_cod = '3885821'
```

### 3. Recuperación y Visualización (`pages/personas.php` líneas 228-229)

```php
// Leer nombre desde BD
$amigo['per_foto'] // = "foto_69075de20ac44_1762090466.jpg"

// Construir ruta completa para mostrar
$ruta_foto = urlFoto($amigo['per_foto']); 
// = "http://localhost/agenda3c/uploads/fotos/foto_69075de20ac44_1762090466.jpg"
```

## 📂 Estructura de Directorios

```
agenda3c/
├── uploads/
│   └── fotos/
│       ├── foto_69075de20ac44_1762090466.jpg  ← Archivo físico
│       ├── foto_abc123_1762090500.png        ← Otro archivo
│       └── ...
├── database/
│   └── crear_base_datos.php                  ← Script de BD
└── pages/
    └── personas.php                          ← Gestión de fotos
```

## ✅ Ventajas de Este Método

1. **Eficiencia**: Las BD no se llenan con datos binarios grandes
2. **Rendimiento**: Consultas más rápidas (solo texto)
3. **Flexibilidad**: Fácil cambiar/copiar archivos sin tocar la BD
4. **Escalabilidad**: Múltiples servidores pueden compartir el mismo sistema de archivos

## 🔄 Gestión de Fotos Anteriores

Cuando se actualiza una foto:

```php
// 1. Obtener foto anterior desde BD
$foto_anterior = $amigo_actual['per_foto']; // "foto_antigua_123.jpg"

// 2. Subir nueva foto (físicamente)
$nombre_foto = subirArchivo($_FILES['foto']); // "foto_nueva_456.jpg"

// 3. Actualizar BD con nuevo nombre
actualizarAmigo($per_cod, ['foto' => $nombre_foto]);

// 4. Eliminar archivo físico anterior
unlink(__DIR__ . '/../uploads/fotos/' . $foto_anterior);
```

## 📊 Resumen del Flujo

```
┌─────────────┐
│ Usuario     │
│ Sube foto   │
└──────┬──────┘
       │
       ▼
┌─────────────────┐     ┌──────────────────┐
│ Validación      │────▶│ Almacenamiento   │
│ - Tipo          │     │ Físico           │
│ - Tamaño        │     │ uploads/fotos/  │
│ - Formato       │     └────────┬─────────┘
└─────────────────┘              │
       │                          │ nombre_archivo.jpg
       ▼                          │
┌─────────────────┐              │
│ Generar nombre  │              │
│ único           │              │
└──────┬──────────┘              │
       │                         │
       │                         ▼
       │                 ┌──────────────────┐
       │                 │ Almacenamiento   │
       └────────────────▶│ en Base de Datos│
                          │ per_foto =      │
                          │ "nombre.jpg"    │
                          └─────────────────┘
```

## 🎯 Datos Almacenados

**En la Base de Datos:**
- Campo: `per_foto`
- Tipo: `char(255)`
- Valor: Solo el nombre del archivo (ej: `"foto_69075de20ac44_1762090466.jpg"`)
- NULL: Si no hay foto

**En el Sistema de Archivos:**
- Ruta: `uploads/fotos/`
- Nombre: Generado automáticamente con `uniqid()` + `time()` + extensión
- Formato: `foto_{uniqid}_{timestamp}.{extension}`

