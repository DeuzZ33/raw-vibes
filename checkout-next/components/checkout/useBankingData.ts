'use client';

import { useEffect, useState } from 'react';

export type BankingData = {
  accountHolder: string;
  accountNumber: string;
  bankName: string;
  sortCode: string;
  iban: string;
  email: string;
};

export function useBankingData() {
  const [data, setData] = useState<BankingData | null>(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const win = window as any;
    const ajaxUrl = win.rawVibes?.ajaxUrl || '/wp-admin/admin-ajax.php';

    fetch(`${ajaxUrl}?action=raw_apparel_get_banking_data`, {
      credentials: 'same-origin',
    })
      .then((response) => response.json())
      .then((result) => {
        if (result?.success && result.data) {
          setData(result.data);
        }
      })
      .catch(() => {
        // Fallback
        setData(null);
      })
      .finally(() => {
        setLoading(false);
      });
  }, []);

  return { data, loading };
}
