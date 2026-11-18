import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                serif: ['"Playfair Display"', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                brand: {
                    DEFAULT: '#1D63ED',
                    hover: '#1552CC',
                    soft: '#EEF4FF',
                    ink: '#FFFFFF',
                },
                canvas: 'var(--color-canvas)',
                surface: 'var(--color-surface)',
                raised: 'var(--color-raised)',
                line: 'var(--color-line)',
                ink: 'var(--color-ink)',
                muted: 'var(--color-muted)',
                status: {
                    confirmed: '#1D63ED',
                    checked: '#F59E0B',
                    completed: '#10B981',
                    noshow: '#EF4444',
                    cancelled: '#64748B',
                },
            },
            boxShadow: {
                soft: '0 10px 30px -10px rgba(15, 23, 42, 0.08)',
                float: '0 20px 45px -15px rgba(29, 99, 237, 0.14)',
            },
        },
    },
    plugins: [],
};
