export interface RoleDataType {
    title: string
    description?: string | null
    permissions: Record<number, boolean>
}
