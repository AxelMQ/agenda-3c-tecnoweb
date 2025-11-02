# 🚀 Instrucciones para Subir al Servidor del Docente

## 📋 Pasos para Subir la Aplicación:

### 1. **Configurar FileZilla:**
- **Servidor:** mail.tecnoweb.org.bo
- **Usuario:** tu_usuario_grupo (ej: grupo01sc)
- **Contraseña:** tu_password_grupo (ej: grup001grup001)
- **Puerto:** 21 (FTP)

### 2. **Subir Archivos:**
- Subir toda la carpeta `agenda3c/` al directorio `/inf513/tu_grupo/`
- Asegurarse de que todos los archivos se suban correctamente
- **IMPORTANTE:** Mantener la estructura de carpetas

### 3. **Configurar Base de Datos en el Servidor:**
- Acceder al panel de control del servidor (cPanel/Plesk)
- Crear la base de datos `db_agenda3c`
- Crear un usuario para la base de datos
- Ejecutar el script `database/crear_base_datos.php` en el servidor

### 4. **Configurar Credenciales del Servidor:**
- Editar `config/servidor_docente.php`
- Cambiar `tu_usuario_grupo` por tu usuario real
- Cambiar `tu_password_grupo` por tu contraseña real

### 5. **URLs de Acceso:**
- **Local:** http://localhost/agenda3c
- **Servidor:** http://mail.tecnoweb.org.bo/inf513/tu_grupo/agenda3c

### 6. **Verificación:**
- Acceder a `verificar_servidor.php` para verificar la configuración
- Probar que la aplicación funcione en el servidor
- Verificar que la base de datos esté creada
- Probar el login con las credenciales

## 🔧 Solución de Problemas:

### Si no funciona en el servidor:
1. **Verificar permisos de archivos** (755 para carpetas, 644 para archivos)
2. **Verificar configuración de base de datos** en `config/servidor_docente.php`
3. **Verificar rutas** en `config/paths.php`
4. **Revisar logs de error** del servidor
5. **Ejecutar `verificar_servidor.php`** para diagnóstico

### Credenciales de Prueba:
- **Propietario:** CI: 3924689, Password: 654321
- **Amigo 1:** CI: 3885821, Password: 123456
- **Amigo 2:** CI: 4012065, Password: 123456
- **Axel Mamani:** CI: 14085848, Password: 12

## 📁 Estructura del Proyecto:
```
agenda3c/
├── admin/usuarios.php
├── assets/css/style.css
├── config/
│   ├── database.php
│   ├── paths.php
│   └── servidor_docente.php
├── database/crear_base_datos.php
├── includes/
│   ├── auth.php
│   ├── functions.php
│   └── logout.php
├── pages/
│   ├── index.php
│   ├── login.php
│   └── menu.php
├── templates/layout.html
├── index.php
└── verificar_servidor.php
```

## ✅ Checklist para el Servidor:
- [ ] Archivos subidos correctamente
- [ ] Base de datos creada
- [ ] Script de BD ejecutado
- [ ] Credenciales configuradas
- [ ] Permisos de archivos correctos
- [ ] Aplicación funcionando
- [ ] Login probado
