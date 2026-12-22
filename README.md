# simple_reservation
Simple Reservation system as a case study using symfony and next.js

## Structure

```
backend/    Symfony 8 JSON API (PHP 8.4+, PostgreSQL, Doctrine)
frontend/   Next.js 16 + React 19 screens for the reservations CRUD
```

## Running the backend

```bash
cd backend
composer install
# put your real DATABASE_URL in backend/.env.local (and .env.test.local for tests)
php bin/console doctrine:migrations:migrate
symfony serve -d          # API on http://127.0.0.1:8000/api/reservations
php bin/phpunit           # tests
```

## Running the frontend

Start the backend first (see above), then:

```bash
cd frontend
npm install
npm run dev               # http://localhost:3000
```

The Next.js server forwards `/api/*` to the Symfony API on `http://127.0.0.1:8000`
(set `API_URL` in `frontend/.env.local` to change it), so no CORS setup is needed.
