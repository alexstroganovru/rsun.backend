<?php

declare(strict_types=1);

use App\Services\Migration;
use Default\Company\Module\Dictionaries\CompanyDictionary;
use Default\Company\Module\Entities\Company;
use Default\Company\Module\Enums\CompanyStatusEnum;
use Default\Company\Module\Enums\CompanyTaxTypeEnum;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create(CompanyDictionary::TABLE, function (Blueprint $table): void {
            $this->addFieldId($table);

            $table->string(CompanyDictionary::FIELD_INN)->unique()->nullable();
            $table->string(CompanyDictionary::FIELD_OGRN)->nullable();
            $table->string(CompanyDictionary::FIELD_NAME)->nullable();
            $table->smallInteger(CompanyDictionary::FIELD_TAX)->default(CompanyTaxTypeEnum::default());
            $table->string(CompanyDictionary::FIELD_ADDRESS)->nullable();

            $this->addFieldStatus($table, CompanyDictionary::FIELD_STATUS, default: CompanyStatusEnum::default());

            $this->addTimestamps($table);
        });

        $this->addTableStatus(Company::class, default: CompanyStatusEnum::default());

        $this->addTableLog(Company::class);
    }

    public function down(): void
    {
        $this->removeTableLog(Company::class);
        $this->removeTableStatus(Company::class);
        Schema::dropIfExists(CompanyDictionary::TABLE);
    }
};
