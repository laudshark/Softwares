<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class SqliteMigration
{
    public static function isSqlite(): bool
    {
        return DB::connection()->getDriverName() === 'sqlite';
    }
}
