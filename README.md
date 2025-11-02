# 📱 Agenda Personal 3C

Sistema de gestión de contactos y agenda personal desarrollado en PHP con arquitectura de tres capas.

## 🎯 Descripción

Agenda Personal 3C es una aplicación web que permite gestionar contactos (amigos) con funcionalidades de autenticación, gestión de usuarios y almacenamiento de fotografías.

## ✨ Funcionalidades

- ✅ Autenticación de usuarios (Propietario y Amigos)
- ✅ Gestión de usuarios y permisos
- ✅ Gestión de contactos/amigos
- ✅ Modificación de datos de amigos:
  - Nombre
  - Teléfono
  - Celular
  - Correo electrónico
  - **Fotografía de perfil**
- ✅ Listado de amigos con fotografías
- ✅ Validación de archivos (tipo, tamaño)
- ✅ Sistema de permisos por roles

## 🏗️ Arquitectura

### Tres Capas

1. **Capa de Presentación**: Templates HTML y páginas PHP
2. **Capa de Negocio**: Funciones de lógica en `includes/`
3. **Capa de Datos**: Base de datos MySQL y sistema de archivos

### Estructura del Proyecto

```
agenda3c/
├── admin/              # Administración (solo propietario)
│   └── usuarios.php
├── assets/             # Recursos estáticos
│   └── css/
│       └── style.css
├── config/             # Configuración
│   ├── database.php    # Configuración de BD
│   └── paths.php       # Rutas y URLs
├── database/           # Scripts de BD
│   ├── crear_base_datos.php
│   └── verificar_sistema.php
├── includes/           # Capa de Negocio
│   ├── auth.php        # Autenticación y gestión de amigos
│   └── functions.php   # Funciones comunes
├── pages/              # Páginas principales
│   ├── index.php
│   ├── login.php
│   ├── menu.php
│   └── personas.php    # Gestión de amigos
├── templates/          # Plantillas HTML
│   └── layout.html
├── uploads/            # Archivos subidos
│   └── fotos/          # Fotografías de amigos
└── index.php           # Punto de entrada
```

## 🚀 Instalación

### Requisitos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web (Apache/Nginx) o XAMPP
- Extensiones PHP: PDO, PDO_MySQL

### Pasos de Instalación

1. **Clonar el repositorio:**
```bash
git clone https://github.com/AxelMQ/agenda-3c-tecnoweb.git
cd agenda-3c-tecnoweb
```

2. **Configurar la base de datos:**
   - Crear la base de datos `db_agenda3c` en MySQL
   - Ejecutar `database/crear_base_datos.php` en el navegador
   - O configurar manualmente desde `config/database.php`

3. **Configurar permisos:**
```bash
chmod 755 uploads/fotos/
```

4. **Acceder a la aplicación:**
   - Abrir en navegador: `http://localhost/agenda3c`

## 🔐 Credenciales de Prueba

| Rol | CI | Contraseña |
|-----|----|----------- | 
| Propietario | 3924689 | 654321 |
| Amigo 1 | 3885821 | 123456 |
| Amigo 2 | 4012065 | 123456 |

## 📊 Base de Datos

### Estructura

- **persona**: Información de personas (incluye campo `per_foto` para nombre de archivo)
- **grupo**: Grupos de usuarios (Amigos, Propietario)
- **permiso**: Relación usuarios-grupos con contraseñas

### Almacenamiento de Fotos

Las fotografías se almacenan de forma **híbrida**:
- **Archivo físico**: `uploads/fotos/nombre_unico.jpg`
- **Referencia en BD**: Campo `per_foto` almacena solo el nombre del archivo

Ver documentación completa en [DOCUMENTACION_BD.md](DOCUMENTACION_BD.md)

## 📝 Práctica U4-3 SC

Este proyecto implementa el **Caso de Uso Modificar Amigos** con:

1. ✅ Plantilla de modificación con campos: nombre, teléfono, celular, correo, foto
2. ✅ Código de negocio para visualizar y actualizar
3. ✅ Actualización de datos con validación de archivos
4. ✅ Listado de amigos con fotografías

## 🔧 Desarrollo

### Tecnologías Utilizadas

- **Backend**: PHP 7.4+
- **Base de Datos**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Arquitectura**: Tres capas (Presentación, Negocio, Datos)

### Convenciones de Código

- Archivos en `camelCase` para funciones
- Separación clara de responsabilidades
- Validación de entrada en todas las funciones
- Manejo de errores con try-catch y logs

## 📚 Documentación

- [Documentación de BD](DOCUMENTACION_BD.md) - Cómo se almacenan las fotos
- [Instrucciones del Servidor](README_SERVIDOR.md) - Despliegue en servidor remoto

## 👤 Autor

**Axel Mamani**
- Proyecto: Agenda Personal 3C
- Materia: INF513-SC - Desarrollo de Aplicaciones Web

## 📄 Licencia

Proyecto educativo desarrollado para prácticas académicas.

## 🐛 Reportar Problemas

Si encuentras algún problema, puedes:
1. Crear un issue en el repositorio
2. Contactar al desarrollador

---

**Desarrollado con ❤️ para la práctica U4-3 SC**

