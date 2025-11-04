<?php

declare(strict_types=1);

namespace Http\Admin\Module\Dictionaries;

use App\Dictionaries\AbstractDictionary;

final class AdminHttpDictionary extends AbstractDictionary
{
    public const string PAGE_TYPE_INDEX = 'index';

    public const string PAGE_TYPE_DETAIL = 'detail';

    public const string PAGE_TYPE_FORM_ADD = 'form.add';

    public const string PAGE_TYPE_FORM_EDIT = 'form.edit';

    // ---

    public const string BUTTON_SLUG_DETAIL = 'detail';

    public const string BUTTON_SLUG_CREATE = 'create';

    public const string BUTTON_SLUG_EDIT = 'edit';

    public const string BUTTON_SLUG_DELETE = 'delete';

    public const string BUTTON_SLUG_MASS_DELETE = 'massDelete';

    public const string BUTTON_SLUG_FILTERS = 'filters';

    // ---

    public const string ROUTE_PAGE = 'moonshine.page';

    // ---

    public const string FIELD_ATTRIBUTE_LABEL = 'title';

    public const string FIELD_ATTRIBUTE_HINT = 'hint';

    public const string FIELD_ATTRIBUTE_PLACEHOLDER = 'placeholder';

    // ---

    public const string PATTERN_DEFAULT_CURRENCY = 'admin.default.currencies.long.%s';

    public const string PATTERN_RESOURCE_TITLE = 'admin.pages.%s.title';

    public const string PATTERN_SUB_RESOURCE_TITLE = 'admin.pages.%s.%s.title';

    public const string PATTERN_SUB_RESOURCE_BUTTONS = 'admin.pages.%s.%s.buttons.%s';

    public const string PATTERN_SUB_RESOURCE_FIELDS = 'admin.pages.%s.%s.fields.%s.%s';

    public const string PATTERN_RESOURCE_CRUD_TITLE = 'admin.pages.%s.%s.%s.title';

    public const string PATTERN_RESOURCE_CRUD_TITLE_WITH_PARENT = 'admin.pages.%s.%s.%s.titleWithParent';
}
