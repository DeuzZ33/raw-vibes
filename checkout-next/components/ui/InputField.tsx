'use client';

type Props = {
  id: string;
  label: string;
  type: string;
  placeholder: string;
};

export default function InputField({ id, label, type, placeholder }: Props) {
  return (
    <label className="block text-sm leading-6 text-brand-silver/80">
      <span className="mb-2 block font-medium text-white">{label}</span>
      <input
        id={id}
        name={id}
        type={type}
        placeholder={placeholder}
        className="w-full rounded-2xl border border-brand-graphite bg-brand-black/80 px-4 py-3 text-sm text-white outline-none transition duration-300 placeholder:text-brand-silver/50 focus:border-brand-accent focus:ring-2 focus:ring-brand-accent/15"
      />
    </label>
  );
}
