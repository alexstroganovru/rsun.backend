<?php

declare(strict_types=1);

namespace App\Dictionaries;

use Kalnoy\Nestedset\NestedSet;

final class ModelDictionary extends AbstractDictionary
{
    // FIELD

    public const string FIELD_ID = 'uuid';

    public const string FIELD_PARENT_ID = NestedSet::PARENT_ID;

    public const string FIELD_SESSION_ID = 'session_id';

    // --

    public const string FIELD_DATA = 'data';

    // --

    public const string FIELD_STATUS = 'status';

    public const string FIELD_STATUS_NOTES = 'notes';

    // --

    public const string FIELD_LOG_TYPE = 'type';

    // --

    public const string FIELD_MORPH = 'model';

    public const string FIELD_MORPH_ID = 'model_id';

    public const string FIELD_MORPH_TYPE = 'model_type';

    // --

    public const string FIELD_PARENT = 'parent';

    public const string FIELD_CHILDREN = 'children';

    // --
    public const string FIELD_TITLE = 'title';

    public const string FIELD_SLUG = 'slug';

    public const int FIELD_SLUG_SIZE = 100;

    // --

    public const string FIELD_PRICE = 'price';

    public const string FIELD_CURRENCY = 'currency';

    public const string FIELD_LANGUAGE = 'language';

    // --

    public const string FIELD_EDITOR_ID = 'editor_id';

    // --

    public const string FIELD_PIVOT = 'pivot';

    // --

    public const string FIELD_CREATED_AT = 'created_at';

    public const string FIELD_UPDATED_AT = 'updated_at';

    public const string FIELD_CLOSED_AT = 'closed_at';

    public const string FIELD_DELETED_AT = 'deleted_at';

    // --- DATE

    public const string DATE_FORMAT = 'datetime:d.m.Y H:i';

    // --- EVENT

    public const string EVENT_BASE_CREATED = 'created';
}
