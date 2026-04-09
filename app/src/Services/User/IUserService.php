<?php

namespace App\Services\User;

use App\Models\Admin\Cms\CmsUploadedFile;
use App\Models\Database\User\User;
use App\Models\Admin\User\UserAdminFilter;
use App\Models\Admin\User\UserAdminListing;
use App\Models\Database\User\UserProfileUpdateInput;

interface IUserService
{
    /** @return User[] */
    public function all(): array;

    public function getAdminListing(UserAdminFilter $filter): UserAdminListing;

    public function find(int $id): User;

    public function create(array $post): void;
    public function update(int $id, array $post): void;
    public function delete(int $id): void;
    public function updateProfileDetails(int $id, UserProfileUpdateInput $input): void;
    public function updateProfileImage(int $id, CmsUploadedFile $file): void;
}
