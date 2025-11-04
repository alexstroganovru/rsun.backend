<?php

declare(strict_types=1);

namespace Default\User\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use DB;
use Default\User\Module\Data\User\ChangeStatusUserData;
use Default\User\Module\Data\User\CreateUserData;
use Default\User\Module\Data\User\Log\ChangeStatusUserLogData;
use Default\User\Module\Data\User\Log\UpdateUserLogData;
use Default\User\Module\Data\User\UpdateUserData;
use Default\User\Module\Dictionaries\UserDictionary;
use Default\User\Module\Entities\User;
use Default\User\Module\Enums\UserLogTypeEnum;
use Default\User\Module\Enums\UserStatusEnum;
use Default\User\Module\Exceptions\Entity\User\UserFound;
use Default\User\Module\Exceptions\Entity\User\UserNotChangeStatus;
use Default\User\Module\Exceptions\Entity\User\UserNotCreated;
use Default\User\Module\Exceptions\Entity\User\UserNotDeleted;
use Default\User\Module\Exceptions\Entity\User\UserNotFound;
use Default\User\Module\Exceptions\Entity\User\UserNotUpdated;
use Default\User\Module\Repositories\Contracts\UserRepositoryContract;
use Throwable;

final readonly class UserRepository extends AbstractRepository implements UserRepositoryContract
{
    private array $defaultRelationships;

    public function __construct()
    {
        $this->defaultRelationships = [];
    }

    public function existsById(string $userId): bool
    {
        return User::query()->whereKey($userId)->exists();
    }

    public function existsByEmail(string $email): bool
    {
        return User::query()->where(UserDictionary::FIELD_EMAIL, $email)->exists();
    }

    public function existsByPhone(string $phone): bool
    {
        return User::query()->where(UserDictionary::FIELD_PHONE, $phone)->exists();
    }

    public function findById(string $userId): User
    {
        return User::query()->whereKey($userId)->first() ?? throw new UserNotFound();
    }

    public function findByEmail(string $email): User
    {
        return User::query()->where(UserDictionary::FIELD_EMAIL, $email)
            ->first() ?? throw new UserNotFound();
    }

    public function findByPhone(string $phone): User
    {
        return User::query()->where(UserDictionary::FIELD_PHONE, $phone)
            ->first() ?? throw new UserNotFound();
    }

    public function load(User $user, string|array $relationship = []): User
    {
        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = collect($relationship)->map(static fn (string $element) => mb_trim($element))->all();

        $user->load(array_unique(array_merge($relationship, $this->defaultRelationships)));

        return $user;
    }

    public function fresh(User $user): User
    {
        return $user->fresh();
    }

    public function create(CreateUserData $data): User
    {
        $data->phone === null && $data->email === null &&
        throw new UserNotCreated('Phone or Email cannot be null');

        $data->phone !== null && $this->checkPhone($data->phone);
        $data->email !== null && $this->checkEmail($data->email);

        try {
            return DB::transaction(static function () use ($data): User {
                /** @var User $user */
                $user = User::query()->create($data->toArray());

                $user->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => UserLogTypeEnum::NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $user;
            });
        } catch (Throwable $e) {
            report($e);
            throw new UserNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(User $user, UpdateUserData $data): void
    {
        $data->phone === null && $data->email === null &&
        throw new UserNotCreated('Phone or Email cannot be null');

        $data->phone !== null && $user->{UserDictionary::FIELD_PHONE} !== $data->phone &&
        $this->checkPhone($data->phone, $user->getKey());
        $data->email !== null && $user->{UserDictionary::FIELD_EMAIL} !== $data->email &&
        $this->checkEmail($data->email, $user->getKey());

        try {
            DB::transaction(static function () use ($user, $data): void {
                $user->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => UserLogTypeEnum::UPDATE,
                    ModelDictionary::FIELD_DATA => UpdateUserLogData::from(['new_data' => $data]),
                ]);

                $user->update($data->toArray());
            });
        } catch (Throwable $e) {
            report($e);
            throw new UserNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function delete(User $user): void
    {
        try {
            DB::transaction(static function () use ($user): void {
                $user->logList()->create([ModelDictionary::FIELD_LOG_TYPE => UserLogTypeEnum::DELETE]);
                $user->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new UserNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function changeStatus(User $user, ChangeStatusUserData $data): void
    {
        try {
            DB::transaction(static function () use ($user, $data): void {
                $user->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => UserLogTypeEnum::CHANGE_STATUS,
                    ModelDictionary::FIELD_DATA => ChangeStatusUserLogData::from([
                        'old_status' => $user->{UserDictionary::FIELD_STATUS} ?? UserStatusEnum::default(),
                        'new_status' => $data->status,
                        'data' => $data->data,
                    ]),
                ]);

                $user->statusList()->create([
                    ModelDictionary::FIELD_STATUS => $data->status,
                    ModelDictionary::FIELD_STATUS_NOTES => $data->notes,
                ]);

                $user->forceFill([UserDictionary::FIELD_STATUS => $data->status])->save();
            });
        } catch (Throwable $e) {
            report($e);
            throw new UserNotChangeStatus($e->getMessage(), previous: $e);
        }
    }

    private function checkPhone(string $phone, ?string $userId = null): void
    {
        User::query()->where(UserDictionary::FIELD_PHONE, $phone)
            ->when($userId !== null, static fn ($query) => $query->whereKeyNot($userId))
            ->exists() && throw new UserFound('Phone already exists');
    }

    private function checkEmail(string $email, ?string $userId = null): void
    {
        User::query()->where(UserDictionary::FIELD_EMAIL, $email)
            ->when($userId !== null, static fn ($query) => $query->whereKeyNot($userId))
            ->exists() && throw new UserFound('Email already exists');
    }
}
