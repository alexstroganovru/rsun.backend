<?php

declare(strict_types=1);

namespace Default\User\Module\Repositories\Contracts;

use Default\User\Module\Data\User\ChangeStatusUserData;
use Default\User\Module\Data\User\CreateUserData;
use Default\User\Module\Data\User\UpdateUserData;
use Default\User\Module\Entities\User;

interface UserRepositoryContract
{
    public function existsById(string $userId): bool;

    public function existsByEmail(string $email): bool;

    public function existsByPhone(string $phone): bool;

    public function findById(string $userId): User;

    public function findByEmail(string $email): User;

    public function findByPhone(string $phone): User;

    public function load(User $user, string|array $relationship = []): User;

    public function fresh(User $user): User;

    public function create(CreateUserData $data): User;

    public function update(User $user, UpdateUserData $data): void;

    public function delete(User $user): void;

    public function changeStatus(User $user, ChangeStatusUserData $data): void;
}
