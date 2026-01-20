<?php

namespace App\Livewire;

use App\Models\Idea;
use Carbon\Carbon;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
/**
 * Ideas - Livewire component for managing ideas
 * 
 * This component handles:
 * - Creating new ideas with title, description, tags, blockers, and date
 * - Editing existing ideas
 * - Filtering ideas by tags (all ideas or specific tag)
 * - Enabling/disabling weekly digest emails
 * - Multi-tag support (comma-separated, case-insensitive)
 * 
 * State is managed reactively - form inputs auto-bind to properties via wire:model
 */
class Ideas extends Component
{
    // Tag filtering: 'all' shows all ideas, otherwise shows ideas with that specific tag
    public string $activeTag = 'all';

    // Controls visibility of the "create idea" modal
    public bool $showModal = false;

    // Form fields for creating a new idea
    public string $ideaText = '';      // Main idea description
    public string $title = '';         // Idea title
    public string $tag = '';           // Comma-separated tags (e.g. "laravel,ux")
    public string $blockers = '';      // Optional challenges/blockers
    public string $date = '';          // Date idea was created (defaults to today)

    // Controls visibility of the "edit idea" modal
    public bool $showEditModal = false;
    public string $inspoQuote = 'Care about people’s approval and you will be their prisoner.';
public string $inspoAuthor = 'Lao Tzu';

    // ID of the idea currently being edited (null if no edit in progress)
    public ?int $editingIdeaId = null;

    // Form fields for editing an existing idea (populated when modal opens)
    public string $editTitle = '';
    public string $editIdea = '';
    public string $editTag = '';

    /**
     * Open the edit modal and populate it with the idea's current data
     */
    public function openEditModal(int $ideaId): void
    {
        $idea = Idea::findOrFail($ideaId);

        // Store the ID so we know which idea to update on save
        $this->editingIdeaId = $idea->id;
        // Pre-populate form fields with existing data
        $this->editTitle = $idea->title ?? '';
        $this->editIdea  = $idea->idea ?? '';
        $this->editTag   = $idea->tag ?? '';

        $this->showEditModal = true;
    }

    /**
     * Close the edit modal and clear all edit-related state
     */
    public function closeEditModal(): void
    {
        // Reset all edit-related properties to their defaults
        $this->reset([
            'showEditModal',
            'editingIdeaId',
            'editTitle',
            'editIdea',
            'editTag',
        ]);
    }
/**
     * Parse comma-separated tags into an array
     * 
     * Handles:
     * - Splitting on commas
     * - Trimming whitespace
     * - Removing empty values
     * - Converting to lowercase for case-insensitive comparison
     * - Removing duplicates
     * 
     * @param string|null $raw - Raw tag input (e.g. "Laravel, UX, networking")
     * @return array - Cleaned array of tags (e.g. ["laravel", "ux", "networking"])
     */
    private function parseTags(?string $raw): array
    {
        $raw = (string) $raw;

        $tags = collect(explode(',', $raw))
            ->map(fn ($t) => trim($t))              // Remove whitespace
            ->filter()                              // Remove empty strings
            ->map(fn ($t) => mb_strtolower($t))     // Normalize to lowercase
            ->unique()                              // Remove duplicates
            ->values()                              // Reindex array
        ->all();

    return $tags;
}

/**
     * Convert user input into normalized storage format
     * 
     * Stores tags as "tag1,tag2,tag3" (no spaces) so we can use SQL LIKE matching
     * for filtering by individual tags
     * 
     * @param string|null $raw - User input
     * @return string|null - Normalized format or null if no tags
     */
    private function normalizeTagsString(?string $raw): ?string
    {
        $tags = $this->parseTags($raw);

        // Store as comma-separated without spaces for reliable SQL matching
    return count($tags) ? implode(',', $tags) : null;
}

    /**
     * Convert stored tag string back into an array for display
     * 
     * @param string|null $stored - Stored format (e.g. "laravel,ux,networking")
     * @return array - Array of tags
     */
    public function tagsArray(?string $stored): array
    {
        // Parse the stored comma-separated format back into an array
        return $this->parseTags($stored);
    }
    /**
     * Update an existing idea with new data
     * 
     * Validates input, normalizes tags, and saves changes to database
     */
    public function updateIdea(): void
    {
        // Ensure we have an idea ID to update
        if (!$this->editingIdeaId) {
            return;
        }

        // Validate all input fields
        $this->validate([
            'editTitle' => ['required', 'string', 'max:255'],
            'editIdea'  => ['required', 'string'],
            'editTag'   => ['nullable', 'string', 'max:50'],
        ], [], [
            // Custom attribute names for error messages
            'editTitle' => 'title',
            'editIdea'  => 'idea',
            'editTag'   => 'tag',
        ]);

        // Find the idea in the database
        $idea = Idea::findOrFail($this->editingIdeaId);

        // Update with normalized tag format
        $idea->update([
            'title' => $this->editTitle,
            'idea'  => $this->editIdea,
            'tag'   => $this->normalizeTagsString($this->editTag),
        ]);

        // Show success message
        session()->flash('message', 'Idea updated successfully.');

        // Close modal and clear state
        $this->closeEditModal();
    }

