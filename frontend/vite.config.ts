import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

// https://vitejs.dev/config/
export default defineConfig({
  plugins: [react()],
  build: {
    outDir: '../public/build',
    emptyOutDir: true,
    manifest: true,
  },
  server: {
    host: 'localhost',
    port: 3000,
  },
})