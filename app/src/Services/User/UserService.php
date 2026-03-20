<?php

namespace App\Services\User;

use App\Enum\UserRole;
use App\Framework\Validator;
use App\Models\Cms\CmsUploadedFile;
use App\Models\User\User;
use App\Models\User\UserAdminFilter;
use App\Models\User\UserAdminListing;
use App\Repositories\User\IUserRepository;
use App\Repositories\User\UserRepository;

final class UserService implements IUserService
{
    public static function createDefault(): self
    {
        return new self(new UserRepository());
    }

    public function __construct(private IUserRepository $users) {}

    // Returns the full users list for older flows that still need the unfiltered collection.
    /**
     * @return User[]
     */
    public function all(): array
    {
        return $this->users->all();
    }

    // Returns the filtered and sorted admin listing used by the user management screen.
    public function getAdminListing(UserAdminFilter $filter): UserAdminListing
    {
        $users = $this->users->findForAdminListing($filter);
        $catalog = $this->users->getAdminFilterCatalog();

        return new UserAdminListing(
            users: $users,
            filter: $filter,
            catalog: $catalog,
            totalCount: count($users),
        );
    }

    // Loads one user and throws a business error when the id is invalid or missing.
    public function find(int $id): User
    {
        $user = $id > 0 ? $this->users->find($id) : null;
        if (!$user) {
            throw new \Exception('User not found');
        }
        return $user;
    }

    // Validates and creates a new admin-managed user in the shared users table.
    public function create(array $post): void
    {
        [$roleValue, $name, $username, $email, $plainPassword] = Validator::userCreate($post);
        if (!UserRole::tryFrom($roleValue)) {
            throw new \Exception('Invalid role');
        }
        if ($this->users->findByEmail($email)) {
            throw new \Exception('Email already exists');
        }
        if ($this->users->findByUsername($username)) {
            throw new \Exception('Username already exists');
        }
        $verifiedAt = date('Y-m-d H:i:s');
        $user = new User(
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
        );
        $this->users->create($user);
    }

    // Validates and updates an existing admin-managed user.
    public function update(int $id, array $post): void
    {
        if ($id <= 0) {
            throw new \Exception('Invalid user');
        }
        [$roleValue, $name, $username, $email] = Validator::userEdit($post);
        if (!UserRole::tryFrom($roleValue)) {
            throw new \Exception('Invalid role');
        }
        $existingEmail = $this->users->findByEmail($email);
        if ($existingEmail && $existingEmail->id !== $id) {
            throw new \Exception('Email already exists');
        }
        $existingUsername = $this->users->findByUsername($username);
        if ($existingUsername && $existingUsername->id !== $id) {
            throw new \Exception('Username already exists');
        }
        $existingUser = $this->find($id);
        $verifiedAt = $existingUser->email_verified_at ?? null;
        $user = new User(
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
            $verifiedAt,
            null,
            null
        );
        $this->users->update($id, $user);
    }

    // Deletes a user after the admin request has been validated.
    public function delete(int $id): void
    {
        if ($id <= 0) {
            throw new \Exception('Invalid user');
        }
        $this->users->delete($id);
    }

    // Validates and stores a new profile image for the logged-in user.
    public function updateProfileImage(int $id, CmsUploadedFile $file): void
    {
        if ($id <= 0) {
            throw new \Exception('Invalid user');
        }

        $user = $this->find($id);

        if (!$file->hasUpload()) {
            throw new \Exception('Please choose an image to upload');
        }

        if ($file->errorCode !== UPLOAD_ERR_OK) {
            throw new \Exception('Image upload failed');
        }

        if (!is_uploaded_file($file->temporaryPath)) {
            throw new \Exception('Uploaded image is invalid');
        }

        $mimeType = $this->detectImageMimeType($file->temporaryPath);
        $extension = $this->imageExtensionForMimeType($mimeType);
        $targetDirectory = dirname(__DIR__, 3) . '/public/uploads';

        if (!is_dir($targetDirectory) && !mkdir($targetDirectory, 0775, true) && !is_dir($targetDirectory)) {
            throw new \Exception('Profile image directory could not be created');
        }

        $fileName = 'profile-' . $user->id . '-' . bin2hex(random_bytes(8)) . '.' . $extension;
        $targetPath = $targetDirectory . '/' . $fileName;

        if (!move_uploaded_file($file->temporaryPath, $targetPath)) {
            throw new \Exception('Profile image could not be saved');
        }

        $updatedUser = new User(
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
        );

        $this->users->update($user->id, $updatedUser);
    }

    // Ensures the uploaded file is one of the supported image formats.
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
            throw new \Exception('Profile image must be a JPG, PNG, WEBP, or GIF file');
        }

        return $detectedMimeType;
    }

    // Resolves the filename extension for a supported image mime type.
    private function imageExtensionForMimeType(string $mimeType): string
    {
        return match ($mimeType) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            default => throw new \Exception('Unsupported profile image type'),
        };
    }

    // Normalizes optional form fields so empty strings become null values.
    private function optionalField(array $input, string $key): ?string
    {
        $value = trim((string) ($input[$key] ?? ''));
        return $value === '' ? null : $value;
    }
}
