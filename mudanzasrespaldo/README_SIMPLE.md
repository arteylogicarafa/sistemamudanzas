# 🚀 INTEGRACIÓN REDSYS - VERSIÓN SIMPLE (REDIRECCIÓN)

## ⚡ La Forma MÁS FÁCIL de Integrar RedSys

Esta es la versión **ULTRA SIMPLE** con redirección. El usuario sale brevemente de tu web para pagar en RedSys y luego vuelve.

---

## 📦 SOLO 3 ARCHIVOS

1. **confirmacion_pago_simple.php** - Página que envía al usuario a RedSys
2. **pago_ok.php** - Página de retorno cuando el pago es exitoso
3. **pago_ko.php** - Página de retorno cuando el pago falla

---

## 🎯 INSTALACIÓN EN 3 PASOS

### PASO 1: Editar `confirmacion_pago_simple.php`

Abre el archivo y busca las líneas 24-25:

```php
// CAMBIA ESTO:
$url_ok = "http://tu-dominio.com/pago_ok.php";
$url_ko = "http://tu-dominio.com/pago_ko.php";

// POR TU DOMINIO REAL:
$url_ok = "https://www.ejemplo.com/pago_ok.php";
$url_ko = "https://www.ejemplo.com/pago_ko.php";
```

**¡ESO ES TODO! No hay más que configurar.**

### PASO 2: Subir los 3 archivos

Sube los archivos a tu servidor:
- `confirmacion_pago_simple.php`
- `pago_ok.php`
- `pago_ko.php`

### PASO 3: Modificar tu flujo

En tu sistema, donde rediriges al pago, cambia:

```php
// De:
header('Location: confirmacion_pago.php');

// A:
header('Location: confirmacion_pago_simple.php');
```

---

## 🧪 PROBAR

### Tarjeta EXITOSA:
```
Número: 4548810000000003
Fecha: 12/27
CVV: 123
```

### Tarjeta RECHAZADA:
```
Número: 1111111111111117
Fecha: 12/27
```

---

## 🔄 FLUJO DEL SISTEMA

```
1. Usuario en confirmacion_pago_simple.php
   ↓
2. Hace clic en "Ir a Pagar"
   ↓
3. ES REDIRIGIDO A REDSYS (sale de tu web)
   ↓
4. Introduce datos de tarjeta EN REDSYS
   ↓
5. RedSys procesa el pago
   ↓
6. VUELVE a tu web:
   → Si OK: pago_ok.php
   → Si KO: pago_ko.php
```

---

## ✅ VENTAJAS

- ✅ **SÚPER FÁCIL**: Solo 3 archivos
- ✅ **RÁPIDO**: Implementación en 15 minutos
- ✅ **SEGURO**: Certificado por RedSys
- ✅ **SIN COMPLICACIONES**: No requiere JavaScript especial

---

## ⚠️ DESVENTAJAS

- ⚠️ Usuario sale de tu web brevemente
- ⚠️ Experiencia menos fluida
- ⚠️ Menor tasa de conversión (aprox. 5-10% menos)

---

## 🆚 COMPARACIÓN CON inSite

| Característica | Redirección Simple | inSite (la otra opción) |
|----------------|-------------------|------------------------|
| Archivos necesarios | 3 | 7 |
| Dificultad | ⭐ Muy Fácil | ⭐⭐⭐ Media |
| Usuario sale de tu web | ✅ Sí | ❌ No |
| Tiempo implementación | 15 min | 45 min |
| Profesionalidad | ⭐⭐⭐ Media | ⭐⭐⭐⭐⭐ Alta |
| Tasa de conversión | ⭐⭐⭐ Buena | ⭐⭐⭐⭐⭐ Excelente |

---

## 🔒 SEGURIDAD

✅ Validación de firma automática
✅ Datos de tarjeta NUNCA pasan por tu servidor
✅ Certificación PCI-DSS automática
✅ Encriptación HMAC-SHA256

---

## 🚀 MIGRAR A PRODUCCIÓN

Cuando tengas las credenciales de producción:

1. En `confirmacion_pago_simple.php` línea 29:

```php
// COMENTAR (TEST):
// $url_redsys = "https://sis-t.redsys.es:25443/sis/realizarPago";

// DESCOMENTAR (PRODUCCIÓN):
$url_redsys = "https://sis.redsys.es/sis/realizarPago";
```

2. Actualizar FUC, Terminal y Clave Secreta con las de producción

---

## 💾 BASE DE DATOS (OPCIONAL)

Si quieres guardar los pagos en BD, en `pago_ok.php` línea 65 hay un comentario:

```php
// AQUÍ puedes guardar en base de datos si quieres
// guardarPagoEnBD($parametros);
```

Puedes implementar esa función para guardar:
- Número de autorización
- Importe
- Fecha
- Referencia del pedido
- etc.

---

## 📞 SOPORTE

**RedSys:**
- 📧 soportevirtual@redsys.es
- 📱 91 728 23 23

**Comercio:**
- 👤 Antonella Bruno
- 📱 +34 653 512 568

---

## 🎉 ¡LISTO!

Con solo **3 archivos** ya puedes aceptar pagos con tarjeta.

**¿Preguntas?** Revisa el código, está muy bien comentado.

---

**Versión:** Simple v1.0  
**Fecha:** Noviembre 2025  
**Método:** Redirección POST a RedSys
