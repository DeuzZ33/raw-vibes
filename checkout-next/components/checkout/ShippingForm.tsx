'use client';

import { useEffect, useState } from 'react';

export interface CustomerData {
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
}

type InputFieldConfig = {
  id: keyof CustomerData;
  label: string;
  type: string;
  placeholder: string;
  optional?: boolean;
};

const personalFields: InputFieldConfig[] = [
  { id: 'firstName', label: 'Nombre', type: 'text', placeholder: 'Sofía' },
  { id: 'lastName', label: 'Apellido', type: 'text', placeholder: 'González' },
  { id: 'email', label: 'Correo electrónico', type: 'email', placeholder: 'sofia@correo.cl' },
  { id: 'phone', label: 'Teléfono', type: 'tel', placeholder: '+56 9 1234 5678' },
];

const addressFields: InputFieldConfig[] = [
  { id: 'region', label: 'Región', type: 'text', placeholder: 'Región Metropolitana' },
  { id: 'commune', label: 'Comuna', type: 'text', placeholder: 'Providencia' },
  { id: 'street', label: 'Dirección', type: 'text', placeholder: 'Av. Providencia 1234' },
  { id: 'number', label: 'Número', type: 'text', placeholder: '456' },
  { id: 'suite', label: 'Departamento (opcional)', type: 'text', placeholder: 'Depto. 5B', optional: true },
  { id: 'postal', label: 'Código postal', type: 'text', placeholder: '8320000' },
];

type Props = {
  value: CustomerData;
  onChange: (value: CustomerData) => void;
  onValidityChange?: (valid: boolean) => void;
};

const requiredFields: Array<keyof CustomerData> = [
  'firstName',
  'lastName',
  'email',
  'phone',
  'region',
  'commune',
  'street',
  'number',
  'postal',
];

function isEmailValid(email: string) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

export default function ShippingForm({ value, onChange, onValidityChange }: Props) {
  const [touched, setTouched] = useState<Record<keyof CustomerData, boolean>>({
    firstName: false,
    lastName: false,
    email: false,
    phone: false,
    region: false,
    commune: false,
    street: false,
    number: false,
    suite: false,
    postal: false,
  });

  const isValid = requiredFields.every((field) => value[field].trim() !== '') && isEmailValid(value.email);

  useEffect(() => {
    onValidityChange?.(isValid);
  }, [isValid, onValidityChange]);

  const handleChange = (field: keyof CustomerData, nextValue: string) => {
    onChange({
      ...value,
      [field]: nextValue,
    });
  };

  const handleBlur = (field: keyof CustomerData) => {
    setTouched((prev) => ({
      ...prev,
      [field]: true,
    }));
  };

  const getFieldError = (field: InputFieldConfig) => {
    const fieldValue = value[field.id].trim();
    if (!touched[field.id]) return null;
    if (!field.optional && fieldValue === '') {
      return 'Este campo es obligatorio.';
    }
    if (field.id === 'email' && fieldValue !== '' && !isEmailValid(fieldValue)) {
      return 'Ingresa un correo válido.';
    }
    return null;
  };

  return (
    <section className="rounded-[1.5rem] border border-brand-graphite bg-brand-surface/95 p-6 shadow-glow">
      <div className="mb-6 flex items-center justify-between gap-4">
        <div>
          <p className="text-sm uppercase tracking-[0.35em] text-brand-silver/70">Datos de envío</p>
          <h2 className="mt-3 text-2xl font-semibold text-white">Información de envío</h2>
        </div>
        <span className="rounded-full border border-brand-graphite bg-brand-black px-3 py-1 text-xs uppercase tracking-[0.25em] text-brand-silver/80">
          Paso 1
        </span>
      </div>

      <div className="grid gap-4 lg:grid-cols-2">
        {personalFields.map((field) => {
          const error = getFieldError(field);
          return (
            <label key={field.id} className="block text-sm leading-6 text-brand-silver/80">
              <span className="mb-2 block font-medium text-white">{field.label}</span>
              <input
                id={field.id}
                name={field.id}
                type={field.type}
                placeholder={field.placeholder}
                value={value[field.id]}
                onChange={(event) => handleChange(field.id, event.target.value)}
                onBlur={() => handleBlur(field.id)}
                className="w-full rounded-2xl border border-brand-graphite bg-brand-black/80 px-4 py-3 text-sm text-white outline-none transition duration-300 placeholder:text-brand-silver/50 focus:border-brand-accent focus:ring-2 focus:ring-brand-accent/15"
              />
              {error && <p className="mt-2 text-xs text-red-400">{error}</p>}
            </label>
          );
        })}
      </div>

      <div className="mt-6 grid gap-4 lg:grid-cols-2">
        {addressFields.map((field) => {
          const error = getFieldError(field);
          return (
            <label key={field.id} className="block text-sm leading-6 text-brand-silver/80">
              <span className="mb-2 block font-medium text-white">{field.label}</span>
              <input
                id={field.id}
                name={field.id}
                type={field.type}
                placeholder={field.placeholder}
                value={value[field.id]}
                onChange={(event) => handleChange(field.id, event.target.value)}
                onBlur={() => handleBlur(field.id)}
                className="w-full rounded-2xl border border-brand-graphite bg-brand-black/80 px-4 py-3 text-sm text-white outline-none transition duration-300 placeholder:text-brand-silver/50 focus:border-brand-accent focus:ring-2 focus:ring-brand-accent/15"
              />
              {error && <p className="mt-2 text-xs text-red-400">{error}</p>}
            </label>
          );
        })}
      </div>
    </section>
  );
}
