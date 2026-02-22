# Inactive User Reminder - Laravel Application

Detects users inactive for 7 days (configurable) and queues reminders.

## Features
- Tracks last login.
- Configurable via .env.
- Prevents duplicates using cache.
- Queues + scheduler.
- Logs reminders.

## Requirements
- PHP 8.2+
- Laravel 11/12
- MySQL

## Installation
1. Clone: `git clone https://github.com/yourusername/inactive-user-reminder.git`
2. `cd inactive-user-reminder`
3. `composer install`
4. `cp .env.example .env` (configure DB)
5. `php artisan key:generate`
6. `php artisan migrate`
7. Add to .env: `REMINDER_INACTIVE_DAYS=7`, `QUEUE_CONNECTION=database`

## How to Run the Scheduler
- Local: `php artisan schedule:work`

## How to Run the Queue Worker
- `php artisan queue:work`

## Testing
- Manual: `php artisan users:send-inactivity-reminder`
- Check logs: `storage/logs/laravel.log`


