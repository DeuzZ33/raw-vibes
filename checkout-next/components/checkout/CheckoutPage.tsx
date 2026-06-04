'use client';

import { useEffect, useMemo, useState } from 'react';
import { useRouter } from 'next/navigation';
import Link from 'next/link';
import ShippingForm, { CustomerData } from './ShippingForm';
import OrderSummary from './OrderSummary';
import PaymentMethods from './PaymentMethods';
import ShippingMethods from './ShippingMethods';
import { useCartData } from './useCartData';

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

const paymentOptions = [
  { id: 'credit', title: 'Tarjeta de crédito', subtitle: 'Visa, Mastercard y más' },
  { id: 'debit', title: 'Tarjeta de débito', subtitle: 'Pago directo desde tu banco' },
  { id: 'bank', title: 'Transferencia bancaria', subtitle: 'Datos bancarios para pago seguro' },
];

const initialCustomerData: CustomerData = {
  firstName: '',
  lastName: '',
  email: '',
  phone: '',
  region: '',
  commune: '',
  street: '',
  number: '',
  suite: '',
  postal: '',
};

export default function CheckoutPage() {
  const router = useRouter();
  const { items: products, subtotal: cartSubtotal } = useCartData();
  const [customerData, setCustomerData] = useState<CustomerData>(initialCustomerData);
  const [isCustomerDataValid, setIsCustomerDataValid] = useState(false);
  const [selectedShipping, setSelectedShipping] = useState(shippingOptions[0].id);
  const [selectedPayment, setSelectedPayment] = useState(paymentOptions[0].id);

  useEffect(() => {
    if (typeof window === 'undefined') return;

    const raw = window.sessionStorage.getItem('rawCheckoutCustomerData');
    if (raw) {
      try {
        const parsed = JSON.parse(raw) as CustomerData;
        setCustomerData(parsed);
      } catch {
        // ignore invalid session storage payload
      }
    }

    const storedShipping = window.sessionStorage.getItem('rawCheckoutShippingMethod');
    if (storedShipping && shippingOptions.some((option) => option.id === storedShipping)) {
      setSelectedShipping(storedShipping);
    }

    const storedPayment = window.sessionStorage.getItem('rawCheckoutPaymentMethod');
    if (storedPayment && paymentOptions.some((option) => option.id === storedPayment)) {
      setSelectedPayment(storedPayment);
    }
  }, []);

  const subtotal = cartSubtotal;

  const shippingCost = useMemo(() => {
    if (selectedShipping === 'express') return 7200;
    if (selectedShipping === 'standard') return 3500;
    return 0;
  }, [selectedShipping]);

  const discount = 0;
  const total = subtotal + shippingCost - discount;

  const saveShippingMethod = (method: string) => {
    setSelectedShipping(method);
    if (typeof window !== 'undefined') {
      window.sessionStorage.setItem('rawCheckoutShippingMethod', method);
    }
  };

  const savePaymentMethod = (method: string) => {
    setSelectedPayment(method);
    if (typeof window !== 'undefined') {
      window.sessionStorage.setItem('rawCheckoutPaymentMethod', method);
    }
  };

  const handleContinue = () => {
    if (!isCustomerDataValid) return;

    if (typeof window !== 'undefined') {
      window.sessionStorage.setItem('rawCheckoutCustomerData', JSON.stringify(customerData));
      window.sessionStorage.setItem('rawCheckoutShippingMethod', selectedShipping);
      window.sessionStorage.setItem('rawCheckoutPaymentMethod', selectedPayment);
    }

    router.push('/pagos-envios');
  };

  return (
    <main className="min-h-screen px-4 py-8 text-brand-text sm:px-6 lg:px-10">
      <div className="mx-auto max-w-[1400px]">
        <header className="mb-8 flex flex-col gap-3 text-center sm:text-left">
          <p className="text-sm uppercase tracking-[0.35em] text-brand-silver/70">RAW VIBE</p>
          <h1 className="text-3xl font-semibold tracking-tight text-white sm:text-4xl">
            Checkout premium
          </h1>
          <p className="max-w-2xl text-sm text-brand-silver/80 sm:text-base">
            Finaliza tu compra con una experiencia diseñada para una marca streetwear exclusiva.
          </p>
        </header>

        <div className="grid gap-6 xl:grid-cols-[1.45fr_1fr]">
          <section className="order-2 space-y-6 xl:order-1">
            <ShippingForm
              value={customerData}
              onChange={setCustomerData}
              onValidityChange={setIsCustomerDataValid}
            />
            <ShippingMethods
              options={shippingOptions}
              selected={selectedShipping}
              onSelect={saveShippingMethod}
            />
            <PaymentMethods
              options={paymentOptions}
              selected={selectedPayment}
              onSelect={savePaymentMethod}
            />
          </section>

          <aside className="order-1 xl:order-2">
            <div className="sticky top-6 space-y-6">
              <OrderSummary
                products={products}
                subtotal={subtotal}
                shippingCost={shippingCost}
                discount={discount}
                total={total}
                selectedShipping={selectedShipping}
              />
              <button
                onClick={handleContinue}
                disabled={!isCustomerDataValid}
                className={`inline-flex w-full justify-center rounded-[1.25rem] bg-gradient-to-r from-brand-accentDark via-brand-accent to-brand-accentDark px-6 py-4 text-base font-semibold uppercase tracking-[0.2em] text-white shadow-glow transition-transform duration-300 hover:-translate-y-0.5 hover:shadow-[0_20px_50px_rgba(193,18,31,0.3)] ${
                  !isCustomerDataValid ? 'opacity-50 cursor-not-allowed hover:shadow-glow hover:-translate-y-0' : ''
                }`}
              >
                Finalizar compra
              </button>

              <Link
                href="/"
                className="mt-3 inline-flex w-full justify-center rounded-[1.25rem] border border-brand-graphite px-6 py-3 text-sm font-semibold uppercase tracking-[0.2em] text-brand-silver/80 transition hover:border-brand-accent hover:text-brand-accent"
              >
                Volver al checkout
              </Link>
            </div>
          </aside>
        </div>
      </div>
    </main>
  );
}
