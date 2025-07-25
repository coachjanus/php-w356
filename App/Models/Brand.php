<?php

namespace App\Models;

use App\Core\Database\QueryBuilder;

class Brand extends QueryBuilder
{
    public function __construct()
    {
        parent::__construct();
        
    }
    protected $tableName = "brands";
}
