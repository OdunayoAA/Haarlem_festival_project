<?php

namespace App\Services\User;

use App\Enum\UserRole;
use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Framework\Validator;
use App\Models\Admin\Cms\CmsUploadedFile;
use App\Models\Database\User\User;
use App\Models\Admin\User\UserAdminFilter;
use App\Models\Admin\User\UserAdminListing;
use App\Models\Database\User\UserProfileUpdateInput;
use App\Repositories\User\IUserRepository;
use App\Repositories\User\UserRepository;

final class UserService implements IUserService
{
    public static function createDefault(): self
    {
        return new self(new UserRepository());
    }

    public function __construct(private IUserRepository $users) {}

    // Returns the full users list for older flows that still need the unfiltered collection. //
    public function all(): array
    {
        return $this->users->findAllUsers();
    }

    // Returns the filtered and sorted admin listing used by the user management screen. //
    public function getAdminListing(UserAdminFilter $filter): UserAdminListing
    {
        $users = $this->users->findForAdminListing($filter);
        $catalog = $this->users->buildAdminUserFilterCatalog();

        return new UserAdminListing(
            users: $users,
            filter: $filter,
            catalog: $catalog,
            totalCount: count($users),
        );
    }

    // Loads one user and throws a business error when the id is invalid or missing. //
    public function find(int $id): User
    {
        $user = $id > 0 ? $this->users->findUserById($id) : null;

        if (!$user) {
            throw new NotFoundException('User not found');
        }

        return $user;
    }

    // Validates and creates one admin-managed user in the shared users table. //
    public function create(array $post): void
    {
        [$roleValue, $name, $username, $email, $plainPassword] = Validator::userCreate($post);

        if (!UserRole::tryFrom($roleValue)) {
            throw new ValidationException('Invalid role');
        }

        $this->assertEmailIsUnique($email);
        $this->assertUsernameIsUnique($username);
        $verifiedAt = date('Y-m-d H:i:s');

        $this->users->createUser(new User(
            0,
            $roleValue,
            $name,
            $username,
            $email,
            password_hash($plainPassword, PASSWORD_DEFAULT),
            $this->optionalField($post, 'phone'),
            $this->optionalField($post, 'address'),
            $this->optionalField($post, 'profile_image_path'),
            null,
            null,
            '',
            $verifiedAt,
            null,
            null
        ));
    }

    // Validates and updates one existing admin-managed user. //
    public function update(int $id, array $post): void
    {
        if ($id <= 0) {
            throw new ValidationException('Invalid user');
        }

        [$roleValue, $name, $username, $email] = Validator::userEdit($post);

        if (!UserRole::tryFrom($roleValue)) {
            throw new ValidationException('Invalid role');
        }

        $this->assertEmailIsUnique($email, $id);
        $this->assertUsernameIsUnique($username, $id);
        $existingUser = $this->find($id);

        $this->users->updateUser($id, new User(
            $id,
            $roleValue,
            $name,
            $username,
            $email,
            '',
            $this->optionalField($post, 'phone'),
            $this->optionalField($post, 'address'),
            $this->optionalField($post, 'profile_image_path'),
            null,
            null,
            '',
            $existingUser->email_verified_at,
            null,
            null
        ));
    }

    // Deletes one user after the admin request has been validated. //
    public function delete(int $id): void
    {
        if ($id <= 0) {
            throw new ValidationException('Invalid user');
        }

        $this->users->deleteUserById($id);
    }

    // Validates and updates the editable profile details for the logged-in user. //
    public function updateProfileDetails(int $id, UserProfileUpdateInput $input): void
    {
        if ($id <= 0) {
            throw new ValidationException('Invalid user');
        }

        $user = $this->find($id);
        $validatedInput = $this->validatedProfileInput($input, $id);

        $this->users->updateUser($id, new User(
            $user->id,
            $user->role,
            $validatedInput->name,
            $validatedInput->username,
            $user->email,
            '',
            $validatedInput->phone,
            $validatedInput->address,
            $user->profile_image_path,
            $user->reset_token_hash,
            $user->reset_expires_at,
            $user->created_at,
            $user->email_verified_at,
            $user->email_verify_token_hash,
            $user->email_verify_expires_at,
            $user->pending_password_hash,
            $user->pending_password_token_hash,
            $user->pending_password_expires_at,
        ));
    }

