<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use App\Models\User;
use App\Jobs\SendInactiveUserReminder;
use Carbon\Carbon;

class SendRemindersToInactiveUsers extends Command
{
    protected $signature = 'reminders:inactive-users';
    protected $description = 'Find inactive users and queue reminder jobs';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = config('reminder.inactive_after_days', 7);
        $threshold = Carbon::now()->subDays($days);

        // Get users inactive for at least X days who logged in at least once
        $users = User::query()
            ->whereNotNull('last_login_at')
            ->where('last_login_at', '<=', $threshold)
            ->get(['id', 'name', 'email', 'last_login_at']);

        $this->info("Found {$users->count()} inactive users (threshold: {$threshold->toDateString()})");

        $processed = 0;

        foreach ($users as $user) {
            // Daily lock per user → prevents double queuing on the same day
            $cacheKey = "reminder-sent:{$user->id}:" . now()->format('Y-m-d');

            if (Cache::has($cacheKey)) {
                $this->line("  Skipping user {$user->id} — already processed today");
                continue;
            }

            SendInactiveUserReminder::dispatch($user);

            // Set 24h lock
            Cache::put($cacheKey, true, now()->addDay());

            $processed++;
            $this->line("  Queued reminder for user {$user->id} ({$user->email})");
        }

        $this->info("Queued $processed reminder jobs.");
    }
}
