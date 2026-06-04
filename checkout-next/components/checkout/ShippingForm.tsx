'use client';

import InputField from '../ui/InputField';

const fields = [
  { id: 'firstName', label: 'Nombre', type: 'text', placeholder: 'Sofía' },
  { id: 'lastName', label: 'Apellido', type: 'text', placeholder: 'González' },
  { id: 'email', label: 'Correo electrónico', type: 'email', placeholder: 'sofia@correo.cl' },
  { id: 'phone', label: 'Teléfono', type: 'tel', placeholder: '+56 9 1234 5678' },
];

const addressFields = [
  { id: 'region', label: 'Región', type: 'text', placeholder: 'Región Metropolitana' },
  { id: 'commune', label: 'Comuna', type: 'text', placeholder: 'Providencia' },
  { id: 'street', label: 'Dirección', type: 'text', placeholder: 'Av. Providencia 1234' },
  { id: 'number', label: 'Número', type: 'text', placeholder: '456' },
  { id: 'suite', label: 'Departamento (opcional)', type: 'text', placeholder: 'Depto. 5B' },
  { id: 'postal', label: 'Código postal (opcional)', type: 'text', placeholder: '8320000' },
];

export default function ShippingForm() {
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
        {fields.map((field) => (
          <InputField
            key={field.id}
            id={field.id}
            label={field.label}
            type={field.type}
            placeholder={field.placeholder}
          />
        ))}
      </div>

      <div className="mt-6 grid gap-4 lg:grid-cols-2">
        {addressFields.map((field) => (
          <InputField
            key={field.id}
            id={field.id}
            label={field.label}
            type={field.type}
            placeholder={field.placeholder}
          />
        ))}
      </div>
    </section>
  );
}
