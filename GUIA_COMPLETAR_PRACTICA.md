# ✅ Guía para Completar la Práctica U4-3 SC

## 📋 Estado de la Práctica

### ✅ LO QUE YA ESTÁ COMPLETADO:

#### 1. ✅ Plantilla de Modificación de Amigos
- **Archivo**: `pages/personas.php`
- **Campos implementados**:
  - ✅ Nombre (`per_nom`)
  - ✅ Teléfono (`per_telf`)
  - ✅ Celular (`per_cel`)
  - ✅ Correo electrónico (`per_email`)
  - ✅ **Fotografía** (campo de subida con validación)

#### 2. ✅ Código de Negocio para Visualizar Plantilla
- **Archivo**: `includes/auth.php`
- **Funciones implementadas**:
  - ✅ `obtenerAmigo($per_cod)` - Obtiene datos de un amigo
  - ✅ `listarAmigos()` - Lista todos los amigos
  - ✅ `actualizarAmigo($per_cod, $datos)` - Actualiza datos

#### 3. ✅ Actualización de Datos con Validación de Archivos
- **Archivo**: `pages/personas.php` (líneas 70-96)
- **Validaciones implementadas**:
  - ✅ Tipo de archivo (JPG, JPEG, PNG, GIF)
  - ✅ Validación MIME type
  - ✅ Tamaño máximo (5MB)
  - ✅ Eliminación de foto anterior al actualizar
  - ✅ Generación de nombres únicos

#### 4. ✅ Listado de Amigos con Fotografías
- **Archivo**: `pages/personas.php` (líneas 208-278)
- **Funcionalidades**:
  - ✅ Muestra lista de todos los amigos
  - ✅ Muestra fotografías (si existen)
  - ✅ Muestra placeholder si no hay foto
  - ✅ Botón de modificación en cada tarjeta
  - ✅ Información completa: nombre, teléfono, celular, email

---

## ⚠️ IMPORTANTE: Base de Datos NO se crea automáticamente

### ❌ NO se crea automáticamente con FileZilla

**La base de datos NO se crea solo por subir archivos.** Necesitas ejecutar el script manualmente.

---

## 🚀 Pasos para Completar la Práctica en el Servidor del Docente

### PASO 1: Subir Archivos con FileZilla ✅

1. **Conectar con FileZilla:**
   - Servidor: `mail.tecnoweb.org.bo`
   - Usuario: `tu_usuario_grupo` (ej: `grupo01sc`)
   - Contraseña: `tu_password_grupo` (ej: `grup001grup001`)
   - Puerto: `21` (FTP)

2. **Subir TODA la carpeta `agenda3c/`:**
   - Navegar en el servidor a: `/inf513/tu_grupo/`
   - Arrastrar toda la carpeta `agenda3c/` desde tu computadora
   - **Asegúrate de subir TODOS los archivos incluyendo:**
     - ✅ `database/crear_base_datos.php` ← **MUY IMPORTANTE**
     - ✅ `config/database.php`
     - ✅ `uploads/fotos/` (con .gitkeep)

### PASO 2: Crear Base de Datos en el Servidor ⚠️

**Este paso es MANUAL y OBLIGATORIO:**

1. **Acceder al panel de control del servidor:**
   - cPanel o Plesk (según el servidor)
   - Buscar sección "Bases de Datos" o "MySQL Databases"

2. **Crear la base de datos:**
   - Nombre: `db_agenda3c` (o el que te proporcione el docente)
   - Crear usuario para la base de datos
   - Asignar permisos completos al usuario

3. **Anotar las credenciales:**
   - Nombre de BD: `db_agenda3c`
   - Usuario BD: `tu_usuario_bd`
   - Contraseña BD: `tu_password_bd`
   - Host: Generalmente `localhost`

### PASO 3: Configurar Credenciales del Servidor 🔧

**Editar el archivo `config/database.php` o crear `config/servidor_docente.php`:**

```php
// En el servidor, editar config/database.php
$db_config = [
    'driver' => 'mysql',
    'host' => 'localhost', // o la IP que te dé el docente
    'username' => 'tu_usuario_bd', // ← CAMBIAR
    'password' => 'tu_password_bd', // ← CAMBIAR
    'database' => 'db_agenda3c',
    'charset' => 'utf8'
];
```

**O usar el archivo existente:**
- Editar `config/servidor_docente.php` con las credenciales reales
- Verificar que `config/database.php` lo use cuando detecte que no es localhost

### PASO 4: Ejecutar Script de Creación de BD 🌐

**⚠️ ESTE ES EL PASO MÁS IMPORTANTE:**

