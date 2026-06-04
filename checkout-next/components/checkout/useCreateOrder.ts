'use client';

import { useState } from 'react';

export interface CreateOrderParams {
  paymentMethod: string;
  shippingMethod: string;
}

export interface OrderResponse {
  orderId: number;
  orderKey: string;
  orderNumber: string;
  total: number;
}

type CustomerData = {
  firstName: string;
  lastName: string;
  email: string;
  phone: string;
  region: string;
  commune: string;
  street: string;
  number: string;
  suite: string;
  postal: string;
};

function isValidCustomerData(value: any): value is CustomerData {
  if (!value || typeof value !== 'object') return false;
  const requiredKeys: Array<keyof CustomerData> = [
    'firstName',
    'lastName',
    'email',
    'phone',
    'region',
    'commune',
    'street',
    'number',
    'suite',
    'postal',
  ];

  for (const key of requiredKeys) {
    if (typeof value[key] !== 'string') return false;
    if (key !== 'suite' && value[key].trim() === '') return false;
  }

  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.email);
}

function getCustomerDataFromStorage(): CustomerData | null {
  if (typeof window === 'undefined') return null;
  const raw = window.sessionStorage.getItem('rawCheckoutCustomerData');
  if (!raw) return null;

  try {
    const parsed = JSON.parse(raw);
    if (!isValidCustomerData(parsed)) return null;
    return parsed;
  } catch {
    return null;
  }
}

function mapCustomerDataToAddress(customer: CustomerData) {
  return {
    firstName: customer.firstName,
    lastName: customer.lastName,
    email: customer.email,
    phone: customer.phone,
    address: customer.street,
    addressExtra: customer.suite,
    city: customer.commune,
    state: customer.region,
    postcode: customer.postal,
  };
}

const ORDER_REQUEST_TOKEN_KEY = 'rawCheckoutOrderRequestToken';

function getOrCreateOrderRequestToken(): string {
  if (typeof window === 'undefined') return '';
  const existing = window.sessionStorage.getItem(ORDER_REQUEST_TOKEN_KEY);
  if (existing) return existing;

  const token =
    typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function'
      ? crypto.randomUUID()
      : `raw-${Date.now()}-${Math.random().toString(36).slice(2)}`;

  window.sessionStorage.setItem(ORDER_REQUEST_TOKEN_KEY, token);
  return token;
}

export function useCreateOrder() {
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const createOrder = async (params: CreateOrderParams): Promise<OrderResponse | null> => {
    setLoading(true);
    setError(null);

    try {
      const customerData = getCustomerDataFromStorage();
      if (!customerData) {
        setError('No se encontraron los datos del cliente. Completa el formulario de envío.');
        return null;
      }

      const billing = mapCustomerDataToAddress(customerData);
      const shipping = mapCustomerDataToAddress(customerData);
      const rawVibes = (window as any).rawVibes as {
        ajaxUrl?: string;
        createOrderNonce?: string;
        nonce?: string;
      } | undefined;
      const nonce = rawVibes?.createOrderNonce || rawVibes?.nonce || '';

      if (!nonce) {
        setError('Token de seguridad no disponible. Recarga la página e inténtalo de nuevo.');
        return null;
      }

      const requestToken = getOrCreateOrderRequestToken();
      const ajaxUrl = rawVibes?.ajaxUrl || '/wp-admin/admin-ajax.php';
      const response = await fetch(`${ajaxUrl}?action=raw_apparel_create_order_from_cart`, {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
          paymentMethod: params.paymentMethod,
          shippingMethod: params.shippingMethod,
          billing: JSON.stringify(billing),
          shipping: JSON.stringify(shipping),
          nonce,
          requestToken,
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
