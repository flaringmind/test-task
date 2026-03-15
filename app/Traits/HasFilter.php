<?php

namespace App\Traits;

use App\Contracts\FilterInterface;
use Illuminate\Database\Eloquent\Builder;

trait HasFilter
{
    public function scopeFilter(Builder $query, FilterInterface $filter): void
    {
        $filter->applyFilter($query);
    }
}
