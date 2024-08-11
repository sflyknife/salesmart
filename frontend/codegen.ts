import type { CodegenConfig } from '@graphql-codegen/cli'

const config: CodegenConfig = {
    schema: process.env.VITE_GRAPHQL_ENDPOINT,
    documents: ['./graphql/**/*.graphql'],
    config: {
        useTypeImports: true,
    },
    generates: {
        './graphql/types.ts': {
            plugins: ['typescript', 'typescript-urql-graphcache'],
            config: {
                scalars: {
                    Timestamp: 'number',
                    DateTime: 'string',
                },
            },
        },
        './graphql/': {
            preset: 'near-operation-file',
            presetConfig: {
                extension: '.hook.ts',
                baseTypesPath: 'types.ts',
            },
            plugins: ['typescript-operations', 'typescript-vue-urql'],
            config: {
                scalars: {
                    Timestamp: 'number',
                    DateTime: 'string',
                },
                dedupeOperationSuffix: true,
            },
        },
        './graphql/introspection.ts': {
            plugins: ['urql-introspection'],
        },
    },
}

export default config
