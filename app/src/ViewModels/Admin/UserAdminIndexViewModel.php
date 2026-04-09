<?php

namespace App\ViewModels\Admin;

use App\Models\Admin\User\UserAdminListing;

final class UserAdminIndexViewModel
{
    /**
     * @param UserAdminRowViewModel[] $rows
     * @param AdminSelectOptionViewModel[] $roleOptions
     * @param AdminSelectOptionViewModel[] $verificationOptions
     * @param AdminSelectOptionViewModel[] $sortByOptions
     * @param AdminSelectOptionViewModel[] $sortDirectionOptions
     */
    public function __construct(
        public readonly string $title,
        public readonly array $rows,
        public readonly array $roleOptions,
        public readonly array $verificationOptions,
        public readonly array $sortByOptions,
        public readonly array $sortDirectionOptions,
        public readonly string $search,
        public readonly int $totalCount,
    ) {}

    // Maps the typed admin listing result into the admin users table viewmodel.
    public static function fromListing(UserAdminListing $listing): self
    {
        return new self(
            title: 'Users',
            rows: array_map(
                static fn(\App\Models\Database\User\User $user): UserAdminRowViewModel => new UserAdminRowViewModel(
                    id: $user->id,
                    role: ucfirst($user->role),
                    name: $user->name,
                    username: $user->username,
                    email: $user->email,
                    registrationDate: self::formatDate($user->created_at),
                    verificationLabel: $user->email_verified_at !== null ? 'Verified' : 'Pending',
                    isVerified: $user->email_verified_at !== null,
                    editUrl: '/users/' . $user->id . '/edit',
                    deleteUrl: '/users/' . $user->id . '/delete',
                ),
                $listing->users
            ),
            roleOptions: self::buildRoleOptions($listing),
            verificationOptions: self::buildVerificationOptions($listing),
            sortByOptions: self::buildSortByOptions($listing->filter->sortBy),
            sortDirectionOptions: self::buildSortDirectionOptions($listing->filter->sortDirection),
            search: $listing->filter->search,
            totalCount: $listing->totalCount,
        );
    }

    /**
     * Builds the dropdown options for the user role filter from live user data.
     *
     * @return AdminSelectOptionViewModel[]
     */
    private static function buildRoleOptions(UserAdminListing $listing): array
    {
        $selectedRole = $listing->filter->role;
        $options = [
            new AdminSelectOptionViewModel('', 'All roles', $selectedRole === ''),
        ];

        foreach ($listing->catalog->roles as $role) {
            $options[] = new AdminSelectOptionViewModel(
                value: $role,
                label: ucfirst($role),
                selected: $selectedRole === $role,
            );
        }

        return $options;
    }

    /**
     * Builds the verification filter options from live user verification data.
     *
     * @return AdminSelectOptionViewModel[]
     */
    private static function buildVerificationOptions(UserAdminListing $listing): array
    {
        $selectedVerification = $listing->filter->verification;
        $options = [
            new AdminSelectOptionViewModel('', 'All users', $selectedVerification === ''),
        ];

        foreach ($listing->catalog->verificationOptions as $verificationOption) {
            $options[] = new AdminSelectOptionViewModel(
                value: $verificationOption,
                label: $verificationOption === 'verified' ? 'Verified only' : 'Pending verification',
                selected: $selectedVerification === $verificationOption,
            );
        }

        return $options;
    }

    /**
     * Builds the dropdown options for the sort-by filter.
     *
     * @return AdminSelectOptionViewModel[]
     */
    private static function buildSortByOptions(string $selectedSortBy): array
    {
        return [
            new AdminSelectOptionViewModel('created_at', 'Registration date', $selectedSortBy === 'created_at'),
            new AdminSelectOptionViewModel('name', 'Name', $selectedSortBy === 'name'),
            new AdminSelectOptionViewModel('username', 'Username', $selectedSortBy === 'username'),
            new AdminSelectOptionViewModel('email', 'Email', $selectedSortBy === 'email'),
            new AdminSelectOptionViewModel('role', 'Role', $selectedSortBy === 'role'),
        ];
    }

    /**
     * Builds the dropdown options for the sort direction filter.
     *
     * @return AdminSelectOptionViewModel[]
     */
    private static function buildSortDirectionOptions(string $selectedDirection): array
    {
        return [
            new AdminSelectOptionViewModel('desc', 'Descending', $selectedDirection === 'desc'),
            new AdminSelectOptionViewModel('asc', 'Ascending', $selectedDirection === 'asc'),
        ];
    }

    // Formats the registration timestamp into a readable admin label.
    private static function formatDate(string $dateTime): string
    {
        $timestamp = strtotime($dateTime);

        if ($timestamp === false) {
            return '-';
        }

        return date('d M Y H:i', $timestamp);
    }
}
