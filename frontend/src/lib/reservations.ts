export type ReservationStatus = "pending" | "confirmed" | "cancelled";

export type Reservation = {
  id: number;
  customerName: string;
  email: string;
  checkIn: string; // YYYY-MM-DD
  checkOut: string; // YYYY-MM-DD
  nights: number;
  roomNumber: number;
  status: ReservationStatus;
  createdAt: string;
};

export type ReservationInput = {
  customerName: string;
  email: string;
  checkIn: string;
  checkOut: string;
  roomNumber: number;
};

/** Error returned by the API, with per-field messages for validation errors (422). */
export class ApiError extends Error {
  constructor(
    message: string,
    public readonly status: number,
    public readonly fieldErrors: Record<string, string> = {},
  ) {
    super(message);
  }
}

type Problem = {
  title?: string;
  detail?: string;
  violations?: { propertyPath: string; title: string }[];
};

async function request<T>(path: string, init?: RequestInit): Promise<T> {
  const response = await fetch(`/api/reservations${path}`, {
    ...init,
    headers: {
      Accept: "application/json",
      ...(init?.body ? { "Content-Type": "application/json" } : {}),
    },
  });

  if (!response.ok) {
    const problem: Problem = await response.json().catch(() => ({}));
    const fieldErrors = Object.fromEntries(
      (problem.violations ?? []).map((v) => [v.propertyPath, v.title]),
    );
    const message =
      response.status === 422 && problem.violations?.length
        ? "Please fix the highlighted fields."
        : (problem.detail ?? problem.title ?? `Request failed (${response.status})`);

    throw new ApiError(message, response.status, fieldErrors);
  }

  return response.status === 204 ? (undefined as T) : response.json();
}

export const reservationsApi = {
  list: () => request<Reservation[]>(""),
  get: (id: number) => request<Reservation>(`/${id}`),
  create: (input: ReservationInput) =>
    request<Reservation>("", { method: "POST", body: JSON.stringify(input) }),
  update: (id: number, input: Omit<ReservationInput, "roomNumber">) =>
    request<Reservation>(`/${id}`, { method: "PUT", body: JSON.stringify(input) }),
  confirm: (id: number) => request<Reservation>(`/${id}/confirm`, { method: "POST" }),
  cancel: (id: number) => request<Reservation>(`/${id}/cancel`, { method: "POST" }),
  remove: (id: number) => request<void>(`/${id}`, { method: "DELETE" }),
};

/** "2026-12-01" → "Dec 1, 2026", read as a calendar date (no timezone shift). */
export function formatDate(date: string): string {
  const [year, month, day] = date.split("-").map(Number);
  return new Date(year, month - 1, day).toLocaleDateString("en-US", { dateStyle: "medium" });
}
