# 📱 Agenda Personal 3C

Sistema de gestión de contactos y agenda personal desarrollado en PHP con arquitectura de tres capas.

**Práctica U4-3 SC: Caso de Uso Modificar Amigos**

---

## 🎯 Descripción

Sistema web que permite gestionar contactos (amigos) con funcionalidades de autenticación, gestión de usuarios y almacenamiento de fotografías. Desarrollado con **arquitectura de tres capas** usando **JSON** como sistema de almacenamiento.

---

## ✨ Funcionalidades Implementadas

### ✅ Requisitos de la Práctica

1. **✅ Plantilla de Modificación de Amigos**
   - Nombre
   - Teléfono
   - Celular
   - Correo electrónico
   - **Fotografía** (con validación)

2. **✅ Código de Negocio**
   - Visualización de plantilla
   - Actualización de datos
   - Gestión de amigos

3. **✅ Actualización de Datos**
   - Validación de archivos (tipo, tamaño, formato)
   - Subida de fotografías
   - Eliminación de foto anterior

4. **✅ Listado de Amigos con Fotografías**
   - Muestra todos los amigos
   - Muestra fotografías
   - Botón de modificación

---

## 🏗️ Arquitectura de Tres Capas

### 1. Capa de Presentación
- Templates HTML (`templates/`)
- Páginas PHP (`pages/`, `admin/`)

### 2. Capa de Negocio
- Funciones en `includes/auth.php`
- Funciones en `includes/functions.php`
- Sistema JSON en `includes/json_storage.php`

### 3. Capa de Datos
- **JSON**: `database/data.json` (personas, grupos, permisos)
- **Sistema de archivos**: `uploads/fotos/` (fotografías)

---

## 📁 Estructura del Proyecto

```
agenda3c/
├── admin/              # Administración (solo propietario)
│   └── usuarios.php
├── assets/css/        # Estilos
├── config/            # Configuración
│   ├── database.php   # (No usado - tenemos JSON)
│   └── paths.php      # Rutas y URLs
├── database/
│   └── data.json      # ⭐ DATOS EN JSON
├── includes/          # Capa de Negocio
│   ├── auth.php       # Autenticación y gestión
│   ├── functions.php   # Funciones comunes
│   └── json_storage.php # Sistema JSON
├── pages/             # Páginas principales
│   ├── index.php
│   ├── login.php
│   ├── menu.php
│   └── personas.php   # ⭐ GESTIÓN DE AMIGOS
├── templates/
│   └── layout.html
├── uploads/fotos/     # Fotografías
└── index.php
```

---

## 🚀 Instalación Local

### Requisitos
- PHP 7.4+
- Servidor web (XAMPP, WAMP, etc.)

### Pasos

1. **Clonar o descargar el proyecto**
2. **Colocar en el directorio del servidor** (ej: `htdocs/agenda3c`)
3. **Acceder**: `http://localhost/agenda3c`
4. **¡Listo!** No necesitas configurar base de datos

---

## 🔐 Credenciales de Prueba

| Rol | CI | Contraseña |
|-----|----|----------- | 
| Propietario | 3924689 | 654321 |
| Amigo 1 | 3885821 | 123456 |
| Amigo 2 | 4012065 | 123456 |

---

## 📊 Sistema de Almacenamiento (JSON)

### ¿Por qué JSON?
✅ No necesitas MySQL  
✅ Funciona inmediatamente al subir  
✅ Fácil de respaldar  
✅ Mismo resultado funcional  

### Datos Guardados

**`database/data.json`** contiene:
- Personas/Amigos
- Grupos (Amigos, Propietario)
- Permisos y contraseñas

**`uploads/fotos/`** contiene:
- Archivos físicos de fotografías

**El JSON solo guarda el nombre del archivo** (ej: `"per_foto": "foto_123.jpg"`)

---

## 🔧 Tecnologías

- **Backend**: PHP 7.4+
- **Almacenamiento**: JSON (sin MySQL)
- **Frontend**: HTML5, CSS3, JavaScript
- **Arquitectura**: Tres capas

---

## 📝 Para Desplegar en el Servidor

Ver **[README_SERVIDOR.md](README_SERVIDOR.md)** para instrucciones completas de despliegue.

**Resumen rápido:**
1. Subir toda la carpeta `agenda3c/` con FileZilla
2. Verificar permisos de `uploads/fotos/` (755)
3. ¡Listo! No necesitas configurar BD

---

## ✅ Checklist de Entrega

- [x] Plantilla de modificación completa
- [x] Código de negocio implementado
- [x] Actualización de datos funcionando
- [x] Listado con fotos funcionando
- [x] Validación de archivos
- [x] Sistema funcional sin BD

---

## 👤 Autor

**Axel Mamani**  
Proyecto: Agenda Personal 3C  
Materia: INF513-SC - Desarrollo de Aplicaciones Web  
Práctica: U4-3 SC - Modificar Amigos

---

## 📄 Licencia

Proyecto educativo desarrollado para prácticas académicas.

---

**🎉 Práctica 100% completa y lista para entregar**
