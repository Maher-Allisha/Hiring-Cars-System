<?php

namespace App\Console\Commands;

use App\Models\Admin;
use App\Models\Car;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckInsuranceExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:insurance-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for cars with insurance expiring within a week';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $cars = Car::query()->where('expiry_date', '<=', Carbon::now()->addWeek())->get();
        $admin = Admin::query()->where('id','=', 1)->first();

        if ($cars->isEmpty()) {
            Log::info('No cars with expiring insurance found.');
            return;
        }

        if (!$admin) {
            Log::error('No admin found.');
            return;
        }
//        $admin = Auth::guard('admin')->user()->id;

        foreach ($cars as $car) {
            $message = "The insurance for car {$car->name} is expiring soon.";

            // Check if a notification already exists
            $existingNotification = Notification::where('admin_id', $admin->id)
                ->where('message', $message)
                ->where('created_at', '>=', Carbon::now()->subWeek())
                ->first();

            if (!$existingNotification) {
                Notification::create([
                    'admin_id' => $admin->id,
                    'message' => $message,
                ]);

                Log::info("Notification created for car: {$car->name}");
            } else {
                Log::info("Notification already exists for car: {$car->name}");
            }
        }
    }
}
