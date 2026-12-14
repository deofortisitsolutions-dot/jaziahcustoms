<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('shiftledger:about', function () { $this->info('ShiftLedger: attendance, payroll, sales and cash management.'); })->purpose('Show application information');
