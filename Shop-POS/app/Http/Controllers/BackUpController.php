<?php

namespace App\Http\Controllers;

use App\Utils\Util;
use DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Log;
use Storage;
use Throwable;
use ZipArchive;

class BackUpController extends Controller
{
    /**
     * All Utils instance.
     */
    protected $commonUtil;

    public function __construct(Util $commonUtil)
    {
        $this->commonUtil = $commonUtil;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (! auth()->user()->can('backup')) {
            abort(403, 'Unauthorized action.');
        }

        $disk = Storage::disk(config('backup.backup.destination.disks')[0]);

        $files = $disk->files(config('backup.backup.name'));

        $backups = [];
        // make an array of backup files, with their filesize and creation date
        foreach ($files as $k => $f) {
            // only take the zip files into account
            if (substr($f, -4) == '.zip' && $disk->exists($f)) {
                $backups[] = [
                    'file_path' => $f,
                    'file_name' => str_replace(str_replace('\\', '/', config('backup.backup.name')).'/', '', $f),
                    'file_size' => $disk->size($f),
                    'last_modified' => $disk->lastModified($f),
                ];
            }
        }
        // reverse the backups, so the newest one would be on top
        $backups = array_reverse($backups);

        $cron_job_command = $this->commonUtil->getCronJobCommand();
        
        // $backup_clean_cron_job_command = $this->commonUtil->getBackupCleanCronJobCommand();

        return view('backup.index')
            ->with(compact('backups', 'cron_job_command'));
    }

    /**
     * Create a resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (! auth()->user()->can('backup')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            //Disable in demo
            $notAllowed = $this->commonUtil->notAllowedInDemo();
            if (! empty($notAllowed)) {
                return $notAllowed;
            }

            // start the backup process
            $exitCode = Artisan::call('backup:run');
            $commandOutput = trim(Artisan::output());

            if ($exitCode !== 0) {
                throw new \RuntimeException($commandOutput ?: 'Backup creation failed.');
            }

            // log the results
            Log::info("Backpack\BackupManager -- new backup started from admin interface \r\n".$commandOutput);

            $output = ['success' => 1,
                'msg' => __('lang_v1.create_new_backup').' '.__('lang_v1.success'),
            ];
        } catch (Throwable $e) {
            Log::error('Backup creation failed', ['message' => $e->getMessage()]);

            $output = ['success' => 0,
                'msg' => $e->getMessage(),
            ];
        }

        return back()->with('status', $output);
    }

    /**
     * Restore a backup zip file.
     *
     * This desktop build restores the SQLite database, uploads and custom views
     * from the selected backup archive.
     *
     * @return \Illuminate\Http\Response
     */
    public function restore($file_name)
    {
        if (! auth()->user()->can('backup')) {
            abort(403, 'Unauthorized action.');
        }

        $tempPath = null;

        try {
            $notAllowed = $this->commonUtil->notAllowedInDemo();
            if (! empty($notAllowed)) {
                return $notAllowed;
            }

            $diskName = config('backup.backup.destination.disks')[0];
            $disk = Storage::disk($diskName);
            $file = config('backup.backup.name').'/'.$file_name;

            if (! $disk->exists($file)) {
                abort(404, "The backup file doesn't exist.");
            }

            $archivePath = $disk->path($file);
            $tempPath = storage_path('app/backup-restore-temp/'.Str::uuid()->toString());
            File::ensureDirectoryExists($tempPath);

            $zip = new ZipArchive;
            if ($zip->open($archivePath) !== true) {
                throw new \RuntimeException('Unable to open the selected backup package.');
            }

            if (! $zip->extractTo($tempPath)) {
                $zip->close();
                throw new \RuntimeException('Unable to extract the selected backup package.');
            }
            $zip->close();

            $restoredTargets = [];

            $sqliteDatabase = config('database.connections.sqlite.database');
            if (! empty($sqliteDatabase)) {
                $isAbsoluteWindowsPath = preg_match('/^[A-Za-z]:[\\\\\\/]/', $sqliteDatabase) === 1;
                $isAbsoluteUnixPath = str_starts_with($sqliteDatabase, DIRECTORY_SEPARATOR);
                $databaseTarget = ($isAbsoluteWindowsPath || $isAbsoluteUnixPath)
                    ? $sqliteDatabase
                    : base_path($sqliteDatabase);
                $databaseRelative = ltrim(str_replace(base_path(), '', $databaseTarget), '\\/');
                $databaseSource = $tempPath.DIRECTORY_SEPARATOR.str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $databaseRelative);

                if (File::exists($databaseSource)) {
                    DB::disconnect(config('database.default'));
                    DB::purge(config('database.default'));

                    File::ensureDirectoryExists(dirname($databaseTarget));
                    File::copy($databaseSource, $databaseTarget);
                    $restoredTargets[] = 'database';
                }
            }

            $uploadsSource = $tempPath.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.'uploads';
            if (File::isDirectory($uploadsSource)) {
                if (File::isDirectory(public_path('uploads'))) {
                    File::deleteDirectory(public_path('uploads'));
                }

                File::ensureDirectoryExists(public_path('uploads'));
                File::copyDirectory($uploadsSource, public_path('uploads'));
                $restoredTargets[] = 'uploads';
            }

            $customViewsSource = $tempPath.DIRECTORY_SEPARATOR.'custom_views';
            if (File::isDirectory($customViewsSource)) {
                if (File::isDirectory(base_path('custom_views'))) {
                    File::deleteDirectory(base_path('custom_views'));
                }

                File::copyDirectory($customViewsSource, base_path('custom_views'));
                $restoredTargets[] = 'custom views';
            }

            if (empty($restoredTargets)) {
                throw new \RuntimeException('No restorable database or upload files were found in this backup.');
            }

            $output = [
                'success' => 1,
                'msg' => 'Backup restored successfully: '.implode(', ', $restoredTargets).'.',
            ];
        } catch (Throwable $e) {
            Log::error('Backup restore failed', ['message' => $e->getMessage()]);

            $output = [
                'success' => 0,
                'msg' => $e->getMessage(),
            ];
        } finally {
            if (! empty($tempPath) && File::isDirectory($tempPath)) {
                File::deleteDirectory($tempPath);
            }
        }

