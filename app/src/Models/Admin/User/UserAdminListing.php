<?php

namespace App\Models\Admin\User;

final class UserAdminListing
{
    /**
     * @param User[] $users
     */
    public function __construct(
        public readonly array $users,
        public readonly UserAdminFilter $filter,
        public readonly UserAdminFilterCatalog $catalog,
        public readonly int $totalCount,
    ) {}
}
