'use client';

type ProductItem = {
  id: string;
  name: string;
  size: string;
  quantity: number;
  price: number;
  image: string;
};

type Props = {
  products: ProductItem[];
  subtotal: number;
  shippingCost: number;
  discount: number;
  total: number;
  selectedShipping: string;
};

function formatPrice(value: number) {
  return new Intl.NumberFormat('es-CL', {
    style: 'currency',
    currency: 'CLP',
    maximumFractionDigits: 0,
  }).format(value);
}

export default function OrderSummary({
  products,
  subtotal,
  shippingCost,
  discount,
  total,
  selectedShipping,
}: Props) {
  return (
    <section className="rounded-[1.5rem] border border-brand-graphite bg-brand-surface/95 p-6 shadow-glow">
      <div className="mb-6 flex items-center justify-between gap-4">
        <div>
          <p className="text-sm uppercase tracking-[0.35em] text-brand-silver/70">Resumen del pedido</p>
          <h2 className="mt-3 text-2xl font-semibold text-white">Tu compra</h2>
        </div>
        <span className="rounded-full border border-brand-graphite bg-brand-black px-3 py-1 text-xs uppercase tracking-[0.25em] text-brand-silver/80">
          {selectedShipping === 'pickup' ? 'Recogida' : 'Envío'}
        </span>
      </div>

      <div className="space-y-4">
        {products.map((item) => (
          <div key={item.id} className="grid gap-4 rounded-[1.25rem] border border-brand-graphite bg-brand-black/70 p-4 sm:grid-cols-[100px_1fr]">
            <div className="relative h-24 w-full overflow-hidden rounded-2xl bg-brand-black/90">
              <img
                src={item.image}
                alt={item.name}
                className="h-full w-full object-cover"
              />
            </div>
            <div className="flex flex-col justify-between gap-3">
              <div>
                <p className="text-base font-semibold text-white">{item.name}</p>
                <p className="mt-2 text-sm text-brand-silver/80">Talla: {item.size}</p>
                <p className="mt-1 text-sm text-brand-silver/80">Cantidad: {item.quantity}</p>
              </div>
              <p className="text-base font-semibold text-brand-accent">{formatPrice(item.price * item.quantity)}</p>
            </div>
          </div>
        ))}
      </div>

      <div className="mt-6 space-y-3 rounded-[1.25rem] border border-brand-graphite bg-brand-black/70 p-5">
        <div className="flex items-center justify-between text-sm text-brand-silver/80">
          <span>Subtotal</span>
          <span>{formatPrice(subtotal)}</span>
        </div>
        <div className="flex items-center justify-between text-sm text-brand-silver/80">
          <span>Costo de envío</span>
          <span>{shippingCost === 0 ? 'Gratis' : formatPrice(shippingCost)}</span>
        </div>
        <div className="flex items-center justify-between text-sm text-brand-silver/80">
          <span>Descuento</span>
          <span>{discount === 0 ? '-' : `-${formatPrice(discount)}`}</span>
        </div>
      </div>

      <div className="mt-6 rounded-[1.25rem] border border-brand-accent bg-brand-black/80 p-5">
        <div className="flex items-center justify-between text-sm uppercase tracking-[0.25em] text-brand-silver/70">
          <span>Total final</span>
          <span className="text-white">{formatPrice(total)}</span>
        </div>
        <p className="mt-3 text-sm leading-6 text-brand-silver/80">
          El total incluye envío y está listo para confirmarse en el siguiente paso.
        </p>
      </div>
    </section>
  );
}