        return redirect()->action([self::class, 'index'])->with('status', $output);
    }

    /**
     * Downloads a backup zip file.
     *
     * TODO: make it work no matter the flysystem driver (S3 Bucket, etc).
     */
    public function download($file_name)
    {
        if (! auth()->user()->can('backup')) {
            abort(403, 'Unauthorized action.');
        }

        //Disable in demo
        if (config('app.env') == 'demo') {
            $output = ['success' => 0,
                'msg' => 'Feature disabled in demo!!',
            ];

            return back()->with('status', $output);
        }

        $file = config('backup.backup.name').'/'.$file_name;
        $disk = Storage::disk(config('backup.backup.destination.disks')[0]);
        if ($disk->exists($file)) {
            $fs = Storage::disk(config('backup.backup.destination.disks')[0])->getDriver();
            $stream = $fs->readStream($file);
            //var_dump($fs->size($file));exit;

            return \Response::stream(function () use ($stream) {
                fpassthru($stream);
            }, 200, [
                'Content-Type' => $fs->mimeType($file),
                //'Content-Length' => $fs->getSize($file),
                'Content-disposition' => 'attachment; filename="'.basename($file).'"',
            ]);
        } else {
            abort(404, "The backup file doesn't exist.");
        }
    }

    /**
     * Deletes a backup file.
     */
    public function delete($file_name)
    {
        
        if (! auth()->user()->can('backup')) {
            abort(403, 'Unauthorized action.');
        }

        //Disable in demo
        if (config('app.env') == 'demo') {
            $output = ['success' => 0,
                'msg' => 'Feature disabled in demo!!',
            ];

            return back()->with('status', $output);
        }

        $disk = Storage::disk(config('backup.backup.destination.disks')[0]);
        if ($disk->exists(config('backup.backup.name').'/'.$file_name)) {
            $disk->delete(config('backup.backup.name').'/'.$file_name);

            return redirect()->back();
        } else {
            abort(404, "The backup file doesn't exist.");
        }
    }
}
