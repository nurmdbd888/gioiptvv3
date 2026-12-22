<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([
            'tawk_property_id' => '638106cbdaff0e1306d97260',
            'tawk_widget_id' => '1gio0533n',
        ] as $key => $value) {
            $existing = DB::table('settings')->where('key', $key)->value('value');
            if ($existing === null || $existing === '') {
                DB::table('settings')->updateOrInsert(
                    ['key' => $key],
                    ['value' => $value, 'updated_at' => now(), 'created_at' => now()]
                );
            }
        }
    }

    public function down(): void
    {
        DB::table('settings')->whereIn('key', ['tawk_property_id', 'tawk_widget_id'])->delete();
    }
};
