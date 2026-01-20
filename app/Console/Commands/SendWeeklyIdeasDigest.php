<?php

namespace App\Console\Commands;

use App\Mail\WeeklyIdeasDigest;
use App\Models\Idea;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * SendWeeklyIdeasDigest - Console command to send weekly email digests
 * 
 * This command:
 * 1. Runs via "php artisan ideas:send-weekly-digest" or on a schedule
 * 2. Queries all users who have enabled weekly digest emails
 * 3. For each user, retrieves ideas from the past 7 days
 * 4. Calculates statistics (total ideas, active days, streak status)
 * 5. Sends personalized emails with their weekly summary
 * 
 * Usage:
 * - Manual: php artisan ideas:send-weekly-digest
 * - Scheduled: Add to app/Console/Kernel.php schedule
 */
class SendWeeklyIdeasDigest extends Command
{
    protected $signature = 'ideas:send-weekly-digest';
    protected $description = 'Send weekly digest emails of ideas created in the last 7 days';

    /**
     * Execute the command - process and send weekly digests
     */
    public function handle(): int
    {
        // Set date range for past 7 days
        $to = Carbon::now();
        $from = $to->copy()->subDays(7);

        // Query users who opted in and have a valid email
        // Using chunkById(200) processes users in batches to avoid memory issues
        User::query()
            ->where('weekly_ideas_digest_enabled', true)
            ->whereNotNull('email')
            ->chunkById(200, function ($users) use ($from, $to) {
                foreach ($users as $user) {
                    // Retrieve all ideas created by this user in the past 7 days, sorted by newest first
                    $ideas = Idea::query()
                        ->where('user_id', $user->id)
                        ->where('created_at', '>=', $from)
                        ->orderByDesc('created_at')
                        ->get();

                    // Calculate total number of ideas in this week
                    $ideasCreated = $ideas->count();

                    // Count unique days with at least one idea (e.g., if 3 ideas on Monday, only count 1 day)
                    $daysActive = $ideas
                        ->map(fn ($i) => $i->created_at->toDateString())
                        ->unique()
                        ->count();

                    // Extract unique dates and sort them chronologically
                    // This is used to check for consecutive day streaks
                    $activeDays = $ideas
                        ->map(fn ($i) => $i->created_at->copy()->startOfDay())
                        ->unique(fn ($d) => $d->toDateString())
                        ->sort()
                        ->values();

                    // Calculate current streak: count consecutive days backward from today
                    // Start from today and work backward, counting how many consecutive days have ideas
                    $streak = 0;
                    $cursor = now()->startOfDay();

                    // Create a lookup set of dates with ideas for O(1) checking
                    $activeSet = $activeDays
                        ->map(fn ($d) => $d->toDateString())
                        ->flip();

                    // Count consecutive days going backward from today
                    while ($activeSet->has($cursor->toDateString())) {
                        $streak++;
                        $cursor->subDay();
                    }

                    // User is "on streak" if they have ideas on 2+ consecutive days
                    $onStreak = $streak >= 2;

                    // Send the personalized weekly digest email with all calculated statistics
                    // The email is rendered using the WeeklyIdeasDigest mailable class
                    Mail::to($user->email)->send(
                        new WeeklyIdeasDigest(
                            userName: $user->name ?? 'there',
                            fromDate: $from,
                            toDate: $to,
                            ideas: $ideas,                          // Collection of ideas for the week
                            ideasCreated: $ideasCreated,            // Total count for summary
                            daysActive: $daysActive,                // Unique days metric
                            onStreak: $onStreak,                    // Motivational streak indicator
                            ideasUrl: url('/ideas'),                // Link to view all ideas
                            manageUrl: url('/ideas'),               // TODO: swap to a real settings page
                            unsubscribeUrl: url('/ideas'),          // TODO: swap to a real unsubscribe endpoint
                        )
                    );
                }
            });

        // Command completed successfully
        $this->info('Weekly ideas digest sent.');
        return self::SUCCESS;
    }
}
