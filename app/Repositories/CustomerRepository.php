<?php

namespace App\Repositories;

use App\Models\Customer;

class CustomerRepository
{
    public function getOrCreate(array $where, array $data): Customer
    {
        return Customer::firstOrCreate($where, $data);
    }
}
