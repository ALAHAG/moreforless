<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Move the launch to the end of the month rather than mid-morning on
        // the last day. Only if it is still the value we shipped.
        if (Setting::get('site.launch_at') === '2026-08-31 09:00') {
            Setting::put('site.launch_at', '2026-08-31 23:59');
        }

        // Whether the hold expires on its own at that moment.
        //
        // Default false, deliberately: a countdown reaching zero should not put
        // a half-filled catalogue live on its own. Turning this on is a
        // decision, not a side effect of time passing.
        Setting::putMissing([
            'site.auto_launch' => false,
        ]);
    }

    public function down(): void
    {
        Setting::query()->where('key', 'site.auto_launch')->delete();
    }
};
