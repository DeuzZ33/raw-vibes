'use client';

type PaymentOption = {
  id: string;
  title: string;
  subtitle: string;
};

type Props = {
  options: PaymentOption[];
  selected: string;
  onSelect: (id: string) => void;
};

const icons: Record<string, string> = {
  credit: '💳',
  debit: '🏧',
  bank: '🏦',
  bank_transfer: '🏦',
  card: '💳',
};

export default function PaymentMethods({ options, selected, onSelect }: Props) {
  return (
    <section className="rounded-[1.5rem] border border-brand-graphite bg-brand-surface/95 p-6 shadow-glow">
      <div className="mb-6">
        <p className="text-sm uppercase tracking-[0.35em] text-brand-silver/70">Método de pago</p>
        <h2 className="mt-3 text-2xl font-semibold text-white">Selecciona una opción</h2>
      </div>

      <div className="grid gap-4">
        {options.map((option) => {
          const active = option.id === selected;
          return (
            <button
              key={option.id}
              type="button"
              onClick={() => onSelect(option.id)}
              className={`group flex w-full items-center gap-4 rounded-[1.25rem] border px-5 py-4 text-left transition duration-300 ${
                active
                  ? 'border-brand-accent bg-brand-accent/10 shadow-[0_20px_40px_rgba(193,18,31,0.16)]'
                  : 'border-brand-graphite bg-brand-black/70 hover:border-brand-accent/70 hover:bg-brand-black/80'
              }`}
            >
              <div className="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-black/80 text-2xl">
                {icons[option.id]}
              </div>
              <div className="min-w-0">
                <p className="text-base font-semibold text-white">{option.title}</p>
                <p className="mt-1 text-sm text-brand-silver/80">{option.subtitle}</p>
              </div>
              <div className="ml-auto text-sm font-semibold text-brand-silver/80 group-hover:text-white">
                {active ? 'Activo' : 'Seleccionar'}
              </div>
            </button>
          );
        })}
      </div>
    </section>
  );
}