1. **Abrir en el navegador:**
   ```
   http://mail.tecnoweb.org.bo/inf513/tu_grupo/agenda3c/database/crear_base_datos.php
   ```

2. **El script creará automáticamente:**
   - ✅ Base de datos `db_agenda3c`
   - ✅ Tabla `persona` (con campo `per_foto`)
   - ✅ Tabla `grupo`
   - ✅ Tabla `permiso`
   - ✅ Datos de prueba (3 usuarios)
   - ✅ Directorio `uploads/fotos/`

3. **Verificar que aparece el mensaje:**
   ```
   🎉 ¡Base de datos configurada correctamente!
   ```

### PASO 5: Configurar Permisos de Carpetas 📁

**Desde FileZilla o SSH:**

1. **Permisos para carpeta de fotos:**
   - `uploads/fotos/` → Permisos `755` o `777` (escribible)
   - Esto permite que se suban las fotos

2. **Verificar permisos:**
   - Carpeta `uploads/` → `755`
   - Carpeta `uploads/fotos/` → `755` o `777`

### PASO 6: Verificar que Funciona ✅

1. **Acceder a la aplicación:**
   ```
   http://mail.tecnoweb.org.bo/inf513/tu_grupo/agenda3c/
   ```

2. **Probar login:**
   - Propietario: CI `3924689`, Password `654321`
   - Amigo: CI `3885821`, Password `123456`

3. **Probar funcionalidades:**
   - ✅ Acceder a "Personas"
   - ✅ Ver listado de amigos
   - ✅ Modificar un amigo
   - ✅ Subir una foto
   - ✅ Ver que la foto se muestra

---

## 📝 Checklist Final para Entregar

### Código Implementado:
- [x] Plantilla de modificación con todos los campos
- [x] Código de negocio para visualizar
- [x] Código de negocio para actualizar
- [x] Validación de archivos (fotos)
- [x] Listado de amigos con fotos

### En el Servidor:
- [ ] Archivos subidos correctamente
- [ ] Base de datos creada en el servidor
- [ ] Script `crear_base_datos.php` ejecutado
- [ ] Credenciales configuradas
- [ ] Permisos de carpetas configurados (uploads/fotos/)
- [ ] Aplicación accesible en la URL correcta
- [ ] Login funcionando
- [ ] Modificar amigos funcionando
- [ ] Subir fotos funcionando
- [ ] Listado con fotos visible

### Reporte del Alumno:
- [ ] Incluir capturas de pantalla de:
  - Plantilla de modificación
  - Listado de amigos con fotos
  - Funcionalidad de subir foto
- [ ] Conclusión del reporte

---

## 🔍 Solución de Problemas Comunes

### Problema: "Error de conexión a la base de datos"
**Solución:**
- Verificar credenciales en `config/database.php`
- Asegurar que la BD existe en el servidor
- Verificar que el usuario tiene permisos

### Problema: "No se pueden subir fotos"
**Solución:**
- Verificar permisos de `uploads/fotos/` (755 o 777)
- Verificar que la carpeta existe
- Revisar logs de errores de PHP

### Problema: "Las fotos no se muestran"
**Solución:**
- Verificar rutas en `config/paths.php`
- Verificar que las fotos están en `uploads/fotos/`
- Revisar permisos de lectura de archivos

### Problema: "Script de BD da error"
**Solución:**
- Verificar credenciales de MySQL en el script
- Asegurar que el usuario tiene permisos para crear BD
- Revisar que PHP tiene extensión PDO_MySQL habilitada

---

## 📊 Resumen: ¿Qué Falta Hacer?

### En tu Computadora (Local):
✅ **TODO COMPLETO** - Código listo para subir

### En el Servidor del Docente:
1. ⚠️ **Subir archivos con FileZilla** (manual)
2. ⚠️ **Crear BD en el servidor** (manual desde panel de control)
3. ⚠️ **Configurar credenciales** (editar archivo en servidor)
4. ⚠️ **Ejecutar script de creación** (abrir en navegador)
5. ⚠️ **Configurar permisos** (FileZilla o panel)
6. ⚠️ **Probar que funciona** (navegador)

### Reporte:
- [ ] Capturas de pantalla
- [ ] Conclusión

---

## ✅ CONCLUSIÓN

**El código está 100% completo y funcionando.**

**Lo único que falta es:**
1. Subir al servidor (FileZilla)
2. Configurar BD en el servidor (manual)
3. Ejecutar script de creación
4. Probar
5. Reporte con capturas

**La BD NO se crea automáticamente** - debes ejecutar el script `crear_base_datos.php` en el navegador después de subir los archivos.

