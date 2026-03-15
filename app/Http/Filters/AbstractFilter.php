<?php

namespace App\Http\Filters;

use App\Contracts\FilterInterface;
use Illuminate\Database\Eloquent\Builder;

abstract class AbstractFilter implements FilterInterface
{
    public function __construct(private array $params = [])
    {}

    abstract public function getCallbacks(): array;

    public function applyFilter(Builder $query): void
    {
        foreach ($this->getCallbacks() as $key => $callback) {
            if(isset($this->params[$key])) {
                $this->$callback($query, $this->params[$key]);
            }
        }
    }
}
