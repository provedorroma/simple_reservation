"use client";

import Link from "next/link";
import { useParams, useRouter } from "next/navigation";
import { useEffect, useState } from "react";
import { ReservationForm } from "@/components/ReservationForm";
import { reservationsApi, type Reservation } from "@/lib/reservations";

export default function EditReservationPage() {
  const id = Number(useParams<{ id: string }>().id);
  const router = useRouter();
  const [reservation, setReservation] = useState<Reservation | null>(null);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    reservationsApi
      .get(id)
      .then(setReservation)
      .catch((e: Error) => setError(e.message));
  }, [id]);

  return (
    <div className="max-w-xl space-y-6">
      <Link href={`/reservations/${id}`} className="text-sm text-neutral-500 hover:underline">
        ← Back to reservation
      </Link>
      <h1 className="text-2xl font-semibold">Edit reservation</h1>

      {error && <p className="text-sm text-red-600 dark:text-red-400">{error}</p>}
      {!error && !reservation && <p className="text-sm text-neutral-500">Loading…</p>}

      {reservation && (
        <ReservationForm
          initial={reservation}
          roomEditable={false}
          submitLabel="Save changes"
          onSubmit={async ({ customerName, email, checkIn, checkOut }) => {
            await reservationsApi.update(id, { customerName, email, checkIn, checkOut });
            router.push(`/reservations/${id}`);
          }}
        />
      )}
    </div>
  );
}
