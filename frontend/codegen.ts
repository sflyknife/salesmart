import type { CodegenConfig } from '@graphql-codegen/cli'

const config: CodegenConfig = {
    schema: process.env.CODEGEN_INTROSPECTION_ENDPOINT,
    documents: ['./graphql/**/*.graphql'],
    config: {
        minify: true,
    },
    generates: {
        './graphql/types.ts': {
            plugins: ['typescript', 'typescript-urql-graphcache'],
            config: {
                useTypeImports: true,
                scalars: {
                    Timestamp: 'number',
                    DateTime: 'string',
                },
            },
        },
        './graphql/': {
            preset: 'near-operation-file',
            presetConfig: {
                useTypeImports: true,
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
        ...(process.env.CODEGEN_WITH_INTROSPECTION === 'true'
            ? {
                  './graphql/introspection.json': {
                      plugins: ['introspection'],
                      config: {
                          minify: true,
                      },
                  },
              }
            : {}),
    },
}

export default config
