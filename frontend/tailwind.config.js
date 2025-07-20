/** @type {import('tailwindcss').Config} */
const plugin = require('tailwindcss/plugin')
export default {
    // content: ['app/**/*.vue', 'app/*.ts', 'app/*.vue', 'app/**/*.ts'],
    theme: {
        extend: {
            // Customise the theme colours
            colors: {
                primary: {
                    50: '#F1F8E9',
                    100: '#D7EFC2',
                    200: '#B3E293',
                    300: '#87D15B',
                    400: '#61C035',
                    500: '#43AC1E',
                    600: '#399317',
                    700: '#307911',
                    800: '#255F0C',
                    900: '#1A4707',
                },
                secondary: {
                    50: '#F5F7FA',
                    100: '#E6E8EB',
                    200: '#C7CBD2',
                    300: '#A6ACB3',
                    400: '#888D94',
                    500: '#6B6E73',
                    600: '#5A5D62',
                    700: '#4A4D51',
                    800: '#393C3F',
                    900: '#2A2C2E',
                },
                ai: {
                    50: '#FAF5FF',
                    100: '#F3E8FF',
                    200: '#E0CFFF',
                    300: '#C4A6FF',
                    400: '#A975FF',
                    500: '#913DFF',
                    600: '#7C33D4',
                    700: '#652AB0',
                    800: '#501F8C',
                    900: '#3C1569',
                },
                beige: '#F9F7F3',
                'high-tech': '#E6E8EB',
                'off-white': '#F1F8E9',
            },
            // animations
            keyframes: {
                'dash-x': {
                    '0%': {
                        opacity: 1,
                        transform: 'translateX(-100%)',
                    },
                    '25%': {
                        opacity: 1,
                        transform: 'translateX(100%)',
                    },
                    '75%': {
                        opacity: 1,
                        transform: 'translateX(100%)',
                    },
                    '100%': {
                        opacity: 0,
                        transform: 'translateX(100%)',
                    },
                },
                wiggle: {
                    '0%, 100%': { transform: 'rotate(-3deg)' },
                    '50%': { transform: 'rotate(3deg)' },
                },
            },
            animation: {
                'dash-x': 'dash-x 3s ease-in-out infinite',
                wiggle: 'wiggle 1s ease-in-out infinite',
            },
        },
        container: {
            padding: {
                DEFAULT: '0rem',
                lg: '1rem',
            },
        },
    },
    plugins: [
        plugin(function ({ addVariant }) {
            addVariant('not-last', '&:not(:last-child)')
            addVariant('not-first', '&:not(:first-child)')
            // addVariant('dark', [
            //     // Case 1: When .dark class is present on an ancestor
            //     ':where(.dark) &',
            //     // Case 2: When prefers-color-scheme is dark and .light is not present
            //     // '@media (prefers-color-scheme: dark) { :where(:not(.light)) & }',
            // ])
        }),
    ],
    // darkMode: ['selector'],
    darkMode: [
        'variant',
        [
            '@media (prefers-color-scheme: dark) { &:not(.light *) }',
            '&:is(.dark *)',
        ],
    ],
}
