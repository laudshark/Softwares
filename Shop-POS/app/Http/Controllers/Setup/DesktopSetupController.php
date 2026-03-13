<?php

namespace App\Http\Controllers\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class DesktopSetupController extends Controller
{
    public function bootstrap()
    {
        if (! isDesktopAutoSetupEnabled()) {
            abort(404);
        }

        if (! isAppConfigured()) {
            return redirect()->route('install.index');
        }

        if (! needsDesktopBootstrap()) {
            return redirect()->route(isInitialOwnerSetupPending() ? 'business.getRegister' : 'login');
        }

        try {
            $this->prepareDatabase();
            $this->runBootstrapCommands();
        } catch (\Throwable $e) {
            \Log::error('Desktop setup failed', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->view('setup.desktop-bootstrap-error', [
                'message' => 'Desktop setup failed. Check the database configuration and application logs, then reload this page.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }

        return redirect()->route('business.getRegister')->with('status', [
            'success' => 1,
            'msg' => 'Application initialized. Create the administrator account to continue.',
        ]);
    }

    private function prepareDatabase(): void
    {
        $connection = config('database.default');

        if ($connection === 'sqlite') {
            $database = config('database.connections.sqlite.database');

            if ($database !== ':memory:') {
                $directory = dirname($database);

                if (! is_dir($directory)) {
                    mkdir($directory, 0777, true);
                }

                if (! file_exists($database)) {
                    touch($database);
                }

                if (! is_writable($database)) {
                    throw new \RuntimeException("SQLite database file is not writable: {$database}");
                }
            }
        }

        DB::purge($connection);
        DB::reconnect($connection);
    }

    private function runBootstrapCommands(): void
    {
        ini_set('max_execution_time', '0');
        ini_set('memory_limit', '512M');

        Artisan::call('config:clear');
        Artisan::call('cache:clear');

        if (DB::connection()->getDriverName() !== 'sqlite') {
            DB::statement('SET default_storage_engine=INNODB;');
        }

        Artisan::call('migrate:fresh', ['--force' => true]);
        Artisan::call('db:seed', ['--force' => true]);
    }
}
