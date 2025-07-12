// @ts-check
import withNuxt from './.nuxt/eslint.config.mjs'
import prettierPlugin from 'eslint-plugin-prettier/recommended'
// @ts-ignore
import unusedImports from 'eslint-plugin-unused-imports'

export default withNuxt(
    // Your custom configs here
    {
        ignores: ['graphql/**/*.ts'],
    },
    [
        prettierPlugin,
        {
            plugins: {
                'unused-imports': unusedImports,
            },
            rules: {
                'vue/no-unused-vars': [
                    'error',
                    {
                        ignorePattern: '^_',
                    },
                ],
                'unused-imports/no-unused-imports': 'error',
                'unused-imports/no-unused-vars': [
                    'error',
                    {
                        vars: 'local',
                        varsIgnorePattern: '^_',
                        args: 'after-used',
                        argsIgnorePattern: '^_',
                        caughtErrors: 'none',
                    },
                ],
                'object-curly-spacing': ['error', 'always'],
                'prettier/prettier': [
                    'error',
                    {
                        endOfLine: 'auto',
                    },
                ],
                // '@typescript-eslint/consistent-type-imports': [
                //     'error',
                //     {
                //         prefer: 'type-imports',
                //     },
                // ],
                // '@typescript-eslint/no-unused-vars': [
                //     'error',
                //     {
                //         caughtErrors: "none',
                //     },
                // ],
                '@typescript-eslint/no-unused-vars': 'off',
                'vue/attributes-order': [
                    'error',
                    {
                        order: [
                            'DEFINITION',
                            'LIST_RENDERING',
                            'CONDITIONALS',
                            'RENDER_MODIFIERS',
                            'GLOBAL',
                            ['UNIQUE', 'SLOT'],
                            'TWO_WAY_BINDING',
                            'OTHER_DIRECTIVES',
                            'OTHER_ATTR',
                            'EVENTS',
                            'CONTENT',
                        ],
                    },
                ],
            },
        },
    ],
)
