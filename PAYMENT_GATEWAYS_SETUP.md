# 💳 Configuración de Pasarelas de Pago - Raw Vibes Chile

## Estado Actual
- **Tienda Activa**: ✅ Sí (localhost:8080)
- **WooCommerce**: ✅ Instalado v10.8.1
- **Método Actual**: Transferencia Bancaria (COD)
- **Soporte AJAX Carrito**: ✅ Recientemente reparado

---

## 🎯 PLAN IMPLEMENTACIÓN PASARELAS

### FASE 1: OnePay (Pasarela Principal)

**Pasos:**
1. Ir a: `http://localhost:8080/wp-admin/plugin-install.php?tab=search&type=term&s=onepay`
2. Buscar: "onepay woocommerce" o "woocommerce onepay"
3. Instalar plugin (nombre sugerido: "WooCommerce OnePay Gateway")
4. Activar plugin
5. Configurar en: `WooCommerce > Settings > Payments > OnePay`

**Datos Requeridos:**
```
- API Key (de OnePay.cl)
- API Secret (de OnePay.cl)
- Comercio ID (de OnePay.cl)
- Modo: Testing/Production
- Descripción: "Pago en línea - OnePay"
```

**Estado**: Pendiente instalación

---

### FASE 2: PayPal (Pasarela Secundaria)

**Pasos:**
1. Ir a: `http://localhost:8080/wp-admin/plugin-install.php?tab=search&type=term&s=paypal+payments`
2. Instalar: "PayPal Payments" (oficial de PayPal)
3. Activar plugin
4. Ir a: `WooCommerce > Settings > Payments > PayPal`
5. Conectar con cuenta PayPal

**Datos Requeridos:**
```
- PayPal Business Account (o Premier)
- API Signature (o OAuth Token)
- Modo: Sandbox/Live
- Descripción: "Pago con PayPal"
```

**Estado**: Pendiente instalación

---

## 📝 Configuración WooCommerce Checkout

**Orden Recomendado de Pagos en Checkout:**

1. OnePay (Primaria - rojo/destacado)
   - "Transferencia OnePay - Crédito/Débito"
   - Comisión: 2.5-3.5%
   
2. PayPal (Secundaria - azul)
   - "Paga con PayPal"
   - Comisión: 3.49%
   
3. Transferencia Bancaria (Manual - gris)
   - "Transferencia Bancaria Manual"
   - Comisión: 0% (pero lenta)

---

## 🔐 Seguridad SSL/HTTPS

✅ Docker setup incluye SSL autodesplegado
✅ WordPress configurado con HTTPS
✅ WooCommerce checkout fuerza HTTPS

**Verificar HTTPS:**
- Acceder a: `https://localhost:8080` (si falla, usar HTTP)

---

## 💰 Comisiones Estimadas

Suponiendo $1,000,000 CLP en ventas mensuales:

| Pasarela | Comisión | Monto Mensual | Nota |
|----------|----------|---------------|------|
| OnePay | 2.5% | $25,000 | Local, rápido |
| PayPal | 3.49% | $34,900 | Internacional |
| Transfer | 0% | $0 | Manual, lento |

**Promedio Híbrido:**
- 85% OnePay = $21,250
- 15% PayPal = $5,235
- **Total Comisión: $26,485 CLP/mes**

---

## 📱 Testing de Pagos

### OnePay Testing:
```
Tarjeta: 4051884239937582
CVV: 123
Válida hasta: 12/25
3D Secure: Sí automático
```

### PayPal Testing (Sandbox):
```
Buyer: sb-xxxxx@personal.example.com
Password: [Se genera en PayPal Sandbox]
Testing: Via PayPal Sandbox
```

---

## 🚀 Checklist Implementación

- [ ] Instalar plugin OnePay
- [ ] Instalar plugin PayPal
- [ ] Crear cuenta OnePay.cl
- [ ] Configurar OnePay credentials
- [ ] Crear cuenta PayPal Business
- [ ] Configurar PayPal credentials
- [ ] Testing con tarjeta de prueba
- [ ] Verificar emails de confirmación
- [ ] Configurar Webhooks/IPN
- [ ] Publicar tienda

---

## 📞 Recursos de Soporte

### OnePay
- Web: https://www.onepay.cl/
- Soporte: contacto@onepay.cl
- Documentación: https://onepay.cl/documentacion/

### PayPal
- Web: https://www.paypal.com/es/webapps/mpp/merchant
- Panel: https://www.paypal.com/signin/
- Soporte: 24/7 en panel

### WooCommerce
- Documentación: https://docs.woocommerce.com/
- Comunidad: https://wordpress.org/support/plugin/woocommerce/

---

## ✅ Próximos Pasos

1. **Instalar ambos plugins** (OnePay + PayPal)
2. **Crear cuentas comerciales** en OnePay.cl y PayPal
3. **Configurar credenciales API** en WooCommerce
4. **Testing en Sandbox** antes de producción
5. **Verificar flujo de pago** completo
6. **Publicar tienda** con ambas opciones habilitadas

---

**Última actualización**: 2 Junio 2026
**Estado Proyecto**: 85% completado (falta configuración de pagos)
