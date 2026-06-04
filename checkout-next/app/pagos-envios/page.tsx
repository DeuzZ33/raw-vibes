'use client';

import { useEffect, useMemo, useState } from 'react';
import Link from 'next/link';
import { useRouter } from 'next/navigation';
import PaymentMethods from '../../components/checkout/PaymentMethods';
import PaymentTransferSection from '../../components/checkout/PaymentTransferSection';
import ShippingMethods from '../../components/checkout/ShippingMethods';
import OrderSummary from '../../components/checkout/OrderSummary';
import { useCartData } from '../../components/checkout/useCartData';
import { usePaymentMethods } from '../../components/checkout/usePaymentMethods';

const shippingOptions = [
  {
    id: 'standard',
    title: 'Envío estándar',
    description: 'Entrega 4-6 días hábiles',
    price: 'CLP $3.500',
  },
  {
    id: 'express',
    title: 'Envío express',
    description: 'Entrega 1-2 días hábiles',
    price: 'CLP $7.200',
  },
  {
    id: 'pickup',
    title: 'Retiro en tienda',
    description: 'Recoge en tienda según horario',
    price: 'Gratis',
  },
];

export default function PaymentShippingPage() {
  const router = useRouter();
  const { items: products, subtotal: cartSubtotal } = useCartData();
  const { methods: paymentOptions, loading: paymentLoading } = usePaymentMethods();
  const [selectedShipping, setSelectedShipping] = useState(shippingOptions[0].id);
  const [selectedPayment, setSelectedPayment] = useState<string | null>(null);

  const subtotal = cartSubtotal;

  useEffect(() => {
    if (typeof window === 'undefined') return;

    const rawCustomer = window.sessionStorage.getItem('rawCheckoutCustomerData');
    if (!rawCustomer) {
      router.replace('/');
      return;
    }

    const storedShipping = window.sessionStorage.getItem('rawCheckoutShippingMethod');
    if (storedShipping && shippingOptions.some((option) => option.id === storedShipping)) {
      setSelectedShipping(storedShipping);
    }

    const storedPayment = window.sessionStorage.getItem('rawCheckoutPaymentMethod');
    if (storedPayment && paymentOptions.some((option) => option.id === storedPayment)) {
      setSelectedPayment(storedPayment);
    }
  }, [paymentOptions, router]);

  useEffect(() => {
    if (typeof window === 'undefined') return;
    window.sessionStorage.setItem('rawCheckoutShippingMethod', selectedShipping);
  }, [selectedShipping]);

  useEffect(() => {
    if (typeof window === 'undefined' || !selectedPayment) return;
    window.sessionStorage.setItem('rawCheckoutPaymentMethod', selectedPayment);
  }, [selectedPayment]);

  const shippingCost = useMemo(() => {
    if (selectedShipping === 'express') return 7200;
    if (selectedShipping === 'standard') return 3500;
    return 0;
  }, [selectedShipping]);

  const discount = 0;
  const total = subtotal + shippingCost - discount;

  const handleContinuePayment = () => {
    if (!selectedPayment) {
      alert('Por favor selecciona un método de pago');
      return;
    }

    const orderNumber = `#${Date.now()}`;
    const methodId = paymentOptions.find((m) => m.id === selectedPayment)?.id || 'card';

    router.push(
      `/confirmacion-pago?method=${methodId}&shipping=${selectedShipping}&orderNumber=${encodeURIComponent(orderNumber)}`
    );
  };

  return (
    <main className="min-h-screen px-4 py-8 text-brand-text sm:px-6 lg:px-10">
      <div className="mx-auto max-w-[1400px]">
        <header className="mb-8 flex flex-col gap-3 text-center sm:text-left">
          <p className="text-sm uppercase tracking-[0.35em] text-brand-silver/70">RAW VIBE</p>
          <h1 className="text-3xl font-semibold tracking-tight text-white sm:text-4xl">
            Pagos y envíos
          </h1>
          <p className="max-w-2xl text-sm text-brand-silver/80 sm:text-base">
            Confirma tus datos de entrega y elige la forma de pago antes de finalizar.
          </p>
        </header>

        <div className="grid gap-6 xl:grid-cols-[1.25fr_0.9fr]">
          <section className="space-y-6">
            <div className="rounded-[1.5rem] border border-brand-graphite bg-brand-surface/95 p-6 shadow-glow">
              <div className="mb-5">
                <p className="text-sm uppercase tracking-[0.35em] text-brand-silver/70">Revisa tu envío</p>
                <h2 className="mt-3 text-2xl font-semibold text-white">Métodos de envío</h2>
              </div>
              <ShippingMethods
                options={shippingOptions}
                selected={selectedShipping}
                onSelect={setSelectedShipping}
              />
            </div>

            <div className="rounded-[1.5rem] border border-brand-graphite bg-brand-surface/95 p-6 shadow-glow">
              <div className="mb-5">
                <p className="text-sm uppercase tracking-[0.35em] text-brand-silver/70">Revisa tu pago</p>
                <h2 className="mt-3 text-2xl font-semibold text-white">Métodos de pago</h2>
              </div>
              {paymentLoading ? (
                <div className="text-center text-brand-silver/60">Cargando opciones de pago...</div>
              ) : paymentOptions.length > 0 ? (
                <>
                  <PaymentMethods
                    options={paymentOptions}
                    selected={selectedPayment || ''}
                    onSelect={setSelectedPayment}
                  />

                  {selectedPayment === 'bank_transfer' && (
                    <div className="mt-6">
                      <PaymentTransferSection
                        orderNumber={`#${Date.now()}`}
                        total={subtotal + (selectedShipping === 'express' ? 7200 : selectedShipping === 'standard' ? 3500 : 0)}
                      />
                    </div>
                  )}
                </>
              ) : (
                <div className="text-center text-brand-silver/60">No hay métodos de pago disponibles</div>
              )}
            </div>
          </section>

          <aside>
            <div className="sticky top-6 space-y-6">
              <div className="rounded-[1.5rem] border border-brand-graphite bg-brand-surface/95 p-6 shadow-glow">
                <div className="mb-5">
                  <p className="text-sm uppercase tracking-[0.35em] text-brand-silver/70">Resumen</p>
                  <h2 className="mt-3 text-2xl font-semibold text-white">Tu pedido</h2>
                </div>

                <OrderSummary
                  products={products}
                  subtotal={subtotal}
                  shippingCost={shippingCost}
                  discount={discount}
                  total={total}
                  selectedShipping={selectedShipping}
                />

                <button
                  onClick={handleContinuePayment}
                  disabled={!selectedPayment || paymentLoading}
                  className="mt-6 w-full rounded-[1.25rem] bg-gradient-to-r from-brand-accentDark via-brand-accent to-brand-accentDark px-6 py-4 text-sm font-semibold uppercase tracking-[0.2em] text-white shadow-glow transition-transform duration-300 hover:-translate-y-0.5 hover:shadow-[0_20px_50px_rgba(193,18,31,0.3)] disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  Finalizar Compra
                </button>

                <Link
                  href="/"
                  className="mt-3 inline-flex w-full justify-center rounded-[1.25rem] border border-brand-graphite px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-brand-silver/80 transition hover:border-brand-accent hover:text-brand-accent"
                >
                  Volver al checkout
                </Link>
              </div>
            </div>
          </aside>
        </div>
      </div>
    </main>
  );
}
