"use client";

import { useState, type FormEvent } from "react";
import { ApiError, type ReservationInput } from "@/lib/reservations";

type Props = {
  initial?: Partial<ReservationInput>;
  /** The room can't be changed after booking (the API doesn't accept it on update). */
  roomEditable?: boolean;
  submitLabel: string;
  onSubmit: (input: ReservationInput) => Promise<void>;
};

const inputClass =
  "w-full rounded-md border border-neutral-300 bg-transparent px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 disabled:opacity-60 dark:border-neutral-700";

export function ReservationForm({ initial = {}, roomEditable = true, submitLabel, onSubmit }: Props) {
  const [values, setValues] = useState({
    customerName: initial.customerName ?? "",
    email: initial.email ?? "",
    checkIn: initial.checkIn ?? "",
    checkOut: initial.checkOut ?? "",
    roomNumber: initial.roomNumber?.toString() ?? "",
  });
  const [error, setError] = useState<string | null>(null);
  const [fieldErrors, setFieldErrors] = useState<Record<string, string>>({});
  const [submitting, setSubmitting] = useState(false);

  const set = (field: keyof typeof values) => (event: { target: { value: string } }) =>
    setValues((current) => ({ ...current, [field]: event.target.value }));

  async function handleSubmit(event: FormEvent) {
    event.preventDefault();
    setSubmitting(true);
    setError(null);
    setFieldErrors({});

    try {
      await onSubmit({ ...values, roomNumber: Number(values.roomNumber) });
    } catch (e) {
      if (e instanceof ApiError) {
        setError(e.message);
        setFieldErrors(e.fieldErrors);
      } else {
        setError("Could not reach the server. Is the API running?");
      }
      setSubmitting(false);
    }
  }

  return (
    <form onSubmit={handleSubmit} className="space-y-5">
      {error && (
        <p role="alert" className="rounded-md bg-red-50 px-3 py-2 text-sm text-red-700 dark:bg-red-950/50 dark:text-red-300">
          {error}
        </p>
      )}

      <Field label="Guest name" error={fieldErrors.customerName}>
        <input className={inputClass} value={values.customerName} onChange={set("customerName")} required maxLength={255} />
      </Field>

      <Field label="Email" error={fieldErrors.email}>
        <input type="email" className={inputClass} value={values.email} onChange={set("email")} required maxLength={255} />
      </Field>

      <div className="grid gap-5 sm:grid-cols-3">
        <Field label="Check-in" error={fieldErrors.checkIn}>
          <input type="date" className={inputClass} value={values.checkIn} onChange={set("checkIn")} required />
        </Field>
        <Field label="Check-out" error={fieldErrors.checkOut}>
          <input
            type="date"
            className={inputClass}
            value={values.checkOut}
            onChange={set("checkOut")}
            min={values.checkIn || undefined}
            required
          />
        </Field>
        <Field label="Room" error={fieldErrors.roomNumber}>
          <input
            type="number"
            min={1}
            className={inputClass}
            value={values.roomNumber}
            onChange={set("roomNumber")}
            disabled={!roomEditable}
            required
          />
        </Field>
      </div>

      <button
        type="submit"
        disabled={submitting}
        className="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-60"
      >
        {submitting ? "Saving…" : submitLabel}
      </button>
    </form>
  );
}

function Field({ label, error, children }: { label: string; error?: string; children: React.ReactNode }) {
  return (
    <label className="block space-y-1.5">
      <span className="text-sm font-medium">{label}</span>
      {children}
      {error && <span className="block text-sm text-red-600 dark:text-red-400">{error}</span>}
    </label>
  );
}
