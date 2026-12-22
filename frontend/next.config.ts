import type { NextConfig } from "next";

// Where the Symfony API runs. Override with API_URL in .env.local if needed.
const apiUrl = process.env.API_URL ?? "http://127.0.0.1:8000";

const nextConfig: NextConfig = {
  // The browser calls /api/... on the Next.js server, which forwards to Symfony.
  // Same origin for the browser, so no CORS setup is needed on the backend.
  async rewrites() {
    return [
      {
        source: "/api/:path*",
        destination: `${apiUrl}/api/:path*`,
      },
    ];
  },
};

export default nextConfig;
