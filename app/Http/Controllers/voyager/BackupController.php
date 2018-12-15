<?php

namespace App\Http\Controllers\voyager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Filesystem\Filesystem;

class BackupController extends Controller
{
    public function backup()
    {
    	$backupPath = Storage::disk('local')->getAdapter()->getPathPrefix().'/K--rkortsporten';

    	// Delete all backups
    	$file = new Filesystem;
		$file->cleanDirectory($backupPath);

    	Artisan::call('backup:run');
    	$backups = scandir($backupPath, SCANDIR_SORT_DESCENDING);
		$newest_backup = $backups[0];
		return response()->download(storage_path("app/K--rkortsporten/{$newest_backup}"));
    }
}
