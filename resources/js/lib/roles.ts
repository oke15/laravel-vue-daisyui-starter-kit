import type { UserRole } from '@/types';

const roleLabels: Record<UserRole, string> = {
    1: 'User',
    98: 'Admin',
    99: 'Super Admin',
};

export function getRoleLabel(role: UserRole): string {
    return roleLabels[role];
}
