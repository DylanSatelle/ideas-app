<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

/**
 * WeeklyIdeasDigest - Email template for sending a weekly summary of user ideas
 * 
 * This mailable class prepares and sends a weekly email digest containing:
 * - All ideas created in the last 7 days
 * - Statistics (number of ideas, active days, streak status)
 * - Links to manage ideas and unsubscribe
 * 
 * Uses Laravel's Mailable class to be queued and sent asynchronously.
 */
class WeeklyIdeasDigest extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Constructor - Accepts all data needed to populate the email template
     * 
     * @param string $userName - User's display name
     * @param \DateTimeInterface $fromDate - Start of digest period (7 days ago)
     * @param \DateTimeInterface $toDate - End of digest period (today)
     * @param Collection $ideas - Collection of Idea models from the past week
     * @param int $ideasCreated - Total count of ideas in this period
     * @param int $daysActive - Number of unique days with ideas
     * @param bool $onStreak - Whether user has 2+ consecutive days with ideas
     * @param string $ideasUrl - URL to view all ideas
     * @param string $manageUrl - URL to manage preferences
     * @param string $unsubscribeUrl - URL to unsubscribe from emails
     */
    public function __construct(
        public string $userName,
        public \DateTimeInterface $fromDate,
        public \DateTimeInterface $toDate,
        public Collection $ideas,
        public int $ideasCreated,
        public int $daysActive,
        public bool $onStreak,
        public string $ideasUrl,
        public string $manageUrl,
        public string $unsubscribeUrl,
    ) {}

    /**
     * Build the email - specify subject and view template
     * 
     * The view (emails.weekly-ideas-digest) has access to all public properties
     * and will render them as HTML email content
     */
    public function build(): self
    {
        return $this
            ->subject('Weekly Ideas Digest')
            ->view('emails.weekly-ideas-digest');
    }
}
