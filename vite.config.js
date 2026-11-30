import { defineConfig, loadEnv } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd(), '');
    const hmrHost = env.VITE_HMR_HOST;
    const hmrProtocol = env.VITE_HMR_PROTOCOL || 'wss';
    const hmrPort = Number(env.VITE_HMR_PORT || 443);

    const server = {
        port: 5174,
        cors: true,
        // CSP hanya mengizinkan port ini saat `npm run dev`.
        strictPort: true,
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    };

    // HMR lewat domain preview/proxy hanya aktif bila VITE_HMR_HOST diisi.
    if (hmrHost) {
        server.origin = `${hmrProtocol === 'wss' ? 'https' : 'http'}://${hmrHost}`;
        server.hmr = {
            host: hmrHost,
            protocol: hmrProtocol,
            clientPort: hmrPort,
        };
    }

    return {
        plugins: [
            laravel({
                input: ['resources/css/app.css', 'resources/js/app.js', 'resources/css/filament/admin/theme.css'],
                refresh: true,
            }),
            tailwindcss(),
        ],
        server,
    };
});
