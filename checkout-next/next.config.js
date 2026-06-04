/** @type {import('next').NextConfig} */
const nextConfig = {
  reactStrictMode: true,
  // Export as static HTML with relative asset paths for integration into WordPress theme
  output: 'export',
  assetPrefix: './',
  outputFileTracingRoot: __dirname,
  typescript: {
    ignoreBuildErrors: true,
  },
};

module.exports = nextConfig;
