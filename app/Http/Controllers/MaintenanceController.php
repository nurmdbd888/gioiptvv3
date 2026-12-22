<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MaintenanceController extends Controller
{
    public function index(Request $request)
    {
        $unlocked = $this->isUnlocked($request);
        $checks = $unlocked ? $this->checks() : [];

        return view('maintenance', compact('unlocked', 'checks'));
    }

    public function unlock(Request $request)
    {
        $data = $request->validate([
            'token' => ['required', 'string', 'max:255'],
        ]);
        $configured = (string) config('gio.maintenance_token');

        if ($configured === '' || ! hash_equals($configured, trim($data['token']))) {
            return back()->withErrors(['token' => 'The maintenance token is invalid or not configured.']);
        }

        $request->session()->put('maintenance_unlocked_at', now()->timestamp);
        return redirect()->route('maintenance')->with('status', 'Maintenance access unlocked for 30 minutes.');
    }

    public function migrate(Request $request)
    {
        abort_unless($this->isUnlocked($request), 403);

        try {
            Artisan::call('migrate', ['--force' => true, '--no-interaction' => true]);
            $output = trim(Artisan::output());
            Artisan::call('optimize:clear');

            return back()->with('status', $output ?: 'Database is already up to date. Application caches were cleared.');
        } catch (\Throwable $e) {
            Log::error('Maintenance migration failed', ['exception' => $e]);
            return back()->with('error', 'Migration failed. Check storage/logs/laravel.log for details.');
        }
    }

    public function clearCaches(Request $request)
    {
        abort_unless($this->isUnlocked($request), 403);
        Artisan::call('optimize:clear');
        return back()->with('status', 'Application caches cleared.');
    }

    private function isUnlocked(Request $request): bool
    {
        $at = (int) $request->session()->get('maintenance_unlocked_at', 0);
        return $at > 0 && now()->timestamp - $at < 1800;
    }

    private function checks(): array
    {
        $checks = [];
        try {
            DB::connection()->getPdo();
            $checks[] = ['label' => 'Database connection', 'status' => 'ok', 'detail' => 'Database connection is healthy.'];
        } catch (\Throwable $e) {
            $checks[] = ['label' => 'Database connection', 'status' => 'error', 'detail' => 'Unable to connect to the configured database.'];
        }

        $checks[] = [
            'label' => 'Application key',
            'status' => filled(config('app.key')) ? 'ok' : 'error',
            'detail' => filled(config('app.key')) ? 'APP_KEY is configured.' : 'Set APP_KEY before using sessions or encrypted data.',
        ];

        foreach (['pdo', 'pdo_mysql', 'mbstring', 'openssl', 'fileinfo', 'xml', 'curl'] as $extension) {
            $checks[] = [
                'label' => 'PHP extension: ' . $extension,
                'status' => extension_loaded($extension) ? 'ok' : 'error',
                'detail' => extension_loaded($extension) ? 'Extension is loaded.' : 'Extension is missing.',
            ];
        }

        foreach ([storage_path(), storage_path('logs'), base_path('bootstrap/cache')] as $directory) {
            $checks[] = [
                'label' => 'Writable: ' . basename($directory),
                'status' => is_dir($directory) && is_writable($directory) ? 'ok' : 'error',
                'detail' => is_dir($directory) && is_writable($directory) ? 'Directory is writable.' : 'Create the directory and grant write access.',
            ];
        }

        return $checks;
    }
}
