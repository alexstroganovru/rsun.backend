<?php

declare(strict_types=1);

namespace Default\Component\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class ComponentGroupDictionary extends AbstractDictionary
{
    public const string TABLE = 'default_component_groups';

    public const string TABLE_STATUS = 'default_component_group_statuses';

    public const string TABLE_LOG = 'default_component_group_logs';

    public const string MORPH_ALIAS = 'component_group';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_PARENT_ID = ModelDictionary::FIELD_PARENT_ID;

    public const string FIELD_RELATION_ID = 'component_group_id';

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_ANNOTATION = 'annotation';

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;

    // RELATIONSHIP

    public const string RELATIONSHIP_COMPONENT_LIST = ComponentDictionary::RELATIONSHIP_SELF_LIST;
}
