'use client';

import { useEffect, useState } from 'react';

export type PaymentMethod = {
  id: string;
  title: string;
  subtitle: string;
  enabled: boolean;
};

export function usePaymentMethods() {
  const [methods, setMethods] = useState<PaymentMethod[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const win = window as any;
    const ajaxUrl = win.rawVibes?.ajaxUrl || '/wp-admin/admin-ajax.php';

    fetch(`${ajaxUrl}?action=raw_apparel_get_payment_methods`, {
      credentials: 'same-origin',
    })
      .then((response) => response.json())
      .then((result) => {
        if (result?.success && Array.isArray(result.data)) {
          setMethods(result.data);
        }
      })
      .catch(() => {
        // Fallback to common payment options
        setMethods([
          {
            id: 'bank_transfer',
            title: 'Transferencia Bancaria',
            subtitle: 'Paga mediante transferencia manual.',
            enabled: true,
          },
          {
            id: 'card',
            title: 'Tarjeta de Débito o Crédito',
            subtitle: 'Serás redirigido a completar el pago de forma segura.',
            enabled: true,
          },
        ]);
      })
      .finally(() => {
        setLoading(false);
      });
  }, []);

  return { methods, loading };
}
