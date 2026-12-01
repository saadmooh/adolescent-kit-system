/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Cairo', 'Tajawal', 'sans-serif'],
            },
            colors: {
                unicef: {
                    blue: '#1CABE2',
                    darkBlue: '#374EA2',
                    dark: '#002F6C',
                    navy: '#002F6C',
                    cyan: '#00AEEF',
                    light: '#F0F9FE',
                    yellow: '#FFC20E',
                    green: '#00B589',
                    red: '#E2231A',
                    gray: '#5A6A80',
                },
                primary: {
                    50: '#eff6ff',
                    100: '#dbeafe',
                    500: '#3b82f6',
                    600: '#2563eb',
                    700: '#1d4ed8',
                    800: '#1e40af',
                },
                accent: {
                    500: '#f97316',
                    600: '#ea580c',
                }
            }
        },
    },
    plugins: [
        require('@tailwindcss/typography'),
    ],
};
