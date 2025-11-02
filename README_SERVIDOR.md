# 🚀 Guía de Despliegue - Servidor del Docente

## 📋 Pasos para Subir la Aplicación

### 1. Conectar con FileZilla

- **Servidor**: `mail.tecnoweb.org.bo`
- **Usuario**: `tu_usuario_grupo` (ej: `grupo01sc`)
- **Contraseña**: `tu_password_grupo` (ej: `grup001grup001`)
- **Puerto**: `21` (FTP)

### 2. Subir Archivos

1. Conectar con FileZilla
2. Navegar al directorio `/inf513/tu_grupo/`
3. Subir **TODA** la carpeta `agenda3c/`
4. Asegurarse de mantener la estructura de carpetas

### 3. Configurar Permisos (Importante)

Después de subir, configurar permisos de la carpeta de fotos:

**Desde FileZilla:**
- Click derecho en `uploads/fotos/`
- "Permisos de archivo"
- Marcar: **755** o **777** (escribible)

O desde SSH:
```bash
chmod 755 uploads/fotos/
```

### 4. Acceder a la Aplicación

**URL**: `http://mail.tecnoweb.org.bo/inf513/tu_grupo/agenda3c/`

### 5. Probar Funcionalidades

1. **Login**: CI `3924689`, Password `654321`
2. **Ir a "Personas"**: Ver listado de amigos
3. **Modificar un amigo**: Cambiar datos y subir foto
4. **Verificar**: Que la foto se muestre correctamente

---

## ⚠️ Importante: Sistema JSON

**Este sistema NO requiere MySQL.**

- ✅ Los datos están en `database/data.json`
- ✅ Se crea automáticamente si no existe
- ✅ No necesitas configurar base de datos
- ✅ Solo asegúrate de que `uploads/fotos/` tenga permisos de escritura

---

## 🔧 Solución de Problemas

### Problema: "No se pueden subir fotos"
**Solución:**
- Verificar permisos de `uploads/fotos/` (debe ser 755 o 777)
- Verificar que la carpeta existe

### Problema: "Las fotos no se muestran"
**Solución:**
- Verificar que las fotos están en `uploads/fotos/`
- Verificar permisos de lectura (644 para archivos)

### Problema: "Error al leer JSON"
**Solución:**
- Verificar que `database/data.json` existe
- Verificar permisos de lectura del archivo

---

## ✅ Checklist Final

- [ ] Archivos subidos correctamente
- [ ] Permisos de `uploads/fotos/` configurados (755)
- [ ] Aplicación accesible en la URL
- [ ] Login funcionando
- [ ] Listado de amigos visible
- [ ] Modificar amigo funcionando
- [ ] Subir foto funcionando
- [ ] Fotos se muestran correctamente

---

## 📝 Nota Técnica

El sistema usa **JSON en lugar de MySQL** para simplificar el despliegue. Funciona exactamente igual pero sin necesidad de configurar base de datos.

**Ventajas:**
- ✅ Instalación inmediata
- ✅ Sin configuración de BD
- ✅ Fácil de respaldar (solo copiar `data.json`)
- ✅ Funciona en cualquier servidor con PHP

---

**🎯 Listo para entregar después de probar en el servidor**
