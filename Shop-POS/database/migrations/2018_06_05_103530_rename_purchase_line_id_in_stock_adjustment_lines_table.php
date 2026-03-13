<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (! Schema::hasColumn('stock_adjustment_lines', 'purchase_line_id')) {
            return;
        }

        if (\App\Support\SqliteMigration::isSqlite()) {
            DB::statement('ALTER TABLE stock_adjustment_lines RENAME COLUMN purchase_line_id TO removed_purchase_line');
        } else {
            DB::statement('ALTER TABLE stock_adjustment_lines CHANGE COLUMN purchase_line_id removed_purchase_line INT(11) DEFAULT NULL');
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
