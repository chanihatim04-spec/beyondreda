<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment('Build something people enjoy using.');
})->purpose('Display an inspiring quote');
