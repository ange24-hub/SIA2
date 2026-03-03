import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
<<<<<<< HEAD
=======
<<<<<<< HEAD
=======
import tailwindcss from '@tailwindcss/vite';
>>>>>>> f42dd7813cec1f027599f7df1a64340a774ccc85
>>>>>>> 43ec1191ab91e5c6e2926b6d1b1e32923f3b744c

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
<<<<<<< HEAD
    ],
=======
<<<<<<< HEAD
    ],
=======
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
>>>>>>> f42dd7813cec1f027599f7df1a64340a774ccc85
>>>>>>> 43ec1191ab91e5c6e2926b6d1b1e32923f3b744c
});
