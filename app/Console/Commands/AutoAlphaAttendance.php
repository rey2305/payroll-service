<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Employee;
use App\Models\Attendance;
use Carbon\Carbon;

class AutoAlphaAttendance extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'attendance:auto-alpha';

    /**
     * The console command description.
     */
    protected $description = 'Auto create alpha attendance for employees who did not check in';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today()->toDateString();

        $employees = Employee::all();

        foreach ($employees as $employee) {

            $alreadyAttendance = Attendance::where('employee_id', $employee->id)
                ->whereDate('date', $today)
                ->exists();

            if (!$alreadyAttendance) {

                Attendance::create([
                    'employee_id' => $employee->id,
                    'date' => $today,
                    'status' => 'alpha',
                ]);

                $this->info("Alpha created for: " . $employee->nama);
            }
        }

        $this->info('Auto alpha completed.');
    }
}