<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class UserService
{
    /**
     * Ensure the target user is not an admin.
     * Aborts with 403 if user has admin role.
     */
    public function ensureNotAdmin(User $user): void
    {
        if ($user->role === 'admin') {
            abort(403, 'Tidak dapat mengubah atau menghapus akun admin.');
        }
    }
    /**
     * Get paginated list of users with role 'user' only.
     */
    public function getPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return User::where('role', 'user')->latest()->paginate($perPage);
    }

    /**
     * Create a new user (always with role 'user').
     */
    public function create(array $data): User
    {
        return User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'user',
        ]);
    }

    /**
     * Update an existing user.
     */
    public function update(User $user, array $data): bool
    {
        $this->ensureNotAdmin($user);

        $updateData = [
            'name'  => $data['name'],
            'email' => $data['email'],
        ];

        if (! empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        return $user->update($updateData);
    }

    /**
     * Delete a user. Returns false if trying to delete self.
     */
    public function delete(User $user, int $authUserId): bool
    {
        $this->ensureNotAdmin($user);

        if ($user->id === $authUserId) {
            return false;
        }

        return $user->delete();
    }
}
