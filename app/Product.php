<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

    public function Brand()
    {
        return $this->belongsTo('App\Brand');
    }

    public function Category()
    {
        return $this->belongsTo('App\Category');
    }
    public function User()
    {
        return $this->belongsTo('App\User');
    }

    /**
     * Apply sorting to product listing queries.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string|null $sort
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeApplySort($query, $sort)
    {
        switch ($sort) {
            case 'price_asc':
                return $query->orderByRaw("COALESCE((SELECT sale_price FROM product_prices WHERE product_prices.product_id = products.id ORDER BY feature DESC, id ASC LIMIT 1), 0) ASC");
            case 'price_desc':
                return $query->orderByRaw("COALESCE((SELECT sale_price FROM product_prices WHERE product_prices.product_id = products.id ORDER BY feature DESC, id ASC LIMIT 1), 0) DESC");
            case 'name_asc':
                return $query->orderBy('title', 'asc');
            case 'name_desc':
                return $query->orderBy('title', 'desc');
            case 'latest':
            default:
                return $query->latest();
        }
    }
}
