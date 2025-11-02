# ✅ Sistema Simplificado con JSON - Agenda 3C

## 🎉 ¡PRACTICA COMPLETADA!

Esta versión usa **JSON en lugar de MySQL** para simplificar el despliegue. **No necesitas configurar base de datos**.

---

## 🚀 Instalación Súper Simple

### 1. Subir archivos con FileZilla

1. Conectar a `mail.tecnoweb.org.bo`
2. Subir TODA la carpeta `agenda3c/` a `/inf513/tu_grupo/`
3. **¡Listo!** No necesitas configurar nada más

### 2. Acceder a la aplicación

```
http://mail.tecnoweb.org.bo/inf513/tu_grupo/agenda3c/
```

### 3. Iniciar sesión

**Credenciales de prueba:**
- **Propietario**: CI `3924689`, Password `654321`
- **Amigo 1**: CI `3885821`, Password `123456`
- **Amigo 2**: CI `4012065`, Password `123456`

---

## 📊 ¿Cómo funciona?

### Almacenamiento de Datos

Los datos se guardan en: `database/data.json`

Este archivo contiene:
- ✅ Personas/Amigos
- ✅ Grupos
- ✅ Permisos y contraseñas
- ✅ Fotografías (referencias)

### Subida de Fotos

Las fotos se guardan físicamente en: `uploads/fotos/`

El JSON solo guarda el **nombre del archivo**, igual que con MySQL.

---

## ✨ Funcionalidades Implementadas

### ✅ 1. Plantilla de Modificación
- Nombre
- Teléfono
- Celular
- Correo electrónico
- **Fotografía**

### ✅ 2. Código de Negocio
- `obtenerAmigo()` - Obtiene datos
- `listarAmigos()` - Lista amigos
- `actualizarAmigo()` - Actualiza datos

### ✅ 3. Actualización de Datos
- Validación de archivos (tipo, tamaño)
- Subida de fotos
- Actualización en JSON

### ✅ 4. Listado con Fotos
- Muestra todos los amigos
- Muestra fotografías
- Botón de modificación

---

## 📁 Archivos Importantes

### `database/data.json`
Contiene todos los datos de la aplicación. Se actualiza automáticamente cuando:
- Modificas un amigo
- Subes una foto
- Cambias datos

### `includes/json_storage.php`
Sistema de almacenamiento JSON que reemplaza MySQL.

### `uploads/fotos/`
Directorio donde se guardan las fotografías físicamente.

---

## 🔧 Ventajas de usar JSON

✅ **No necesitas MySQL**  
✅ **No necesitas configurar BD**  
✅ **Funciona inmediatamente al subir**  
✅ **Fácil de respaldar**  
✅ **Mismo resultado funcional**  

---

## 📝 Para la Práctica

### Checklist de Entrega:

- [x] ✅ Plantilla de modificación completa
- [x] ✅ Código de negocio implementado
- [x] ✅ Actualización de datos funcionando
- [x] ✅ Listado con fotos funcionando
- [x] ✅ Validación de archivos
- [x] ✅ Subida de fotos
- [x] ✅ Sistema funcional sin BD

### Para el Reporte:

1. **Capturas de pantalla:**
   - Plantilla de modificación
   - Listado de amigos con fotos
   - Subida de foto exitosa

2. **Conclusión:**
   - Sistema implementado con arquitectura de 3 capas
   - Almacenamiento en JSON para simplificar despliegue
   - Funcionalidades completas implementadas

---

## 🎯 Todo Listo para Subir

Solo necesitas:
1. Subir archivos con FileZilla
2. Probar que funciona
3. ¡Entregar!

**No necesitas configurar base de datos, ni scripts, ni permisos especiales.** Solo subir y funciona.

---

## ⚠️ Nota Técnica

El sistema sigue la misma arquitectura de 3 capas:
- **Presentación**: Templates y páginas PHP
- **Negocio**: Funciones en `includes/`
- **Datos**: JSON + Sistema de archivos

Solo cambia el método de almacenamiento (JSON vs MySQL), pero la funcionalidad es idéntica.

