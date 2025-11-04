<?php

declare(strict_types=1);

namespace Project\Menu\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;
use App\Dictionaries\ModelDictionary;

class ProjectMenuElementDictionary extends AbstractDictionary
{
    public const string TABLE = 'project_menu_elements';

    public const string TABLE_STATUS = 'project_menu_element_statuses';

    public const string MORPH_ALIAS = 'project_menu_element';

    // FIELD

    public const string FIELD_ID = ModelDictionary::FIELD_ID;

    public const string FIELD_PARENT_ID = ModelDictionary::FIELD_PARENT_ID;

    public const string FIELD_RELATION_ID = 'project_menu_element_id';

    public const string FIELD_TITLE = ModelDictionary::FIELD_TITLE;

    public const string FIELD_STATUS = ModelDictionary::FIELD_STATUS;
}
