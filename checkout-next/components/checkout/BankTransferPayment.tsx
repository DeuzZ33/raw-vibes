// Diseño estático de transferencia bancaria, integrado con la estética del checkout.
'use client';

import { useState } from 'react';

type Props = {
  orderNumber: string;
  total: number;
  onConfirm?: () => void;
  isProcessing?: boolean;
};

function copyAll(text: string) {
  try {
    navigator.clipboard.writeText(text);
  } catch (e) {
    // noop
  }
}

export default function BankTransferPayment({ orderNumber, total, onConfirm, isProcessing = false }: Props) {
  const [confirmed, setConfirmed] = useState(false);

  const details = {
    titular: 'Tomás Espejo',
    banco: 'Santander',
    tipo: 'Corriente',
    cuenta: '000037730173',
    rut: '21.601.339-5',
    email: 'rawvibe09@gmail.com',
  };

  const allText = `Titular: ${details.titular}\nBanco: ${details.banco}\nTipo de Cuenta: ${details.tipo}\nNúmero de Cuenta: ${details.cuenta}\nRUT: ${details.rut}\nCorreo: ${details.email}`;

  return (
    <div className="space-y-6">
      <div className="rounded-[1.25rem] border border-brand-graphite bg-brand-surface/95 p-6 shadow-glow">
        <h3 className="mb-4 text-xl font-semibold text-white">PAGO POR TRANSFERENCIA</h3>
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
              onClick={() => copyAll(allText)}
              className="rounded-lg border border-brand-accent px-4 py-2 text-sm font-semibold uppercase text-brand-accent transition hover:bg-brand-accent/10"
            >
              Copiar datos bancarios
            </button>
          </div>
        </div>
      </div>

      <div className="rounded-[1.25rem] border border-brand-graphite bg-brand-surface/95 p-6 shadow-glow">
        <h3 className="mb-4 text-lg font-semibold text-white">INSTRUCCIONES DE PAGO</h3>

        <div className="space-y-3 text-sm text-brand-silver/80">
          <p>
            Realiza la transferencia por el monto exacto de tu pedido. Una vez realizada la transferencia, envía el
            comprobante de pago junto con tu número de pedido a <a className="text-brand-accent" href="mailto:rawvibe09@gmail.com">rawvibe09@gmail.com</a>. Es importante incluir el número de pedido para agilizar la validación de tu compra.
          </p>
          <p>
            Tu pedido comenzará a procesarse una vez que el pago haya sido confirmado.
          </p>
        </div>
      </div>

      {!confirmed ? (
        onConfirm ? (
          <button
            onClick={onConfirm}
            disabled={isProcessing}
            className="w-full rounded-[1.25rem] bg-gradient-to-r from-brand-accentDark via-brand-accent to-brand-accentDark px-6 py-4 text-base font-semibold uppercase tracking-[0.2em] text-white shadow-glow transition-transform duration-300 hover:-translate-y-0.5 hover:shadow-[0_20px_50px_rgba(193,18,31,0.3)] disabled:opacity-60 disabled:cursor-not-allowed disabled:hover:translate-y-0 disabled:hover:shadow-glow"
          >
            {isProcessing ? 'Procesando...' : 'Ya realicé la transferencia'}
          </button>
        ) : (
          <button
            onClick={() => setConfirmed(true)}
            className="w-full rounded-[1.25rem] bg-gradient-to-r from-brand-accentDark via-brand-accent to-brand-accentDark px-6 py-4 text-base font-semibold uppercase tracking-[0.2em] text-white shadow-glow transition-transform duration-300 hover:-translate-y-0.5 hover:shadow-[0_20px_50px_rgba(193,18,31,0.3)]"
          >
            Ya realicé la transferencia
          </button>
        )
      ) : (
        <div className="rounded-[1.25rem] border border-brand-accent/30 bg-brand-black/60 p-4">
          <p className="text-white font-semibold">Confirmación recibida</p>
          <p className="mt-2 text-sm text-brand-silver/80">Número de pedido: <span className="font-mono text-brand-accent">{orderNumber}</span></p>
          <p className="mt-2 text-sm text-brand-silver/80">Recuerda enviar el comprobante al correo <a className="text-brand-accent" href="mailto:rawvibe09@gmail.com">rawvibe09@gmail.com</a> para validar tu pago.</p>
        </div>
      )}
    </div>
  );
}
