<?php

use Laravel\Fortify\FortifyServiceProvider;
use Laravel\Passkeys\PasskeysServiceProvider;
use Mpdf\Mpdf;
use Spatie\Activitylog\ActivitylogServiceProvider;
use Spatie\Backup\BackupServiceProvider;
use Spatie\MediaLibrary\MediaLibraryServiceProvider;
use Spatie\Permission\PermissionServiceProvider;

it('loads core platform packages cleanly on PHP 8.2 and Laravel 12', function () {
    expect(class_exists(PermissionServiceProvider::class))->toBeTrue()
        ->and(class_exists(ActivitylogServiceProvider::class))->toBeTrue()
        ->and(class_exists(MediaLibraryServiceProvider::class))->toBeTrue()
        ->and(class_exists(BackupServiceProvider::class))->toBeTrue()
        ->and(class_exists(FortifyServiceProvider::class))->toBeTrue()
        ->and(class_exists(PasskeysServiceProvider::class))->toBeTrue();
});

it('can instantiate mPDF for resume PDF generation', function () {
    $mpdf = new Mpdf([
        'tempDir' => sys_get_temp_dir(),
    ]);

    expect($mpdf)->toBeInstanceOf(Mpdf::class);
});
