'use client';

import { useEffect, useState } from 'react';

export type ProductItem = {
  id: string;
  name: string;
  size: string;
  quantity: number;
  price: number;
  image: string;
};

export type CartData = {
  items: ProductItem[];
  subtotal: number;
  shippingCost: number;
  discount: number;
  total: number;
};

const emptyCartData: CartData = {
  items: [],
  subtotal: 0,
  shippingCost: 0,
  discount: 0,
  total: 0,
};

function normalizeCartData(data: any): CartData {
  if (!data || !Array.isArray(data.items)) {
    return emptyCartData;
  }

  const items = data.items.map((item: any) => ({
    id: String(item.id ?? `${item.name}-${item.quantity}-${Math.random()}`),
    name: String(item.name ?? ''),
    size: String(item.size ?? ''),
    quantity: Number(item.quantity ?? 0),
    price: Number(item.price ?? 0),
    image: String(item.image ?? ''),
  }));

  return {
    items,
    subtotal: Number(data.subtotal ?? 0),
    shippingCost: Number(data.shippingCost ?? 0),
    discount: Number(data.discount ?? 0),
    total: Number(data.total ?? 0),
  };
}

export function useCartData() {
  const [cartData, setCartData] = useState<CartData>(emptyCartData);

  useEffect(() => {
    const win = window as any;
    const rawCartData = win.rawVibes?.cart;
    const ajaxUrl = win.rawVibes?.ajaxUrl || '/wp-admin/admin-ajax.php';

    if (rawCartData && Array.isArray(rawCartData.items)) {
      setCartData(normalizeCartData(rawCartData));
      return;
    }

    fetch(`${ajaxUrl}?action=raw_apparel_get_cart_data`, {
      credentials: 'same-origin',
    })
      .then((response) => response.json())
      .then((result) => {
        if (result?.success && result.data) {
          setCartData(normalizeCartData(result.data));
        }
      })
      .catch(() => {
        setCartData(emptyCartData);
      });
  }, []);

  return cartData;
}
