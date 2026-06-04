"use client";

import { useState } from 'react';

type Props = {
  orderNumber: string;
  total: number;
};
export default function PaymentTransferSection({ orderNumber, total }: Props) {
  const [copied, setCopied] = useState(false);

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

      <div className="rounded-[1.25rem] border border-brand-accent/30 bg-brand-black/60 p-4">
        <p className="text-white font-semibold">Número de pedido</p>
        <p className="mt-2 text-sm text-brand-silver/80">
          <span className="font-mono text-brand-accent">{displayOrder}</span>
        </p>
        <p className="mt-4 text-sm text-brand-silver/80">Monto a transferir: <span className="font-semibold text-white">{new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'CLP', maximumFractionDigits: 0 }).format(total)}</span></p>
        <p className="mt-4 text-sm text-brand-silver/80">Envía el comprobante al correo <a className="text-brand-accent" href="mailto:rawvibe09@gmail.com">rawvibe09@gmail.com</a> para validar el pago.</p>
      </div>
    </div>
  );
}