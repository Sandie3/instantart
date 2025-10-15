import { defineConfig, loadEnv } from 'vite';
import tailwindcss from '@tailwindcss/vite';
import laravel from 'laravel-vite-plugin';
import { glob } from 'glob';

function GetFilesArray(query) {
  return glob.sync(query);
}

const CustomJsFiles = GetFilesArray('resources/js/*.js');
const CustomCssFiles = GetFilesArray('resources/css/!(_)*.css');
const CustomScssFiles = GetFilesArray('resources/scss/!(_)*.scss');

export default defineConfig(({ command, mode }) => {
	const env = loadEnv(mode, process.cwd(), '');
	return {
		server: {
      host: true,
			port: 5173,
      strictPort: true,
      hmr: {
        host: env.TRAEFIK_DOMAIN,
        clientPort: 443,
        protocol: 'wss'
      },
			cors: {
        origin: /https?:\/\/([A-Za-z0-9\-\.]+)?(.+\.test)(?::\d+)?$/,
      },
      watch: {
        usePolling: true
      }
    },
		plugins: [
			laravel({
					input: [
						'resources/css/app.css',
						'resources/js/app.js',
						...CustomJsFiles,
						...CustomCssFiles,
						...CustomScssFiles
					],
					refresh: true,
			}),
			tailwindcss(),
		],
	}
});
