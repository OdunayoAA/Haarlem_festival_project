<?php

namespace App\Models\Admin\User;

final class UserAdminFilter
{
    public function __construct(
        public readonly string $search = '',
        public readonly string $role = '',
        public readonly string $verification = '',
        public readonly string $sortBy = 'created_at',
        public readonly string $sortDirection = 'desc',
    ) {}

    // Builds the typed admin filter from the current request query values. //
    public static function fromQuery(array $query): self
    {
        $search = trim((string) ($query['search'] ?? ''));
        $role = trim((string) ($query['role'] ?? ''));
        $verification = trim((string) ($query['verification'] ?? ''));
        $sortBy = trim((string) ($query['sort_by'] ?? 'created_at'));
        $sortDirection = trim((string) ($query['sort_direction'] ?? 'desc'));

        if (!in_array($verification, ['', 'verified', 'unverified'], true)) {
            $verification = '';
        }

        if (!in_array($sortBy, ['created_at', 'name', 'email', 'role'], true)) {
            $sortBy = 'created_at';
        }

        if (!in_array($sortDirection, ['asc', 'desc'], true)) {
            $sortDirection = 'desc';
        }

        return new self(
            search: $search,
            role: $role,
            verification: $verification,
            sortBy: $sortBy,
            sortDirection: $sortDirection,
        );
    }
}
