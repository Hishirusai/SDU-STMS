import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/unit-director/dashboard.css',
                'resources/css/unit-director/directories.css',
                'resources/css/unit-director/find-staff-competency.css',
                'resources/css/unit-director/partners.css',
                'resources/css/unit-director/trainings.css',
                'resources/css/office-head/dashboard.css',
                'resources/css/office-head/directories.css',
                'resources/css/office-head/partners.css',
                'resources/css/office-head/staff-competencies.css',
                'resources/css/office-head/trainings.css',
                'resources/css/staff/dashboard.css',
                'resources/css/staff/my-trainings.css',
                'resources/js/app.js',
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