    /**
     * Initialize component - runs when component first loads
     */
    public function mount(): void
    {
        // Set default date to today
        $this->date = Carbon::today()->format('Y-m-d');
         $this->loadInspoQuote();
    }

    /**
     * Set the active tag filter
     * 
     * @param string $tag - Tag to filter by, or 'all' to show all ideas
     */
    public function setTag(string $tag): void
    {
        $this->activeTag = $tag;
    }

    /**
     * Open the create idea modal
     */
    public function openModal(): void
    {
        $this->showModal = true;
    }

    /**
     * Close the create idea modal
     */
    public function closeModal(): void
    {
        $this->showModal = false;
    }

    /**
     * Create and save a new idea
     * 
     * Validates input, normalizes tags, creates the idea, and resets the form
     */
    public function saveIdea(): void
    {
        // Validate all required and optional fields
        $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'ideaText' => ['required', 'string'],
            'date' => ['required', 'date'],
            'tag' => ['nullable', 'string', 'max:50'],
            'blockers' => ['nullable', 'string'],
        ]);

        // Save the idea to the database
        Idea::create([
            'title' => $this->title,
            'idea'  => $this->ideaText,
            'date'  => $this->date,
            'tag'   => $this->normalizeTagsString($this->tag),  // Store tags in normalized format
            'blockers' => $this->blockers !== '' ? $this->blockers : null,  // NULL if empty
            'user_id' => auth()->id(),                           // Associate with current user
        ]);

        // Clear all form fields for next idea
        $this->reset(['title', 'tag', 'blockers']);
        $this->ideaText = '';
        $this->date = Carbon::today()->format('Y-m-d');

        // Close the modal
        $this->showModal = false;

        // Show success message (will display in session flash area)
        session()->flash('message', 'Idea saved successfully.');
    }

    /**
     * Toggle the weekly digest email preference for the current user
     */
    public function toggleWeeklyDigest(): void
    {
        $user = Auth::user();

        if (!$user) {
            return;
        }

        // Toggle the preference and save to database
        $user->weekly_ideas_digest_enabled = !$user->weekly_ideas_digest_enabled;
        $user->save();

        // Show appropriate message based on new state
        session()->flash(
            'message',
            $user->weekly_ideas_digest_enabled
                ? 'Weekly email reminder enabled.'
                : 'Weekly email reminder disabled.'
        );
    }

    public function loadInspoQuote(): void
{
    $cached = Cache::get('zenquotes.daily_quote');

    if (is_array($cached) && isset($cached['q'], $cached['a'])) {
        $this->inspoQuote = $cached['q'];
        $this->inspoAuthor = $cached['a'];
        return;
    }

    try {
        $response = Http::timeout(5)->get('https://zenquotes.io/api/today');

        if ($response->successful() && is_array($response->json()) && isset($response->json()[0]['q'])) {
            $q = (string) $response->json()[0]['q'];
            $a = (string) ($response->json()[0]['a'] ?? 'Unknown');

            $this->inspoQuote = $q;
            $this->inspoAuthor = $a;

            // Cache for 24h to avoid hammering the API
            Cache::put('zenquotes.daily_quote', ['q' => $q, 'a' => $a], now()->addDay());
        }
    } catch (\Throwable $e) {
        // keep defaults if ZenQuotes is down
    }
}
    /**
     * Render the component - load and filter ideas for display
     * 
     * Fetches all available tags and the current filtered ideas list
     */
    public function render()
    {
        // Get all tag strings from database (may be comma-separated)
        $allTagStrings = Idea::query()
            ->whereNotNull('tag')
            ->pluck('tag');

        // Parse all tags and get a sorted unique list for the filter buttons
        $tags = $allTagStrings
            ->flatMap(fn ($csv) => $this->parseTags($csv))  // Convert "a,b,c" to array
            ->unique()                                      // Remove duplicates
            ->sort()                                        // Alphabetical order
            ->values()                                      // Reindex
            ->all();  // Convert to PHP array

        // Query ideas based on active tag filter
        $ideas = Idea::query()
            ->when($this->activeTag !== 'all', function ($q) {
                // Filter by selected tag using SQL LIKE
                // CONCAT(',', tag, ',') adds delimiters so we match whole tags only
                // This prevents "php" from matching "phpstorm"
                $tag = mb_strtolower(trim($this->activeTag));

                $q->whereRaw("CONCAT(',', tag, ',') LIKE ?", ["%," . $tag . ",%"]);
            })
            // Sort by date descending (newest first), then by ID as tiebreaker
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        // Return the blade view with ideas and available tags
        return view('livewire.ideas', [
            'ideas' => $ideas,
            'tags' => $tags,
        ])->layout('layouts.app');
    }
}
