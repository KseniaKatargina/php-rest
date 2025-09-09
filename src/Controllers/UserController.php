<?php
namespace Controllers;

use Services\UserService;

class UserController {
    private UserService $userService;

    public function __construct() {
        $this->userService = new UserService();
    }

    public function create(array $data): array {
        if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
            return ['status' => 'error', 'message' => 'Missing required fields'];
        }
        $user = $this->userService->createUser($data);
        return ['status' => 'success', 'user' => $user->toArray()];
    }

    public function login(array $data): array {
        if (empty($data['email']) || empty($data['password'])) {
            return ['status' => 'error', 'message' => 'Email and password required'];
        }
        $user = $this->userService->login($data);
        return $user ? ['status' => 'success', 'user' => $user->toArray()] :
            ['status' => 'error', 'message' => 'Invalid credentials'];
    }

    public function get(int $id): array {
        $user = $this->userService->getUser($id);
        return $user ? ['status' => 'success', 'user' => $user->toArray()] :
            ['status' => 'error', 'message' => 'User not found'];
    }

    public function update(int $id, array $data): array {
        $success = $this->userService->updateUser($id, $data);
        return $success ? ['status' => 'success', 'message' => 'User updated'] :
            ['status' => 'error', 'message' => 'Update failed'];
    }

    public function delete(int $id): array {
        $success = $this->userService->deleteUser($id);
        return $success ? ['status' => 'success', 'message' => 'User deleted'] :
            ['status' => 'error', 'message' => 'Delete failed'];
    }
}
