<?php

declare(strict_types=1);

namespace Project\Menu\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class ProjectMenuDictionary extends AbstractDictionary
{
    public const string TABLE = 'project_menu';

    public const string TABLE_STATUS = 'project_menu_statuses';

    public const string TABLE_LOG = 'project_menu_logs';

    public const string MORPH_ALIAS = 'project_menu';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_PARENT_ID = ModelDictionary::FIELD_PARENT_ID;

    public const string FIELD_RELATION_ID = 'project_menu_id';

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_ANNOTATION = 'annotation';

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;

    public const string FIELD_APPENDS_ELEMENT_LIST = self::RELATIONSHIP_ELEMENT_LIST;

    // RELATIONSHIP

    public const string RELATIONSHIP_SELF = 'menu';

    public const string RELATIONSHIP_ELEMENT_LIST = 'elementList';

    // CACHE

    public const string CACHE_PROJECT_MENU_ELEMENT_LIST_PATTERN = 'project-%s-menu-%s-elements';
}
