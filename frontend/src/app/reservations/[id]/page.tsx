"use client";

import Link from "next/link";
import { useParams, useRouter } from "next/navigation";
import { useEffect, useState } from "react";
import { StatusBadge } from "@/components/StatusBadge";
import { formatDate, reservationsApi, type Reservation } from "@/lib/reservations";

export default function ReservationPage() {
  const id = Number(useParams<{ id: string }>().id);
  const router = useRouter();
  const [reservation, setReservation] = useState<Reservation | null>(null);
  const [error, setError] = useState<string | null>(null);
  const [busy, setBusy] = useState(false);

  useEffect(() => {
    reservationsApi
      .get(id)
      .then(setReservation)
      .catch((e: Error) => setError(e.message));
  }, [id]);

  async function run(action: () => Promise<Reservation | void>) {
    setBusy(true);
    setError(null);
    try {
      const updated = await action();
      if (updated) setReservation(updated);
    } catch (e) {
      setError((e as Error).message);
    } finally {
      setBusy(false);
    }
  }

  async function remove() {
    if (!confirm("Delete this reservation? This can't be undone.")) return;
    await run(async () => {
      await reservationsApi.remove(id);
      router.push("/reservations");
    });
  }

  if (!reservation) {
    return error ? (
      <div className="space-y-4">
        <p className="text-sm text-red-600 dark:text-red-400">{error}</p>
        <Link href="/reservations" className="text-sm text-blue-600 hover:underline dark:text-blue-400">
          ← All reservations
        </Link>
      </div>
    ) : (
      <p className="text-sm text-neutral-500">Loading…</p>
    );
  }

  // Mirrors the backend rules, which still enforce them.
  const canConfirm = reservation.status === "pending";
  const canChange = reservation.status !== "cancelled";

  return (
    <div className="max-w-xl space-y-6">
      <Link href="/reservations" className="text-sm text-neutral-500 hover:underline">
        ← All reservations
      </Link>

      <div className="flex items-center gap-3">
        <h1 className="text-2xl font-semibold">{reservation.customerName}</h1>
        <StatusBadge status={reservation.status} />
      </div>

      {error && (
        <p role="alert" className="rounded-md bg-red-50 px-3 py-2 text-sm text-red-700 dark:bg-red-950/50 dark:text-red-300">
          {error}
        </p>
      )}

      <dl className="grid grid-cols-[8rem_1fr] gap-y-3 rounded-lg border border-neutral-200 p-5 text-sm dark:border-neutral-800">
        <dt className="text-neutral-500">Email</dt>
        <dd>{reservation.email}</dd>
        <dt className="text-neutral-500">Room</dt>
        <dd>{reservation.roomNumber || "Unknown"}</dd>
        <dt className="text-neutral-500">Check-in</dt>
        <dd>{formatDate(reservation.checkIn)}</dd>
        <dt className="text-neutral-500">Check-out</dt>
        <dd>{formatDate(reservation.checkOut)}</dd>
        <dt className="text-neutral-500">Nights</dt>
        <dd>{reservation.nights}</dd>
      </dl>

      <div className="flex flex-wrap gap-3">
        {canChange && (
          <Link
            href={`/reservations/${id}/edit`}
            className="rounded-md border border-neutral-300 px-4 py-2 text-sm font-medium hover:bg-neutral-50 dark:border-neutral-700 dark:hover:bg-neutral-900"
          >
            Edit
          </Link>
        )}
        {canConfirm && (
          <button
            onClick={() => run(() => reservationsApi.confirm(id))}
            disabled={busy}
            className="rounded-md bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700 disabled:opacity-60"
          >
            Confirm
          </button>
        )}
        {canChange && (
          <button
            onClick={() => run(() => reservationsApi.cancel(id))}
            disabled={busy}
            className="rounded-md border border-amber-500 px-4 py-2 text-sm font-medium text-amber-700 hover:bg-amber-50 disabled:opacity-60 dark:text-amber-400 dark:hover:bg-amber-950/40"
          >
            Cancel reservation
          </button>
        )}
        <button
          onClick={remove}
          disabled={busy}
          className="ml-auto rounded-md px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50 disabled:opacity-60 dark:text-red-400 dark:hover:bg-red-950/40"
        >
          Delete
        </button>
      </div>
    </div>
  );
}
