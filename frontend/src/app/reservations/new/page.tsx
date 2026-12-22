"use client";

import Link from "next/link";
import { useRouter } from "next/navigation";
import { ReservationForm } from "@/components/ReservationForm";
import { reservationsApi } from "@/lib/reservations";

export default function NewReservationPage() {
  const router = useRouter();

  return (
    <div className="max-w-xl space-y-6">
      <Link href="/reservations" className="text-sm text-neutral-500 hover:underline">
        ← All reservations
      </Link>
      <h1 className="text-2xl font-semibold">New reservation</h1>
      <ReservationForm
        submitLabel="Create reservation"
        onSubmit={async (input) => {
          const reservation = await reservationsApi.create(input);
          router.push(`/reservations/${reservation.id}`);
        }}
      />
    </div>
  );
}
