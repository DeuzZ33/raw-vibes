'use client';

import { useState } from 'react';

export interface CreateOrderParams {
  billing?: Record<string, any>;
  shipping?: Record<string, any>;
  paymentMethod: string;
  shippingMethod: string;
}

export interface OrderResponse {
  orderId: number;
  orderKey: string;
  orderNumber: string;
  total: number;
}

export function useCreateOrder() {
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const createOrder = async (params: CreateOrderParams): Promise<OrderResponse | null> => {
    setLoading(true);
    setError(null);

    try {
      const win = window as any;
      const ajaxUrl = win.rawVibes?.ajaxUrl || '/wp-admin/admin-ajax.php';

      const response = await fetch(`${ajaxUrl}?action=raw_apparel_create_order_from_cart`, {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
          paymentMethod: params.paymentMethod,
          shippingMethod: params.shippingMethod,
          billing: JSON.stringify(params.billing || {}),
          shipping: JSON.stringify(params.shipping || {}),
        }),
      });

      const result = await response.json();

      if (!result.success) {
        setError(result.data?.message || 'Error al crear la orden');
        return null;
      }

      return result.data as OrderResponse;
    } catch (err: any) {
      const message = err?.message || 'Error de conexión al crear la orden';
      setError(message);
      return null;
    } finally {
      setLoading(false);
    }
  };

  return { createOrder, loading, error };
}
