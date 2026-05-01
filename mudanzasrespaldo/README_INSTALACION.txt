# 🚀 INTEGRACIÓN REDSYS - REDIRECCIÓN

## 📦 Archivos incluidos:

1. **procesar_pago_redsys.php** - Formulario de pago (página principal)
2. **notificacion_redsys.php** - Recibe notificaciones de RedSys
3. **pago_ok.php** - Página de pago exitoso
4. **pago_ko.php** - Página de pago fallido

---

## 🔧 INSTALACIÓN:

### 1. Subir archivos al servidor:
```
Subir todos los archivos .php a:
https://mudanzas.cocolytics.com/mudanzas/
```

### 2. Configurar permisos:
```bash
chmod 755 procesar_pago_redsys.php
chmod 755 notificacion_redsys.php
chmod 755 pago_ok.php
chmod 755 pago_ko.php
chmod 777 .  (para crear logs_redsys.txt)
```

### 3. Configurar URLs en el módulo de CaixaBank/RedSys:

Ve al panel de administración de RedSys y configura:

**URL de notificación (Merchant URL):**
```
https://mudanzas.cocolytics.com/mudanzas/notificacion_redsys.php
```

**URL de OK:**
```
https://mudanzas.cocolytics.com/mudanzas/pago_ok.php
```

**URL de KO:**
```
https://mudanzas.cocolytics.com/mudanzas/pago_ko.php
```

---

## 🎯 PRUEBA:

### 1. Accede a:
```
https://mudanzas.cocolytics.com/mudanzas/procesar_pago_redsys.php
```

### 2. Verás:
- ✅ Información del pago (1.00 EUR)
- ✅ Datos de debug (JSON, base64, firma)
- ✅ Botón "Proceder al Pago Seguro"

### 3. Haz clic en "Proceder al Pago Seguro":
- Te llevará a la pasarela de RedSys (entorno de pruebas)
- Usarás una tarjeta de prueba

### 4. Tarjetas de prueba de RedSys:

**Para pago exitoso:**
```
Número: 4548 8120 4940 0004
Fecha: 12/30 (o cualquier futura)
CVV: 123
```

**Para pago denegado:**
```
Número: 4548 8120 4940 0004
Fecha: 12/30
CVV: 000 (tres ceros)
```

---

## 📝 LOGS:

Después de cada pago, se genera un archivo:
```
logs_redsys.txt
```

Este archivo contendrá:
- ✅ Fecha y hora de la notificación
- ✅ Parámetros recibidos de RedSys
- ✅ Validación de firma
- ✅ Estado del pago (AUTORIZADO / DENEGADO)

---

## 🔐 SEGURIDAD:

**IMPORTANTE:** Antes de pasar a PRODUCCIÓN:

1. **Cambiar URL de RedSys:**
   En `procesar_pago_redsys.php`, línea del formulario:
   ```php
   // PRUEBAS:
   action="https://sis-t.redsys.es:25443/sis/realizarPago"
   
   // PRODUCCIÓN:
   action="https://sis.redsys.es/sis/realizarPago"
   ```

2. **Eliminar debug:**
   Comentar o eliminar las líneas de debug que muestran información sensible.

3. **Proteger logs:**
   Crear un .htaccess para proteger logs_redsys.txt:
   ```
   <Files "logs_redsys.txt">
       Order allow,deny
       Deny from all
   </Files>
   ```

---

## 🆘 SOLUCIÓN DE PROBLEMAS:

### Error: "Firma incorrecta"
- ✅ Verifica que la clave SHA-256 sea exactamente: `sq7HjrUOBfKmC576ILgskD5srU870gJ7`
- ✅ No debe tener espacios al principio o al final
- ✅ Debe tener exactamente 32 caracteres

### Error: "Comercio no encontrado"
- ✅ Verifica tu FUC: `327234688`
- ✅ Asegúrate de estar usando el entorno correcto (pruebas/producción)

### No recibo notificaciones:
- ✅ Verifica que la URL de notificación esté bien configurada en RedSys
- ✅ Asegúrate de que el servidor permita recibir POST externos
- ✅ Revisa el archivo logs_redsys.txt

---

## 📞 SOPORTE:

Si tienes problemas:
1. Revisa el archivo `logs_redsys.txt`
2. Verifica la configuración en el panel de RedSys
3. Contacta con soporte de CaixaBank/RedSys

---

## ✅ CHECKLIST:

- [ ] Archivos subidos al servidor
- [ ] Permisos configurados
- [ ] URLs configuradas en panel RedSys
- [ ] Prueba con tarjeta de test realizada
- [ ] Log generado correctamente
- [ ] Pago exitoso funcionando
- [ ] Pago denegado funcionando

---

**Documentación oficial:**
https://pagosonline.redsys.es/desarrolladores.html
