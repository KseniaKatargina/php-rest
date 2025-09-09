<?php
namespace Services;

use Repositories\UserRepository;
use Models\User;

class UserService {
    private UserRepository $repo;

    public function __construct() {
        $this->repo = new UserRepository();
    }

    public function createUser(array $data): User {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $id = $this->repo->create($data);
        $data['id'] = $id;
        return new User($data);
    }

    public function login(array $data): ?User {
        $userData = $this->repo->findByEmail($data['email']);
        if ($userData) {
            $user = new User($userData);
            if ($user->verifyPassword($data['password'])) {
                return $user;
            }
        }
        return null;
    }

    public function getUser(int $id): ?User {
        $userData = $this->repo->findById($id);
        return $userData ? new User($userData) : null;
    }

    public function updateUser(int $id, array $data): bool {
        $user = $this->getUser($id);
        if (!$user) return false;
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            $data['password'] = $user->password;
        }
        $data['name'] = $data['name'] ?? $user->name;
        $data['email'] = $data['email'] ?? $user->email;
        return $this->repo->update($id, $data);
    }

    public function deleteUser(int $id): bool {
        return $this->repo->delete($id);
    }
}
