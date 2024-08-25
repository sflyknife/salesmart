import type { IntrospectionQuery } from 'graphql'
export default {
    __schema: {
        queryType: {
            name: 'Query',
        },
        mutationType: {
            name: 'Mutation',
        },
        subscriptionType: null,
        types: [
            {
                kind: 'OBJECT',
                name: 'Address',
                fields: [
                    {
                        name: 'address1',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'address2',
                        type: {
                            kind: 'SCALAR',
                            name: 'Any',
                        },
                        args: [],
                    },
                    {
                        name: 'city',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'id',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'isPublic',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'postcode',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'region',
                        type: {
                            kind: 'SCALAR',
                            name: 'Any',
                        },
                        args: [],
                    },
                    {
                        name: 'suburb',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'title',
                        type: {
                            kind: 'SCALAR',
                            name: 'Any',
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'AuthResult',
                fields: [
                    {
                        name: 'accessToken',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'refreshToken',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'user',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'User',
                                ofType: null,
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'Category',
                fields: [
                    {
                        name: 'description',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'id',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'primaryImage',
                        type: {
                            kind: 'OBJECT',
                            name: 'Image',
                            ofType: null,
                        },
                        args: [],
                    },
                    {
                        name: 'products',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'ProductPaginator',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'first',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                            {
                                name: 'input',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                            {
                                name: 'page',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                        ],
                    },
                    {
                        name: 'slug',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'sortOrder',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'title',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'CategoryPaginator',
                fields: [
                    {
                        name: 'data',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'LIST',
                                ofType: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'OBJECT',
                                        name: 'Category',
                                        ofType: null,
                                    },
                                },
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'paginatorInfo',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'PaginatorInfo',
                                ofType: null,
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'Image',
                fields: [
                    {
                        name: 'filename',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'id',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'path',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'title',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'Mutation',
                fields: [
                    {
                        name: 'adminCategoryDelete',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [
                            {
                                name: 'id',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'adminCustomerCreate',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'User',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'input',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'adminCustomerUpdate',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'User',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'id',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                            {
                                name: 'input',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'adminProductCreate',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'Product',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'input',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'adminProductDelete',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [
                            {
                                name: 'id',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'adminProductStockSave',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'ProductStock',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'input',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'adminProductUpdate',
                        type: {
                            kind: 'OBJECT',
                            name: 'Product',
                            ofType: null,
                        },
                        args: [
                            {
                                name: 'id',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                            {
                                name: 'input',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'adminRoleSave',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'Role',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'id',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                            {
                                name: 'input',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'adminShippingMethodDelete',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [
                            {
                                name: 'id',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'adminStaffCreate',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'User',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'input',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'adminStaffUpdate',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'User',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'id',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                            {
                                name: 'input',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'adminWarehouseCreate',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'Warehouse',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'input',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'adminWarehouseUpdate',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'Warehouse',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'id',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                            {
                                name: 'input',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'cartItemAdd',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [
                            {
                                name: 'input',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'categoryCreate',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'Category',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'input',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'login',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'AuthResult',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'input',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'meUpdate',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'User',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'input',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'passwordUpdate',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'AuthResult',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'input',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                        ],
                    },
                    {
                        name: 'ping',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'PingResult',
                                ofType: null,
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'profileImageUpload',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'Profile',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'input',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'profileUpdate',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'User',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'input',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                            {
                                name: 'userId',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                        ],
                    },
                    {
                        name: 'refreshToken',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'AuthResult',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'token',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'register',
                        type: {
                            kind: 'OBJECT',
                            name: 'User',
                            ofType: null,
                        },
                        args: [
                            {
                                name: 'input',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'PaginatorInfo',
                fields: [
                    {
                        name: 'count',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'currentPage',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'firstItem',
                        type: {
                            kind: 'SCALAR',
                            name: 'Any',
                        },
                        args: [],
                    },
                    {
                        name: 'hasMorePages',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'lastItem',
                        type: {
                            kind: 'SCALAR',
                            name: 'Any',
                        },
                        args: [],
                    },
                    {
                        name: 'lastPage',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'perPage',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'total',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'Permission',
                fields: [
                    {
                        name: 'id',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'key',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'title',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'PermissionPaginator',
                fields: [
                    {
                        name: 'data',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'LIST',
                                ofType: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'OBJECT',
                                        name: 'Permission',
                                        ofType: null,
                                    },
                                },
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'paginatorInfo',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'PaginatorInfo',
                                ofType: null,
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'PingResult',
                fields: [
                    {
                        name: 'dateTime',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'timestamp',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'version',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'Product',
                fields: [
                    {
                        name: 'categories',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'LIST',
                                ofType: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'OBJECT',
                                        name: 'Category',
                                        ofType: null,
                                    },
                                },
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'description',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'id',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'images',
                        type: {
                            kind: 'LIST',
                            ofType: {
                                kind: 'NON_NULL',
                                ofType: {
                                    kind: 'OBJECT',
                                    name: 'Image',
                                    ofType: null,
                                },
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'liveAt',
                        type: {
                            kind: 'SCALAR',
                            name: 'Any',
                        },
                        args: [],
                    },
                    {
                        name: 'onSale',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'price',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'primaryImage',
                        type: {
                            kind: 'OBJECT',
                            name: 'Image',
                            ofType: null,
                        },
                        args: [],
                    },
                    {
                        name: 'salePrice',
                        type: {
                            kind: 'SCALAR',
                            name: 'Any',
                        },
                        args: [],
                    },
                    {
                        name: 'shippingMethods',
                        type: {
                            kind: 'LIST',
                            ofType: {
                                kind: 'NON_NULL',
                                ofType: {
                                    kind: 'OBJECT',
                                    name: 'ShippingMethod',
                                    ofType: null,
                                },
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'slug',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'stocks',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'LIST',
                                ofType: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'OBJECT',
                                        name: 'ProductStock',
                                        ofType: null,
                                    },
                                },
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'title',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'ProductPaginator',
                fields: [
                    {
                        name: 'data',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'LIST',
                                ofType: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'OBJECT',
                                        name: 'Product',
                                        ofType: null,
                                    },
                                },
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'paginatorInfo',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'PaginatorInfo',
                                ofType: null,
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'ProductStock',
                fields: [
                    {
                        name: 'id',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'product',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'Product',
                                ofType: null,
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'quantity',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'warehouse',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'Warehouse',
                                ofType: null,
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'warehouseId',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'Profile',
                fields: [
                    {
                        name: 'image',
                        type: {
                            kind: 'OBJECT',
                            name: 'Image',
                            ofType: null,
                        },
                        args: [],
                    },
                    {
                        name: 'phone',
                        type: {
                            kind: 'SCALAR',
                            name: 'Any',
                        },
                        args: [],
                    },
                    {
                        name: 'userId',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'Query',
                fields: [
                    {
                        name: 'adminPermissions',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'PermissionPaginator',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'first',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                            {
                                name: 'page',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                        ],
                    },
                    {
                        name: 'adminProduct',
                        type: {
                            kind: 'OBJECT',
                            name: 'Product',
                            ofType: null,
                        },
                        args: [
                            {
                                name: 'id',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'adminProducts',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'ProductPaginator',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'first',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                            {
                                name: 'input',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                            {
                                name: 'page',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                        ],
                    },
                    {
                        name: 'adminRole',
                        type: {
                            kind: 'OBJECT',
                            name: 'Role',
                            ofType: null,
                        },
                        args: [
                            {
                                name: 'id',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'adminRoles',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'RolePaginator',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'first',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                            {
                                name: 'page',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                        ],
                    },
                    {
                        name: 'adminShippingMethods',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'ShippingMethodPaginator',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'first',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                            {
                                name: 'page',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                        ],
                    },
                    {
                        name: 'adminStaffs',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'UserPaginator',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'first',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                            {
                                name: 'input',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                            {
                                name: 'page',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                        ],
                    },
                    {
                        name: 'adminWarehouses',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'WarehousePaginator',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'first',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                            {
                                name: 'page',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                        ],
                    },
                    {
                        name: 'categories',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'CategoryPaginator',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'first',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                            {
                                name: 'page',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                        ],
                    },
                    {
                        name: 'category',
                        type: {
                            kind: 'OBJECT',
                            name: 'Category',
                            ofType: null,
                        },
                        args: [
                            {
                                name: 'slug',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'customers',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'UserPaginator',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'first',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                            {
                                name: 'input',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                            {
                                name: 'page',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                        ],
                    },
                    {
                        name: 'me',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'User',
                                ofType: null,
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'product',
                        type: {
                            kind: 'OBJECT',
                            name: 'Product',
                            ofType: null,
                        },
                        args: [
                            {
                                name: 'slug',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'products',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'ProductPaginator',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'first',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                            {
                                name: 'input',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                            {
                                name: 'page',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                        ],
                    },
                    {
                        name: 'shippingMethods',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'ShippingMethodPaginator',
                                ofType: null,
                            },
                        },
                        args: [
                            {
                                name: 'first',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                            {
                                name: 'page',
                                type: {
                                    kind: 'SCALAR',
                                    name: 'Any',
                                },
                            },
                        ],
                    },
                    {
                        name: 'user',
                        type: {
                            kind: 'OBJECT',
                            name: 'User',
                            ofType: null,
                        },
                        args: [
                            {
                                name: 'id',
                                type: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'SCALAR',
                                        name: 'Any',
                                    },
                                },
                            },
                        ],
                    },
                    {
                        name: 'version',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'Role',
                fields: [
                    {
                        name: 'description',
                        type: {
                            kind: 'SCALAR',
                            name: 'Any',
                        },
                        args: [],
                    },
                    {
                        name: 'id',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'key',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'permissions',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'LIST',
                                ofType: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'OBJECT',
                                        name: 'Permission',
                                        ofType: null,
                                    },
                                },
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'system',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'title',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'RolePaginator',
                fields: [
                    {
                        name: 'data',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'LIST',
                                ofType: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'OBJECT',
                                        name: 'Role',
                                        ofType: null,
                                    },
                                },
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'paginatorInfo',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'PaginatorInfo',
                                ofType: null,
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'ShippingMethod',
                fields: [
                    {
                        name: 'description',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'id',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'maxDistance',
                        type: {
                            kind: 'SCALAR',
                            name: 'Any',
                        },
                        args: [],
                    },
                    {
                        name: 'maxWeight',
                        type: {
                            kind: 'SCALAR',
                            name: 'Any',
                        },
                        args: [],
                    },
                    {
                        name: 'minTotal',
                        type: {
                            kind: 'SCALAR',
                            name: 'Any',
                        },
                        args: [],
                    },
                    {
                        name: 'price',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'title',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'ShippingMethodPaginator',
                fields: [
                    {
                        name: 'data',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'LIST',
                                ofType: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'OBJECT',
                                        name: 'ShippingMethod',
                                        ofType: null,
                                    },
                                },
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'paginatorInfo',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'PaginatorInfo',
                                ofType: null,
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'User',
                fields: [
                    {
                        name: 'createdAt',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'disabled',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'email',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'firstName',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'id',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'lastName',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'profile',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'Profile',
                                ofType: null,
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'role',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'Role',
                                ofType: null,
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'UserPaginator',
                fields: [
                    {
                        name: 'data',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'LIST',
                                ofType: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'OBJECT',
                                        name: 'User',
                                        ofType: null,
                                    },
                                },
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'paginatorInfo',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'PaginatorInfo',
                                ofType: null,
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'Warehouse',
                fields: [
                    {
                        name: 'address',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'Address',
                                ofType: null,
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'description',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'id',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'image',
                        type: {
                            kind: 'OBJECT',
                            name: 'Image',
                            ofType: null,
                        },
                        args: [],
                    },
                    {
                        name: 'phone',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'slug',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'title',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'SCALAR',
                                name: 'Any',
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'OBJECT',
                name: 'WarehousePaginator',
                fields: [
                    {
                        name: 'data',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'LIST',
                                ofType: {
                                    kind: 'NON_NULL',
                                    ofType: {
                                        kind: 'OBJECT',
                                        name: 'Warehouse',
                                        ofType: null,
                                    },
                                },
                            },
                        },
                        args: [],
                    },
                    {
                        name: 'paginatorInfo',
                        type: {
                            kind: 'NON_NULL',
                            ofType: {
                                kind: 'OBJECT',
                                name: 'PaginatorInfo',
                                ofType: null,
                            },
                        },
                        args: [],
                    },
                ],
                interfaces: [],
            },
            {
                kind: 'SCALAR',
                name: 'Any',
            },
        ],
        directives: [],
    },
} as unknown as IntrospectionQuery