    // Validates and stores one new profile image for the logged-in user. //
    public function updateProfileImage(int $id, CmsUploadedFile $file): void
    {
        if ($id <= 0) {
            throw new ValidationException('Invalid user');
        }

        $user = $this->find($id);

        if (!$file->hasUpload()) {
            throw new ValidationException('Please choose an image to upload');
        }

        if ($file->errorCode !== UPLOAD_ERR_OK) {
            throw new ConflictException('Image upload failed');
        }

        if (!is_uploaded_file($file->temporaryPath)) {
            throw new ValidationException('Uploaded image is invalid');
        }

        $mimeType = $this->detectImageMimeType($file->temporaryPath);
        $extension = $this->imageExtensionForMimeType($mimeType);
        $targetDirectory = dirname(__DIR__, 3) . '/public/uploads';

        if (!is_dir($targetDirectory) && !mkdir($targetDirectory, 0775, true) && !is_dir($targetDirectory)) {
            throw new ConflictException('Profile image directory could not be created');
        }

        $fileName = 'profile-' . $user->id . '-' . bin2hex(random_bytes(8)) . '.' . $extension;
        $targetPath = $targetDirectory . '/' . $fileName;

        if (!move_uploaded_file($file->temporaryPath, $targetPath)) {
            throw new ConflictException('Profile image could not be saved');
        }

        $this->users->updateUser($user->id, new User(
            $user->id,
            $user->role,
            $user->name,
            $user->username,
            $user->email,
            '',
            $user->phone,
            $user->address,
            '/uploads/' . $fileName,
            $user->reset_token_hash,
            $user->reset_expires_at,
            $user->created_at,
            $user->email_verified_at,
            $user->email_verify_token_hash,
            $user->email_verify_expires_at,
            $user->pending_password_hash,
            $user->pending_password_token_hash,
            $user->pending_password_expires_at,
        ));
    }

    // Validates and normalizes the editable profile fields before they are stored. //
    private function validatedProfileInput(UserProfileUpdateInput $input, int $userId): UserProfileUpdateInput
    {
        if ($input->name === '') {
            throw new ValidationException('Name is required');
        }

        $username = Validator::username($input->username);
        $this->assertUsernameIsUnique($username, $userId);

        return new UserProfileUpdateInput(
            name: $input->name,
            username: $username,
            phone: $input->phone,
            address: $input->address,
        );
    }

    // Ensures the uploaded file is one of the supported image formats. //
    private function detectImageMimeType(string $temporaryPath): string
    {
        $detectedMimeType = (string) mime_content_type($temporaryPath);
        $allowedMimeTypes = [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif',
        ];

        if (!in_array($detectedMimeType, $allowedMimeTypes, true)) {
            throw new ValidationException('Profile image must be a JPG, PNG, WEBP, or GIF file');
        }

        return $detectedMimeType;
    }

    // Resolves the filename extension for one supported image mime type. //
    private function imageExtensionForMimeType(string $mimeType): string
    {
        return match ($mimeType) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            default => throw new ValidationException('Unsupported profile image type'),
        };
    }

    // Ensures the provided email is unique in the shared users table. //
    private function assertEmailIsUnique(string $email, ?int $ignoredUserId = null): void
    {
        $existingUser = $this->users->findByEmail($email);

        if ($existingUser && $existingUser->id !== $ignoredUserId) {
            throw new ConflictException('Email already exists');
        }
    }

    // Ensures the provided username is unique in the shared users table. //
    private function assertUsernameIsUnique(string $username, ?int $ignoredUserId = null): void
    {
        $existingUser = $this->users->findByUsername($username);

        if ($existingUser && $existingUser->id !== $ignoredUserId) {
            throw new ConflictException('Username already exists');
        }
    }

    // Normalizes optional form fields so empty strings become null values. //
    private function optionalField(array $input, string $key): ?string
    {
        $value = trim((string) ($input[$key] ?? ''));
        return $value === '' ? null : $value;
    }
}

