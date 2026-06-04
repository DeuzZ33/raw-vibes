'use client';

import { Suspense, useMemo, useState } from 'react';
import { useSearchParams } from 'next/navigation';
import Link from 'next/link';
import { useCartData } from '../../components/checkout/useCartData';
import BankTransferPayment from '../../components/checkout/BankTransferPayment';
import CardPayment from '../../components/checkout/CardPayment';
import OrderSummary from '../../components/checkout/OrderSummary';
import { useCreateOrder } from '../../components/checkout/useCreateOrder';

function ConfirmationContent() {
  const searchParams = useSearchParams();
  const { items: products, subtotal } = useCartData();
  const [isProcessing, setIsProcessing] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const { createOrder, error: createOrderError } = useCreateOrder();

  const method = searchParams.get('method') || 'card';
  const shipping = searchParams.get('shipping') || 'standard';
  const orderNumber = searchParams.get('orderNumber') || `#${Date.now()}`;

  const shippingCost = useMemo(() => {
    if (shipping === 'express') return 7200;
    if (shipping === 'standard') return 3500;
    return 0;
  }, [shipping]);

  const total = subtotal + shippingCost;

  const handleConfirm = async () => {
    setIsProcessing(true);
    setError(null);

    const result = await createOrder({
      paymentMethod: method,
      shippingMethod: shipping,
    });

    if (result?.orderId) {
      window.location.href = `/orden-confirmada?id=${result.orderId}`;
      return;
    }

    setError(createOrderError || 'No se pudo procesar el pedido. Revisa tus datos y vuelve a intentar.');
    setIsProcessing(false);
  };

  return (
    <main className="min-h-screen px-4 py-8 text-brand-text sm:px-6 lg:px-10">
      <div className="mx-auto max-w-[1400px]">
        <header className="mb-8 flex flex-col gap-3 text-center sm:text-left">
          <p className="text-sm uppercase tracking-[0.35em] text-brand-silver/70">RAW VIBE</p>
          <h1 className="text-3xl font-semibold tracking-tight text-white sm:text-4xl">Confirma tu Pedido</h1>
          <p className="max-w-2xl text-sm text-brand-silver/80 sm:text-base">Revisa los detalles y completa el pago</p>
        </header>

        {error && (
          <div className="mb-6 rounded-[1.25rem] border border-red-500/50 bg-red-500/10 p-4">
            <p className="text-sm text-red-400">{error}</p>
          </div>
        )}

        <div className="grid gap-6 xl:grid-cols-[1.45fr_1fr]">
          <section className="order-2 space-y-6 xl:order-1">
            <div className="rounded-[1.5rem] border border-brand-graphite bg-brand-surface/95 p-6 shadow-glow">
              <div className="mb-5">
                <p className="text-sm uppercase tracking-[0.35em] text-brand-silver/70">Método de Pago</p>
                <h2 className="mt-3 text-2xl font-semibold text-white">
                  {method === 'bank_transfer' ? 'Transferencia Bancaria' : 'Tarjeta de Pago'}
                </h2>
              </div>

              <Suspense fallback={<div className="text-brand-silver/60">Cargando detalles de pago...</div>}>
                {method === 'bank_transfer' ? (
                  <BankTransferPayment
                    orderNumber={orderNumber}
                    total={total}
                    onConfirm={handleConfirm}
                    isProcessing={isProcessing}
                  />
                ) : (
                  <CardPayment orderNumber={orderNumber} total={total} onConfirm={handleConfirm} />
                )}
              </Suspense>

              {isProcessing && (
                <div className="mt-4 text-center text-sm text-brand-silver/60">Procesando pedido...</div>
              )}
            </div>

            <Link
              href="/pagos-envios"
              className="inline-flex items-center justify-center rounded-[1.25rem] border border-brand-graphite px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-brand-silver/80 transition hover:border-brand-accent hover:text-brand-accent"
            >
              ← Volver a Métodos de Pago
            </Link>
          </section>

          <aside className="order-1 xl:order-2">
            <div className="sticky top-6 space-y-6">
              <div className="rounded-[1.5rem] border border-brand-graphite bg-brand-surface/95 p-6 shadow-glow">
                <div className="mb-5">
                  <p className="text-sm uppercase tracking-[0.35em] text-brand-silver/70">Resumen</p>
                  <h2 className="mt-3 text-2xl font-semibold text-white">Tu Pedido</h2>
                </div>

                <OrderSummary
                  products={products}
                  subtotal={subtotal}
                  shippingCost={shippingCost}
                  discount={0}
                  total={total}
                  selectedShipping={shipping}
                />
              </div>
            </div>
          </aside>
        </div>
      </div>
    </main>
  );
}

export default function ConfirmationPage() {
  return (
    <Suspense fallback={<div className="text-center text-white">Cargando...</div>}>
      <ConfirmationContent />
    </Suspense>
  );
}
