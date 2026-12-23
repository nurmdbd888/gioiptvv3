<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('settings')
            ->where('key', 'tawk_widget_id')
            ->whereIn('value', ['', 'default'])
            ->update(['value' => '1gio0533n', 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('settings')
            ->where('key', 'tawk_widget_id')
            ->where('value', '1gio0533n')
            ->update(['value' => 'default', 'updated_at' => now()]);
    }
};
