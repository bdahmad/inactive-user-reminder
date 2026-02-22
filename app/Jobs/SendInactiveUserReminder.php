<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;

class SendInactiveUserReminder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $user;
    /**
     * Create a new job instance.
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function handle(): void
    {
        // Simulate sending email / push notification / SMS
        $message = "Hey {$this->user->name}, we miss you! It's been a while since you last logged in.";

        // In real project → Mail::to($this->user)->queue(new ReminderMail(...));
        // or Notification facade

        Log::info('Inactive user reminder sent', [
            'user_id'    => $this->user->id,
            'email'      => $this->user->email,
            'sent_at'    => Carbon::now()->toDateTimeString(),
            'last_login' => $this->user->last_login_at?->toDateTimeString(),
            'message'    => $message,
        ]);

        // Optional: store in database (create reminder_logs table later if needed)
        // ReminderLog::create([...]);
    }
}
