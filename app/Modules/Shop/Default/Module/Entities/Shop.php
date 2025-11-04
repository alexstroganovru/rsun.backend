<?php

declare(strict_types=1);

namespace Shop\Default\Module\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Shop\Default\Database\Factories\ShopFactory;

/**
 * @mixin IdeHelperShop
 */
class Shop extends AbstractEntity
{
    use HasFactory;

    protected $fillable = [];

    protected static function newFactory(): ShopFactory
    {
        return ShopFactory::new();
    }
}
