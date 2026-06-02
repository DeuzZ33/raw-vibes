# Plataformas de Pago Recomendadas para Raw Vibes (Chile)

## 🏆 Top 3 Opciones para tu Tienda

### 1. **Transbank (RECOMENDADO PARA CHILE)**
- **¿Qué es?** Pasarela de pago oficial chilena
- **Métodos:** Tarjetas de crédito/débito, transferencias electrónicas, efectivo
- **Costo:** 1.9% + IVA por transacción
- **Ventajas:** Local, confía máxima de clientes chilenos, integración nativa con WooCommerce
- **Plugin:** WooCommerce Transbank Plus (disponible en WordPress.org)
- **Documentación:** https://www.transbank.cl/

### 2. **Stripe**
- **¿Qué es?** Pasarela internacional con presencia en Latinoamérica
- **Métodos:** Tarjetas de crédito/débito, Apple Pay, Google Pay
- **Costo:** 2.9% + $0.30 USD por transacción
- **Ventajas:** Soporte 24/7, dashboard robusto, excelente documentación
- **Plugin:** Stripe Gateway para WooCommerce
- **Documentación:** https://stripe.com/cl

### 3. **MercadoPago**
- **¿Qué es?** Plataforma de pago latinoamericana
- **Métodos:** Tarjetas, transferencias bancarias, efectivo (en farmacias), billetera digital
- **Costo:** 2.9% + IVA por transacción
- **Ventajas:** Múltiples métodos locales, amplia adopción en Latinoamérica
- **Plugin:** Oficial MercadoPago para WooCommerce
- **Documentación:** https://www.mercadopago.cl/

---

## 📊 Comparativa Rápida

| Aspecto | Transbank | Stripe | MercadoPago |
|--------|-----------|--------|------------|
| **Mejor para Chile** | ✅ Local, confía | ✅ Internacional | ✅ Regional |
| **Costo** | 1.9% | 2.9% + $0.30 | 2.9% |
| **Métodos locales** | ✅ Máximos | ❌ Limitados | ✅ Múltiples |
| **Setup time** | 1-2 días | 1-2 horas | 1-2 horas |
| **Soporte** | ✅ Español | ✅ Español | ✅ Español |

---

## 🎯 Recomendación Final

**Para Raw Vibes, usa Transbank como principal + Stripe como respaldo**

### Por qué:
1. Transbank es la pasarela oficial de Chile → máxima confianza de tus clientes
2. Menor comisión (1.9% vs 2.9%)
3. Integración perfecta con WooCommerce
4. Stripe de respaldo para pagos internacionales o contingencias

### Alternativa simplificada:
Si prefieres solo una opción: **Stripe** es la más fácil de configurar y funciona globalmente.

---

## 🔧 Pasos Siguientes

1. **Registrarse en Transbank:**
   - https://www.transbank.cl/comercios/registro
   - Solicitar credenciales para WooCommerce
   - Recibir clave de comercio y código de autorización

2. **Instalar plugin en WordPress:**
   - Plugin → Añadir nuevo
   - Buscar: "Transbank Plus"
   - Instalar y activar
   - Configurar con credenciales

3. **Probar en staging:**
   - Usa ambiente de prueba de Transbank
   - Realiza transacciones de prueba
   - Verifica flujo de carrito → checkout

4. **Activar en producción:**
   - Cambiar a credenciales de producción
   - Probar una transacción real pequeña
   - Monitorear dashboard de Transbank

---

## 💡 Tips Adicionales

- **Comunicación clara:** Muestra métodos de pago disponibles en homepage
- **Seguridad:** Usa HTTPS (ya tienes con Docker)
- **Emails:** Configura confirmación de pedido y recibos automáticos
- **Soporte:** Ten email de contacto visible para issues de pago

---

**Status:** Listo para integrar cualquiera de estas opciones en tu tienda.
