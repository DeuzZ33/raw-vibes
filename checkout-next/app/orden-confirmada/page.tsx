'use client';

import { Suspense } from 'react';
import { useSearchParams } from 'next/navigation';
import Link from 'next/link';

function OrderConfirmedContent() {
  const searchParams = useSearchParams();
  const orderId = searchParams.get('id');

  return (
    <main className="min-h-screen px-4 py-8 text-brand-text sm:px-6 lg:px-10">
      <div className="mx-auto max-w-2xl">
        <div className="rounded-[1.5rem] border border-brand-graphite bg-brand-surface/95 p-8 text-center shadow-glow">
          <div className="mb-6 flex justify-center">
            <div className="rounded-full bg-brand-accent/20 p-4">
              <svg className="h-16 w-16 text-brand-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  strokeWidth={2}
                  d="M5 13l4 4L19 7"
                />
              </svg>
            </div>
          </div>

          <h1 className="text-4xl font-semibold text-white">¡Pedido Confirmado!</h1>

          {orderId && (
            <p className="mt-4 text-brand-silver/80">
              Número de orden: <span className="font-mono text-brand-accent">#{orderId}</span>
            </p>
          )}

          <div className="mt-6 rounded-[1rem] border border-brand-graphite bg-brand-black/70 p-6">
            <p className="text-sm text-brand-silver/80">
              Hemos recibido tu pedido y estamos procesándolo. Recibirás un email de confirmación con los detalles del
              pedido.
            </p>

            {orderId && (
              <div className="mt-4 text-xs text-brand-silver/60">
                <p>Guarda tu número de pedido para futuras referencias.</p>
              </div>
            )}
          </div>

          <div className="mt-8 space-y-3">
            <Link
              href="/"
              className="inline-flex w-full justify-center rounded-[1.25rem] bg-gradient-to-r from-brand-accentDark via-brand-accent to-brand-accentDark px-6 py-4 text-sm font-semibold uppercase tracking-[0.2em] text-white shadow-glow transition-transform duration-300 hover:-translate-y-0.5"
            >
              Volver a la Tienda
            </Link>

            <Link
              href="/pagos-envios"
              className="inline-flex w-full justify-center rounded-[1.25rem] border border-brand-graphite px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-brand-silver/80 transition hover:border-brand-accent hover:text-brand-accent"
            >
              Crear Nuevo Pedido
            </Link>
          </div>
        </div>
      </div>
    </main>
  );
}

export default function OrderConfirmedPage() {
  return (
    <Suspense fallback={<div className="text-center text-white">Cargando...</div>}>
      <OrderConfirmedContent />
    </Suspense>
  );
}
