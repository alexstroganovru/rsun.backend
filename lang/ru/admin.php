<?php

declare(strict_types=1);

use App\Enums\CurrencyEnum;
use Http\Admin\Module\Dictionaries\AdminHttpDictionary;
use Shop\Brand\Module\Dictionaries\BrandDictionary;
use Shop\Category\Module\Dictionaries\CategoryDictionary;
use Shop\Product\Module\Dictionaries\ProductDictionary;

return [
    'default' => [
        'currencies' => [
            'long' => [
                CurrencyEnum::RUB->getSlug() => 'Рубли',
                CurrencyEnum::USD->getSlug() => 'Доллоры',
                CurrencyEnum::EUR->getSlug() => 'Евро',
            ],
            'short' => [
                CurrencyEnum::RUB->getSlug() => 'руб',
                CurrencyEnum::USD->getSlug() => '$',
                CurrencyEnum::EUR->getSlug() => '€',
            ],
        ],
    ],

    'pages' => [
        'dashboard' => [
            'title' => 'Панель управления',
            'titleInMenu' => 'Dashboard',
        ],

        'crm' => [
            'title' => 'CRM',

            'dashboard' => [],

            'order' => [
                'title' => 'Заказы',
            ],
            'request' => [
                'title' => 'Заявки',
            ],
            'client' => [
                'title' => 'Клиенты',

                'customer' => [
                    'title' => 'Покупатели',
                ],
                'company' => [
                    'title' => 'Компании',
                ],
            ],
        ],

        'shop' => [
            'title' => 'Магазин',

            'product' => [
                'title' => 'Товары',

                'buttons' => [
                    'create' => 'Добавить товар',
                    'edit' => 'Редактировать',
                    'detail' => 'Посмотреть',
                    'delete' => 'Удалить',
                    'filters' => 'Фильтры',
                    'massDelete' => 'Удалить выбранные',
                ],
                'fields' => [
                    CategoryDictionary::FIELD_RELATION_ID => [
                        AdminHttpDictionary::FIELD_ATTRIBUTE_LABEL => 'Категория',
                        AdminHttpDictionary::FIELD_ATTRIBUTE_PLACEHOLDER => 'Выберите категорию...',
                    ],
                    BrandDictionary::FIELD_RELATION_ID => [
                        AdminHttpDictionary::FIELD_ATTRIBUTE_LABEL => 'Производитель',
                        AdminHttpDictionary::FIELD_ATTRIBUTE_PLACEHOLDER => 'Выберите производителя...',
                    ],

                    ProductDictionary::FIELD_TITLE => [
                        AdminHttpDictionary::FIELD_ATTRIBUTE_LABEL => 'Название товара',
                    ],
                    ProductDictionary::FIELD_VARIANT => [
                        AdminHttpDictionary::FIELD_ATTRIBUTE_LABEL => 'Вариант',
                    ],

                    ProductDictionary::FIELD_ARTICLE => [
                        AdminHttpDictionary::FIELD_ATTRIBUTE_LABEL => 'Артикул',
                    ],

                    ProductDictionary::FIELD_ANNOTATION => [
                        AdminHttpDictionary::FIELD_ATTRIBUTE_LABEL => 'Аннотация',
                    ],
                    ProductDictionary::FIELD_DESCRIPTION => [
                        AdminHttpDictionary::FIELD_ATTRIBUTE_LABEL => 'Описание',
                        AdminHttpDictionary::FIELD_ATTRIBUTE_HINT => '(формат <b>markdown</b>)',
                    ],
                    ProductDictionary::FIELD_TEMP_DESCRIPTION_FILE => [
                        AdminHttpDictionary::FIELD_ATTRIBUTE_HINT => 'Вы можете загрузить описание в формате <b>.md</b>',
                    ],

                    ProductDictionary::FIELD_UNIT => [
                        AdminHttpDictionary::FIELD_ATTRIBUTE_LABEL => 'Ед. измерения',
                    ],

                    ProductDictionary::FIELD_MINIMAL => [
                        AdminHttpDictionary::FIELD_ATTRIBUTE_LABEL => 'Мин. объем',
                    ],

                    ProductDictionary::FIELD_PRICE => [
                        AdminHttpDictionary::FIELD_ATTRIBUTE_LABEL => 'Цена',
                    ],
                    ProductDictionary::FIELD_CURRENCY => [
                        AdminHttpDictionary::FIELD_ATTRIBUTE_LABEL => 'Валюта',
                    ],
                ],

                'index' => [
                    'title' => 'Список товаров',
                ],
                'detail' => [
                    'title' => 'Просмотр товара',
                ],
                'form' => [
                    'add' => [
                        'title' => 'Добавление товара',
                        'titleWithParent' => 'Добавление подтовара <small>к "<b>:parent</b>"</small>',
                    ],
                    'edit' => [
                        'title' => 'Редактирование товара',
                    ],
                ],
            ],
            'category' => [
                'title' => 'Категории',

                'buttons' => [
                    'create' => 'Добавить категорию',
                    'edit' => 'Редактировать',
                    'detail' => 'Посмотреть',
                    'delete' => 'Удалить',
                    'filters' => 'Фильтры',
                    'massDelete' => 'Удалить выбранные',
                ],
                'fields' => [
                    CategoryDictionary::FIELD_TITLE => [
                        AdminHttpDictionary::FIELD_ATTRIBUTE_LABEL => 'Название категории',
                    ],
                    CategoryDictionary::FIELD_SLUG => [
                        AdminHttpDictionary::FIELD_ATTRIBUTE_PLACEHOLDER => 'slug',
                    ],

                    CategoryDictionary::FIELD_ANNOTATION => [
                        AdminHttpDictionary::FIELD_ATTRIBUTE_LABEL => 'Аннотация',
                    ],
                    CategoryDictionary::FIELD_DESCRIPTION => [
                        AdminHttpDictionary::FIELD_ATTRIBUTE_LABEL => 'Описание',
                        AdminHttpDictionary::FIELD_ATTRIBUTE_HINT => '(формат <b>markdown</b>)',
                    ],
                    CategoryDictionary::FIELD_TEMP_DESCRIPTION_FILE => [
                        AdminHttpDictionary::FIELD_ATTRIBUTE_HINT => 'Вы можете загрузить описание в формате <b>.md</b>',
                    ],
                ],

                'index' => [
                    'title' => 'Список категорий',
                ],
                'detail' => [
                    'title' => 'Просмотр категории',
                ],
                'form' => [
                    'add' => [
                        'title' => 'Добавление категории',
                        'titleWithParent' => 'Добавление подкатегории <small>к "<b>:parent</b>"</small>',
                    ],
                    'edit' => [
                        'title' => 'Редактирование категории',
                    ],
                ],
            ],
            'brand' => [
                'title' => 'Бренды',
            ],
            'coupon' => [
                'title' => 'Купоны',
            ],
            'discount' => [
                'title' => 'Скидки',
            ],
        ],
        'payment' => [
            'title' => 'Платежи',

            'payment' => [
                'title' => 'Платежи',
            ],
            'invoice' => [
                'title' => 'Счета',
            ],
        ],
        'warehouse' => [
            'title' => 'Склады',

            'warehouse' => [
                'title' => 'Склады',
            ],
            'product' => [
                'title' => 'Товары на складе',
            ],
        ],

        'setting' => [
            'title' => 'Настройки',

            'base' => [
                'title' => 'Общие настройки',
            ],
            'component' => [
                'title' => 'Компонент',
            ],
            'user' => [
                'title' => 'Пользователи',

                'user' => [
                    'title' => 'Список пользователей',
                ],
                'role' => [
                    'title' => 'Роли',
                ],
            ],
        ],
    ],
];
