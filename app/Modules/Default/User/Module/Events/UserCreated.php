<?php

declare(strict_types=1);

namespace Default\User\Module\Events;

use Default\User\Module\Dictionaries\UserDictionary;
use Default\User\Module\Entities\User;
use Default\User\Module\Enums\UserStatusEnum;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class UserCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(User $user)
    {
        $user->statusList()->create([UserDictionary::FIELD_STATUS => UserStatusEnum::default()]);
    }
}
