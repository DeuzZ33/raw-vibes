'use client';

import { useState } from 'react';
import { useCreateOrder } from './useCreateOrder';

type Props = {
  orderNumber?: string;
  total?: number;
  onConfirm?: () => void;
  shippingMethod?: string;
};

function formatPrice(value: number | undefined) {
  if (typeof value !== 'number') return '';
  return new Intl.NumberFormat('es-CL', {
    style: 'currency',
    currency: 'CLP',
    maximumFractionDigits: 0,
  }).format(value);
}

export default function PaymentTransferSection({ orderNumber, total, onConfirm, shippingMethod }: Props) {
  const [copied, setCopied] = useState(false);
  const [confirmed, setConfirmed] = useState(false);
  const [orderError, setOrderError] = useState<string | null>(null);

  const details = {
    titular: 'Tomás Espejo',
    banco: 'Santander',
    tipo: 'Corriente',
    cuenta: '000037730173',
    rut: '21.601.339-5',
    email: 'rawvibe09@gmail.com',
  };

  const allText = `Titular: ${details.titular}\nBanco: ${details.banco}\nTipo de Cuenta: ${details.tipo}\nNúmero de Cuenta: ${details.cuenta}\nRUT: ${details.rut}\nCorreo: ${details.email}`;

  const handleCopy = async () => {
    try {
      await navigator.clipboard.writeText(allText);
      setCopied(true);
      setTimeout(() => setCopied(false), 2000);
    } catch (e) {
      // ignore
    }
  };

  const { createOrder, loading: creating, error: createError } = useCreateOrder();

  const handleConfirm = async () => {
    setOrderError(null);

    const result = await createOrder({
      paymentMethod: 'bank_transfer',
      shippingMethod: shippingMethod || '',
    });

    // Only confirm if order was successfully created with a valid orderId
    if (result && result.orderId) {
      setConfirmed(true);
      // Redirect after a brief delay to show confirmation
      setTimeout(() => {
        window.location.href = `/orden-confirmada?id=${result.orderId}`;
      }, 500);
    } else if (createError) {
      // Show error message if order creation failed
      setOrderError(createError);
    } else {
      // Fallback error message if no specific error from hook
      setOrderError('No se pudo procesar tu pedido. Intenta nuevamente.');
    }
  };

  const displayOrder = orderNumber ?? `#${Date.now()}`;

  return (
    <div className="space-y-6">
      <div className="rounded-[1.25rem] border border-brand-graphite bg-brand-surface/95 p-6 shadow-glow">
        <h3 className="mb-2 text-xl font-semibold text-white">Pago por Transferencia</h3>
        <p className="text-sm text-brand-silver/80 mb-4">Datos para transferir</p>

        <div className="space-y-3">
          <div className="rounded-[1rem] border border-brand-graphite bg-brand-black/70 p-4">
            <div className="grid grid-cols-2 gap-3">
              <div>
                <p className="text-xs uppercase tracking-[0.2em] text-brand-silver/60">Titular</p>
                <p className="mt-1 font-mono text-sm font-semibold text-white">{details.titular}</p>
              </div>
              <div>
                <p className="text-xs uppercase tracking-[0.2em] text-brand-silver/60">Banco</p>
                <p className="mt-1 font-mono text-sm font-semibold text-white">{details.banco}</p>
              </div>

              <div>
                <p className="text-xs uppercase tracking-[0.2em] text-brand-silver/60">Tipo de Cuenta</p>
                <p className="mt-1 font-mono text-sm font-semibold text-white">{details.tipo}</p>
              </div>
              <div>
                <p className="text-xs uppercase tracking-[0.2em] text-brand-silver/60">Número de Cuenta</p>
                <p className="mt-1 font-mono text-sm font-semibold text-white">{details.cuenta}</p>
              </div>

              <div>
                <p className="text-xs uppercase tracking-[0.2em] text-brand-silver/60">RUT</p>
                <p className="mt-1 font-mono text-sm font-semibold text-white">{details.rut}</p>
              </div>
              <div>
                <p className="text-xs uppercase tracking-[0.2em] text-brand-silver/60">Correo para comprobantes</p>
                <p className="mt-1 font-mono text-sm font-semibold text-brand-accent">{details.email}</p>
              </div>
            </div>
          </div>

          <div className="flex justify-end">
            <button
              onClick={handleCopy}
              className="rounded-lg border border-brand-accent px-4 py-2 text-sm font-semibold uppercase text-brand-accent transition hover:bg-brand-accent/10"
            >
              {copied ? 'Copiado' : 'Copiar datos bancarios'}
            </button>
          </div>
        </div>
      </div>

      <div className="rounded-[1.25rem] border border-brand-graphite bg-brand-surface/95 p-6 shadow-glow">
        <h3 className="mb-2 text-lg font-semibold text-white">Instrucciones de Pago</h3>
        <div className="space-y-3 text-sm text-brand-silver/80">
          <p>
            Realiza la transferencia por el monto exacto de tu pedido. Una vez realizada la transferencia, envía el
            comprobante junto con tu número de pedido a <a className="text-brand-accent" href="mailto:rawvibe09@gmail.com">rawvibe09@gmail.com</a>. El pedido será procesado una vez confirmado el pago.
          </p>
        </div>
      </div>

      {!confirmed ? (
        <div className="space-y-4">
          {orderError && (
            <div className="rounded-[1.25rem] border border-red-500/50 bg-red-950/30 p-4">
              <p className="text-red-200 text-sm font-medium">{orderError}</p>
              <p className="text-red-200/70 text-xs mt-2">Intenta nuevamente o contacta al soporte.</p>
            </div>
          )}
          <button
            onClick={handleConfirm}
            disabled={creating}
            className="w-full rounded-[1.25rem] bg-gradient-to-r from-brand-accentDark via-brand-accent to-brand-accentDark px-6 py-4 text-base font-semibold uppercase tracking-[0.2em] text-white shadow-glow transition-transform duration-300 hover:-translate-y-0.5 hover:shadow-[0_20px_50px_rgba(193,18,31,0.3)] disabled:opacity-60 disabled:cursor-not-allowed disabled:hover:translate-y-0 disabled:hover:shadow-glow"
          >
            {creating ? 'Procesando...' : 'Ya realicé la transferencia'}
          </button>
        </div>
      ) : (
        <div className="rounded-[1.25rem] border border-brand-accent/30 bg-brand-black/60 p-4">
          <p className="text-white font-semibold">Confirmación recibida</p>
          <p className="mt-2 text-sm text-brand-silver/80">Número de pedido: <span className="font-mono text-brand-accent">{displayOrder}</span></p>
          <p className="mt-2 text-sm text-brand-silver/80">Recuerda enviar el comprobante al correo <a className="text-brand-accent" href="mailto:rawvibe09@gmail.com">rawvibe09@gmail.com</a> para validar tu pago.</p>
        </div>
      )}
    </div>
  );
}