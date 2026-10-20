/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                cream: '#F8FAFC',
                sunshine: '#FACC15',
                coral: '#FB7185',
                sky: {
                    50: '#F0F9FF',
                    100: '#E0F2FE',
                    400: '#38BDF8',
                    500: '#0EA5E9',
                    600: '#0284C7',
                },
            },
            boxShadow: {
                card: '0 18px 55px -28px rgba(15, 23, 42, .22)',
            },
            fontFamily: {
                sans: ['Nunito', 'sans-serif'],
            },
        },
    },
    plugins: [],
};
