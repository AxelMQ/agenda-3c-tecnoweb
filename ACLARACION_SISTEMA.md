# 📋 ACLARACIÓN: Sistema de Almacenamiento

## ❓ ¿JSON o Base de Datos?

### ✅ **RESPUESTA: AHORA USAMOS SOLO JSON**

El sistema fue **simplificado** para usar **JSON en lugar de MySQL**. Esto significa:

- ✅ **NO necesitas configurar MySQL**
- ✅ **NO necesitas crear base de datos**
- ✅ **Funciona inmediatamente al subir archivos**
- ✅ **Todos los datos se guardan en `database/data.json`**

---

## 🔍 Sobre las Listas de Usuarios en Login/Index

### Las credenciales mostradas en login.php e index.php

**¿Están hardcodeadas?**  
✅ **SÍ**, están hardcodeadas en el HTML, pero **coinciden exactamente con el JSON**.

**¿Por qué?**
- Son **tarjetas de ejemplo** para que el usuario sepa qué credenciales usar
- Es solo **presentación visual**
- Las credenciales **REALES** están en `database/data.json`

**Los datos reales vienen de:**
```
database/data.json
```

**Las tarjetas en login/index son:**
- Solo para mostrar ejemplos
- Ayudan al usuario a saber qué credenciales usar
- Coinciden con los datos del JSON

---

## 📊 Flujo Real del Sistema

### 1. Login (Autenticación)
```
Usuario ingresa CI y Password
    ↓
Sistema lee database/data.json
    ↓
Busca en el array de "permisos"
    ↓
Si encuentra coincidencia → Login exitoso
```

### 2. Listado de Amigos
```
Usuario accede a personas.php
    ↓
Sistema lee database/data.json
    ↓
Filtra personas con grup_cod = 1 (Amigos)
    ↓
Muestra en pantalla
```

### 3. Modificar Amigo
```
Usuario modifica datos
    ↓
Sistema lee database/data.json
    ↓
Actualiza el array de "personas"
    ↓
Guarda en database/data.json
```

---

## 🗂️ Estructura del JSON

```json
{
  "personas": [
    {
      "per_cod": "3924689",
      "per_nom": "Evans",
      "per_foto": "foto_123.jpg",  ← Nombre de archivo
      ...
    }
  ],
  "grupos": [...],
  "permisos": [
    {
      "per_cod": "3924689",
      "perm_pass": "654321",
      "grup_cod": 2
    }
  ]
}
```

**Las fotos se guardan:**
- **Físicamente**: `uploads/fotos/foto_123.jpg`
- **Referencia en JSON**: `"per_foto": "foto_123.jpg"`

---

## ✅ Resumen

| Aspecto | Respuesta |
|---------|-----------|
| **¿Qué usa el sistema?** | ✅ **JSON** (`database/data.json`) |
| **¿Necesita MySQL?** | ❌ **NO** |
| **¿Las tarjetas en login/index son del JSON?** | ⚠️ Son ejemplos hardcodeados que **coinciden** con el JSON |
| **¿Los datos reales vienen de dónde?** | ✅ `database/data.json` |
| **¿Funciona sin configuración?** | ✅ **SÍ**, solo subir archivos |

---

## 🔄 Si Quieres que las Tarjetas Vengan del JSON

Actualmente las tarjetas están hardcodeadas. Si quieres que sean dinámicas desde el JSON, puedo actualizar `login.php` e `index.php` para leer del JSON y generar las tarjetas automáticamente.

**Ventaja de tarjetas hardcodeadas:**
- ✅ Más rápido de cargar
- ✅ No depende de leer el JSON
- ✅ Funciona siempre

**Ventaja de tarjetas dinámicas:**
- ✅ Si agregas usuario en JSON, aparece automáticamente
- ✅ Más dinámico

**¿Quieres que las haga dinámicas?** Solo dime y las actualizo.

---

## ✅ CONCLUSIÓN

**Sistema actual:**
- ✅ Usa **SOLO JSON** (no MySQL)
- ✅ Datos reales en `database/data.json`
- ✅ Tarjetas en login/index son ejemplos visuales (hardcodeadas)
- ✅ Funciona sin configuración de BD
- ✅ Listo para subir y funcionar

**Todo funciona correctamente.** Las tarjetas hardcodeadas son solo presentación visual y coinciden con los datos del JSON.

