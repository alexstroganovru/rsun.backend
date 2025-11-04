<?php

declare(strict_types=1);

use App\Services\Migration;
use Default\User\Module\Dictionaries\UserDictionary;
use Default\User\Module\Entities\User;
use Default\User\Module\Enums\UserStatusEnum;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(UserDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->string(UserDictionary::FIELD_FIRSTNAME)->nullable();
            $table->string(UserDictionary::FIELD_MIDDLENAME)->nullable();
            $table->string(UserDictionary::FIELD_LASTNAME)->nullable();

            $table->string(UserDictionary::FIELD_PHONE)->nullable();
            $table->string(UserDictionary::FIELD_EMAIL)->nullable();

            $this->addFieldStatus($table, UserDictionary::FIELD_STATUS, default: UserStatusEnum::default());

            $this->addTimestamps($table);
        });

        $this->addTableStatus(User::class, default: UserStatusEnum::default());

        $this->addTableLog(User::class);

        // ---

        Schema::create('sessions', static function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->foreignUuid(UserDictionary::FIELD_RELATION_ID)->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');

        $this->removeTableLog(User::class);
        $this->removeTableStatus(User::class);
        Schema::dropIfExists(UserDictionary::TABLE);
    }
};
