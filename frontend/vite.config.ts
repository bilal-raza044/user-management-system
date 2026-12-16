import react from '@vitejs/plugin-react';
import { defineConfig } from 'vite';

export default defineConfig({
  plugins: [react()],
  // The API only accepts this origin (app/Config/Cors.php), so never fall back to another port.
  server: { port: 3000, strictPort: true },
});