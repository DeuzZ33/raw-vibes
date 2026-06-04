'use client';

type Props = {
  orderNumber: string;
  total: number;
  onConfirm?: () => void;
};

function formatPrice(value: number) {
  return new Intl.NumberFormat('es-CL', {
    style: 'currency',
    currency: 'CLP',
    maximumFractionDigits: 0,
  }).format(value);
}

export default function CardPayment({ orderNumber, total, onConfirm }: Props) {
  return (
    <div className="space-y-6">
      <div className="rounded-[1.25rem] border border-brand-graphite bg-brand-surface/95 p-6 shadow-glow">
        <h3 className="mb-4 text-lg font-semibold text-white">Resumen de Pago</h3>

        <div className="space-y-3 rounded-[1rem] border border-brand-graphite bg-brand-black/70 p-4">
          <div className="flex items-center justify-between text-sm">
            <span className="text-brand-silver/80">Número de Pedido</span>
            <span className="font-mono font-semibold text-white">{orderNumber}</span>
          </div>
          <div className="flex items-center justify-between text-sm">
            <span className="text-brand-silver/80">Monto Total</span>
            <span className="font-semibold text-white">{formatPrice(total)}</span>
          </div>
        </div>
      </div>

      <div className="rounded-[1.25rem] border border-brand-graphite bg-brand-surface/95 p-6 shadow-glow">
        <h3 className="mb-4 text-lg font-semibold text-white">Método de Pago</h3>

        <div className="rounded-[1rem] border border-brand-accent/30 bg-brand-black/50 p-4">
          <p className="text-sm text-brand-silver/80">
            <strong className="text-white">Tarjeta de Crédito o Débito</strong>
            <br />
            <span className="text-xs">Visa, Mastercard y otras tarjetas</span>
          </p>
          <p className="mt-3 text-xs text-brand-silver/60">
            La información de tu tarjeta será procesada de forma segura en el siguiente paso.
          </p>
        </div>
      </div>

      {onConfirm && (
        <button
          onClick={onConfirm}
          className="w-full rounded-[1.25rem] bg-gradient-to-r from-brand-accentDark via-brand-accent to-brand-accentDark px-6 py-4 text-base font-semibold uppercase tracking-[0.2em] text-white shadow-glow transition-transform duration-300 hover:-translate-y-0.5 hover:shadow-[0_20px_50px_rgba(193,18,31,0.3)]"
        >
          Continuar con Pago
        </button>
      )}
    </div>
  );
}
