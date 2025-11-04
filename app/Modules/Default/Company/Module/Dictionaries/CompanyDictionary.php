<?php

declare(strict_types=1);

namespace Default\Company\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class CompanyDictionary extends AbstractDictionary
{
    public const string TABLE = 'default_companies';

    public const string TABLE_STATUS = 'default_company_statuses';

    public const string TABLE_LOG = 'default_company_logs';

    public const string MORPH_ALIAS = 'company';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_RELATION_ID = 'company_id';

    public const string FIELD_INN = 'inn';

    public const string FIELD_OGRN = 'ogrn';

    public const string FIELD_NAME = 'name';

    public const string FIELD_TAX = 'tax';

    public const string FIELD_ADDRESS = 'address';

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF = self::MORPH_ALIAS;

    public const string RELATIONSHIP_SELF_LIST = 'companyList';
}
