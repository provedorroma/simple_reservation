"use client";

import Link from "next/link";
import { useEffect, useState } from "react";
import { StatusBadge } from "@/components/StatusBadge";
import { formatDate, reservationsApi, type Reservation } from "@/lib/reservations";

export default function ReservationsPage() {
  const [reservations, setReservations] = useState<Reservation[] | null>(null);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    reservationsApi
      .list()
      .then(setReservations)
      .catch((e: Error) => setError(e.message));
  }, []);

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <h1 className="text-2xl font-semibold">Reservations</h1>
        <Link
          href="/reservations/new"
          className="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
        >
          New reservation
        </Link>
      </div>

      {error && <p className="text-sm text-red-600 dark:text-red-400">{error}</p>}
      {!error && reservations === null && <p className="text-sm text-neutral-500">Loading…</p>}
      {reservations?.length === 0 && <p className="text-sm text-neutral-500">No reservations yet.</p>}

      {reservations && reservations.length > 0 && (
        <div className="overflow-x-auto rounded-lg border border-neutral-200 dark:border-neutral-800">
          <table className="w-full text-left text-sm">
            <thead className="bg-neutral-50 text-neutral-600 dark:bg-neutral-900 dark:text-neutral-400">
              <tr>
                <th className="px-4 py-3 font-medium">Guest</th>
                <th className="px-4 py-3 font-medium">Room</th>
                <th className="px-4 py-3 font-medium">Stay</th>
                <th className="px-4 py-3 font-medium">Status</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-neutral-200 dark:divide-neutral-800">
              {reservations.map((r) => (
                <tr key={r.id} className="hover:bg-neutral-50 dark:hover:bg-neutral-900/60">
                  <td className="px-4 py-3">
                    <Link href={`/reservations/${r.id}`} className="font-medium text-blue-600 hover:underline dark:text-blue-400">
                      {r.customerName}
                    </Link>
                    <div className="text-neutral-500">{r.email}</div>
                  </td>
                  <td className="px-4 py-3">{r.roomNumber || "—"}</td>
                  <td className="px-4 py-3 whitespace-nowrap">
                    {formatDate(r.checkIn)} → {formatDate(r.checkOut)}
                    <div className="text-neutral-500">
                      {r.nights} night{r.nights === 1 ? "" : "s"}
                    </div>
                  </td>
                  <td className="px-4 py-3">
                    <StatusBadge status={r.status} />
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}
    </div>
  );
}
