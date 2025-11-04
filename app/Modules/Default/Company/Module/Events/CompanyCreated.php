<?php

declare(strict_types=1);

namespace Default\Company\Module\Events;

use App\Dictionaries\ModelDictionary;
use Default\Company\Module\Entities\Company;
use Default\Company\Module\Enums\CompanyStatusEnum;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class CompanyCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(Company $company)
    {
        $company->statusList()->create([ModelDictionary::FIELD_STATUS => CompanyStatusEnum::default()]);
    }
}
