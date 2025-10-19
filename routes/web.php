<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/stream', function () {
    return response()->stream(function (): void {
        foreach (['developer', 'admin'] as $string) {
            echo $string;
            // ob_flush() only works if output_buffering is enabled
            // ob_flush();
            flush();
            sleep(2); // Simulate delay between chunks...
        }
    }, 200, ['X-Accel-Buffering' => 'no', 'Content-Type' => 'application/pdf', 'Content-Disposition' => 'attachment; filename="file name.jpg"']);
});