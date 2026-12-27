<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Inertia\Inertia;
use Inertia\Response;

class SystemSettingsController extends Controller
{
    public function edit(Request $request): Response
    {
        $saved = SiteSetting::getValue('system_settings', []);
        $lastBackup = SiteSetting::getValue('last_backup', []);

        $backupFormatted = null;
        if (! empty($lastBackup['status'])) {
            $ranAtFormatted = null;
            if (! empty($lastBackup['ran_at'])) {
                try {
                    $ranAtFormatted = Carbon::parse((string) $lastBackup['ran_at'])
                        ->timezone('Asia/Dhaka')
                        ->format('M j, Y · H:i');
                } catch (\Throwable) {
                    $ranAtFormatted = (string) $lastBackup['ran_at'];
                }
            }

            $backupFormatted = [
                'status' => (string) $lastBackup['status'],
                'disk' => $lastBackup['disk'] ?? null,
                'path' => $lastBackup['path'] ?? null,
                'ran_at' => $ranAtFormatted,
                'message' => $lastBackup['message'] ?? null,
            ];
        }

        return Inertia::render('control/system/Settings', [
            'settings' => [
                'site_name' => (string) ($saved['site_name'] ?? 'SHOVON'),
                'footer_tagline' => (string) ($saved['footer_tagline'] ?? 'Johirul Islam Shovon — Full-Stack Digital Professional, Dhaka, Bangladesh.'),
                'analytics_enabled' => (bool) ($saved['analytics_enabled'] ?? true),
                'contact_form_enabled' => (bool) ($saved['contact_form_enabled'] ?? true),
                'force_noindex' => (bool) ($saved['force_noindex'] ?? false),
            ],
            'environment' => [
                'app_env' => app()->environment(),
                'app_url' => (string) config('app.url'),
                'is_https' => $request->isSecure(),
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'db_connection' => (string) config('database.default'),
                'queue_connection' => (string) config('queue.default'),
                'mail_mailer' => (string) config('mail.default'),
                'proc_open_available' => function_exists('proc_open'),
                'backup_disks' => implode(', ', (array) config('backup.backup.destination.disks', ['local'])),
            ],
            'lastBackup' => $backupFormatted,
            'status' => $request->session()->get('status'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:60'],
            'footer_tagline' => ['nullable', 'string', 'max:180'],
            'analytics_enabled' => ['required', 'boolean'],
            'contact_form_enabled' => ['required', 'boolean'],
            'force_noindex' => ['required', 'boolean'],
        ]);

        SiteSetting::setValue('system_settings', [
            'site_name' => trim($validated['site_name']),
            'footer_tagline' => trim((string) ($validated['footer_tagline'] ?? '')),
            'analytics_enabled' => (bool) $validated['analytics_enabled'],
            'contact_form_enabled' => (bool) $validated['contact_form_enabled'],
            'force_noindex' => (bool) $validated['force_noindex'],
        ]);

        activity('system')
            ->causedBy($request->user())
            ->log('Updated global system settings');

        return back()->with('status', 'System settings saved.');
    }

    public function runBackup(): RedirectResponse
    {
        $exitCode = Artisan::call('shovon:backup-db', ['--verify' => true]);

        if ($exitCode !== 0) {
            return back()->withErrors([
                'backup' => 'Backup command failed. Check storage permissions and database connection.',
            ]);
        }

        return back()->with('status', 'Database backup created and verified.');
    }
}
