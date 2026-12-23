<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SystemHealthController extends Controller
{
    public function index()
    {
        $checks = [];
        try {
            DB::connection()->getPdo();
            $checks[] = ['label' => 'Database connection', 'status' => 'ok', 'detail' => DB::connection()->getDriverName() . ' connection is healthy.'];
        } catch (\Throwable $e) {
            $checks[] = ['label' => 'Database connection', 'status' => 'error', 'detail' => 'Unable to connect to the configured database.'];
        }
        $checks[] = ['label' => 'PHP runtime', 'status' => version_compare(PHP_VERSION, '8.4.0', '>=') ? 'ok' : 'warning', 'detail' => PHP_VERSION . (version_compare(PHP_VERSION, '8.4.0', '>=') ? ' meets the current runtime requirement.' : ' is below the recommended 8.4 runtime.')];
        $checks[] = ['label' => 'Application key', 'status' => filled(config('app.key')) ? 'ok' : 'error', 'detail' => filled(config('app.key')) ? 'Encryption key is configured.' : 'Set APP_KEY before using encrypted mail payloads.'];
        $checks[] = ['label' => 'Production debug mode', 'status' => config('app.debug') ? 'warning' : 'ok', 'detail' => config('app.debug') ? 'Debug mode is enabled; disable it before production deployment.' : 'Debug mode is disabled.'];
        $mailReady = Settings::get('zeptomail_token') && Settings::get('zeptomail_from_email');
        $checks[] = ['label' => 'ZeptoMail', 'status' => $mailReady ? 'ok' : 'warning', 'detail' => $mailReady ? 'Token and sender are configured.' : 'Configure token and verified sender in Settings > Email.'];
        $tawkReady = Settings::get('tawk_property_id') && Settings::get('tawk_widget_id') && Settings::get('tawk_widget_id') !== 'default';
        $checks[] = ['label' => 'Tawk.to widget', 'status' => $tawkReady ? 'ok' : 'warning', 'detail' => $tawkReady ? 'Property and widget IDs are configured.' : 'Configure both Tawk.to IDs in Settings > Integrations.'];
        foreach ([storage_path('logs'), public_path('uploads')] as $directory) {
            $writable = is_dir($directory) && is_writable($directory);
            $checks[] = ['label' => 'Writable: ' . basename($directory), 'status' => $writable ? 'ok' : 'warning', 'detail' => $writable ? 'Directory is writable.' : 'Create the directory and grant the web process write access.'];
        }
        return view('admin.system-health', compact('checks'));
    }

    /** Run only the application's pending migrations from the protected admin area. */
    public function migrate(Request $request)
    {
        $request->validate([
            'confirmation' => ['required', 'in:MIGRATE'],
        ]);

        try {
            Artisan::call('migrate', ['--force' => true]);
            $migrationOutput = trim(Artisan::output());

            Artisan::call('optimize:clear');
            Artisan::call('config:cache');
            Artisan::call('view:cache');

            return back()->with('status', $migrationOutput ?: 'Database is already up to date. Application caches were refreshed.');
        } catch (\Throwable $e) {
            Log::error('Admin migration failed', ['exception' => $e]);
            return back()->with('error', 'Migration failed. Check the application log or contact your hosting provider. No arbitrary commands were executed.');
        }
    }
}
