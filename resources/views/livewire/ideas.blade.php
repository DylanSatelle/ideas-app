{{-- Care about people's approval and you will be their prisoner. --}}
{{-- IDEAS PAGE: Main interface for creating, viewing, and managing ideas --}}
<div>
    {{-- Page header with title --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ideas') }}
        </h2>
    </x-slot>

    {{-- Main content area with padding --}}
    <div class="py-12">
        {{-- Outer container - max width with responsive padding --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Session flash message area (shows after save/update/toggle) --}}
            @if(session()->has('message'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('message') }}
                </div>
            @endif
            <div class="mb-3 rounded-2xl border border-violet-100 bg-white px-5 py-4 shadow-sm">
    <p class="text-sm text-gray-700 leading-relaxed">
        “{{ $inspoQuote }}”
    </p>
    <p class="mt-2 text-xs font-semibold text-violet-700">
        — {{ $inspoAuthor }}
    </p>
</div>

            {{-- Weekly digest toggle bar - shows status and button to enable/disable emails --}}
            <div class="flex items-center justify-between mb-3">
                {{-- Display current weekly digest status --}}
                <div class="text-sm text-gray-600">
                    Weekly email reminder:
                    <span class="font-semibold">
                        {{ auth()->user()?->weekly_ideas_digest_enabled ? 'On' : 'Off' }}
                    </span>
                </div>

                {{-- Toggle button to enable/disable weekly digest emails --}}
                <button
                    type="button"
                    wire:click="toggleWeeklyDigest"
                    class="inline-flex items-center rounded-full px-4 py-2 text-sm font-semibold border shadow-sm transition
                        {{ auth()->user()?->weekly_ideas_digest_enabled
                            ? 'bg-gray-900 text-white border-gray-900 hover:bg-gray-800'
                            : 'bg-white text-gray-800 border-gray-300 hover:bg-gray-50' }}"
                >
                    {{ auth()->user()?->weekly_ideas_digest_enabled ? 'Disable email reminder' : 'Enable email reminder' }}
                </button>
            </div>

            {{-- Quick idea input bar - allows inline entry before opening full modal --}}
            <div class="bg-transparent shadow-none p-0">
                <div class="w-full">
                    {{-- Text input container with auto-expanding textarea --}}
                    <div
                        class="flex items-center gap-6 w-full rounded-full bg-white border border-gray-200
                               px-8 py-5 shadow-md
                               focus-within:ring-2 focus-within:ring-violet-500 focus-within:ring-offset-2 focus-within:ring-offset-gray-100"
                    >
                        {{-- Auto-expanding textarea for idea text --}}
                        {{-- wire:model.defer defers updates to server until form submission --}}
                        {{-- x-init Alpine.js auto-expands height as user types --}}
                        <textarea
                            wire:model.defer="ideaText"
                            rows="1"
                            placeholder="Describe your idea..."
                            class="flex-1 bg-transparent border-0 p-0 text-sm text-gray-700 placeholder-gray-400
                                   focus:outline-none focus:ring-0 resize-none overflow-hidden leading-6"
                            x-data
                            x-init="
                                const resize = () => { $el.style.height = 'auto'; $el.style.height = $el.scrollHeight + 'px'; };
                                resize();
                                $el.addEventListener('input', resize);
                            "
                        ></textarea>

                        {{-- Button to open full idea creation modal --}}
                        <button
                            type="button"
                            wire:click="openModal"
                            class="ml-auto inline-flex items-center justify-center rounded-full
                                   bg-violet-600 px-7 py-3 text-sm font-semibold text-white
                                   shadow-sm transition hover:bg-violet-700"
                        >
                            Submit Idea
                        </button>
                    </div>

                    @error('ideaText')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    {{-- Tag filter buttons - allows filtering ideas by tag --}}
                    <div class="mt-3 flex flex-wrap gap-2">
                        {{-- "All" button - shows all ideas regardless of tags --}}
                        <button
                            type="button"
                            wire:click="setTag('all')"
                            class="px-3 py-1 rounded-full text-sm border transition
                                {{ ($activeTag ?? 'all') === 'all'
                                    ? 'bg-gray-900 text-white border-gray-900'
                                    : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}"
                        >
                            All
                        </button>

                        {{-- Individual tag filter buttons --}}
                        @foreach($tags as $tag)
                            <button
                                type="button"
                                wire:click="setTag(@js($tag))"
                                class="px-3 py-1 rounded-full text-sm border transition
                                    {{ ($activeTag ?? 'all') === $tag
                                        ? 'bg-indigo-600 text-white border-indigo-600'
                                        : 'bg-indigo-50 text-indigo-800 border-indigo-200 hover:bg-indigo-100' }}"
                            >
                                {{ $tag }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Ideas display grid --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-6">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                {{-- Ideas grid heading --}}
                <p class="font-semibold mb-4">Your Ideas</p>

                {{-- Show ideas grid if any exist, otherwise show empty state --}}
                @if(isset($ideas) && $ideas->count() > 0)
                    {{-- Responsive grid: 1 column on mobile, 2 on tablet, 3 on desktop --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        {{-- Render each idea as a card --}}
                        @foreach($ideas as $idea)
                            {{-- Idea card with key for Livewire reactivity --}}
                            <div
                                wire:key="idea-{{ $idea->id }}"
                                class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-shadow"
                            >
                                {{-- Card content with left accent border --}}
                                <div class="border-l-4 border-blue-500 rounded-l-lg p-4 h-full flex flex-col">
                                    {{-- Title and edit button --}}
                                    <div class="flex items-start justify-between gap-3 mb-2">
                                        {{-- Idea title --}}
                                        <h4 class="font-semibold text-lg text-gray-800 leading-snug">
                                            {{ $idea->title }}
                                        </h4>

                                        {{-- Button to open edit modal with full idea details --}}
                                        <button
                                            type="button"
                                            wire:click="openEditModal({{ $idea->id }})"
                                            class="shrink-0 text-xs font-semibold text-violet-700 hover:text-violet-900"
                                        >
                                            View / Edit
                                        </button>
                                    </div>

                                    {{-- Display tags as clickable pills --}}
                                    @php($ideaTags = $this->tagsArray($idea->tag ?? null))
                                    @if(count($ideaTags))
                                        <div class="flex flex-wrap gap-1 mb-2">
                                            {{-- Each tag is clickable to filter by that tag --}}
                                            @foreach($ideaTags as $t)
                                                <button
                                                    type="button"
                                                    wire:click="setTag(@js($t))"
                                                    class="bg-indigo-100 text-indigo-800 text-xs font-medium px-2.5 py-0.5 rounded hover:bg-indigo-200"
                                                    title="Filter by {{ $t }}"
                                                >
                                                    {{ $t }}
                                                </button>
                                            @endforeach
                                        </div>
                                    @endif

                                    {{-- Display date if present --}}
                                    @if($idea->date)
                                        <p class="text-sm text-gray-500 mb-2">
                                            {{ \Carbon\Carbon::parse($idea->date)->format('M d, Y') }}
                                        </p>
                                    @endif

                                    {{-- Preview of idea text (truncated to 15 words) --}}
                                    <p class="text-gray-700 mb-3">
                                        {{ str($idea->idea)->words(15) }}
                                    </p>

                                    {{-- Display blockers section if present --}}
                                    @if($idea->blockers)
                                        <div class="mt-auto bg-yellow-50 border border-yellow-200 rounded-md p-3">
                                            <p class="text-sm font-medium text-yellow-800">Blockers:</p>
                                            <p class="text-sm text-yellow-700">{{ $idea->blockers }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        {{-- End foreach ideas --}}
                        @endforeach
                    </div>
                {{-- Show empty state if no ideas exist --}}
                @else
                    <p class="text-gray-500 text-sm">No ideas yet. Create your first idea above!</p>
                @endif
            </div>
        </div>

        {{-- CREATE IDEA MODAL - Opens when user clicks "Submit Idea" button --}}
        @if($showModal)
            {{-- Modal container with accessibility attributes --}}
            <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    {{-- Semi-transparent dark overlay (clickable to close) --}}
                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="closeModal"></div>

                    {{-- Invisible spacer to vertically center modal on larger screens --}}
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

                    {{-- Modal panel/dialog --}}
                    <div
                        class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all
                               sm:my-8 sm:align-middle sm:max-w-lg sm:w-full"
                    >
                        {{-- Modal body with form --}}
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                    {{-- Modal title --}}
                                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modal-title">
                                        Save Idea
                                    </h3>

                                    {{-- Form to create new idea --}}
                                    <form wire:submit.prevent="saveIdea">
                                        {{-- Date Field - Auto-populated with today's date, read-only --}}
                                        <div class="mb-4">
                                            <label for="date" class="block text-sm font-medium text-gray-700 mb-2">
                                                Date
                                            </label>
                                            <input
                                                type="date"
                                                wire:model="date"
                                                id="date"
                                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                                readonly
                                            >
                                        </div>

                                        {{-- Title Field - Required --}}
                                        <div class="mb-4">
                                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                                Title <span class="text-red-500">*</span>
                                            </label>
                                            <input
                                                type="text"
                                                wire:model="title"
                                                id="title"
                                                placeholder="Enter title..."
                                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                            >
                                            @error('title')
                                                <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        {{-- Tag Field - Optional, comma-separated for multiple tags --}}
                                        <div class="mb-4">
                                            <label for="tag" class="block text-sm font-medium text-gray-700 mb-2">
                                                Tags
                                            </label>
                                            <input
                                                type="text"
                                                wire:model="tag"
                                                id="tag"
                                                placeholder="e.g. laravel, ux, networking"
                                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                            >
                                        </div>

                                        {{-- Idea Text Field - Required, main content --}}
                                        <div class="mb-4">
                                            <label for="ideaTextModal" class="block text-sm font-medium text-gray-700 mb-2">
                                                Idea <span class="text-red-500">*</span>
                                            </label>
                                            <textarea
                                                wire:model="ideaText"
                                                id="ideaTextModal"
                                                rows="4"
                                                placeholder="Your idea..."
                                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm resize-y"
                                            ></textarea>
                                            @error('ideaText')
                                                <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        {{-- Blockers Field - Optional, for noting challenges or blockers --}}
                                        <div class="mb-4">
                                            <label for="blockers" class="block text-sm font-medium text-gray-700 mb-2">
                                                Blockers
                                            </label>
                                            <textarea
                                                wire:model="blockers"
                                                id="blockers"
                                                rows="3"
                                                placeholder="Any blockers or challenges..."
                                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm resize-y"
                                            ></textarea>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        {{-- Modal Footer with Save/Cancel buttons --}}
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button
                                type="button"
                                wire:click="saveIdea"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2
                                       bg-green-600 text-base font-medium text-white hover:bg-green-700
                                       focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500
                                       sm:ml-3 sm:w-auto sm:text-sm"
                            >
                                Save
                            </button>

                            <button
                                type="button"
                                wire:click="closeModal"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2
                                       bg-white text-base font-medium text-gray-700 hover:bg-gray-50
                                       focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500
                                       sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
                            >
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- VIEW/EDIT IDEA MODAL - Opens when user clicks "View / Edit" on an idea card --}}
        {{-- Shows full idea details and allows editing of title, tags, and idea text --}}
        @if($showEditModal)
            {{-- Modal container --}}
            <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    {{-- Semi-transparent overlay (clickable to close) --}}
                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                         wire:click="closeEditModal"></div>

                    {{-- Invisible spacer to vertically center modal on larger screens --}}
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

                    {{-- Modal panel (wider than create modal to show full content) --}}
                    <div
                        class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all
                               sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full"
                    >
                        {{-- Modal header --}}
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="flex items-start justify-between gap-4">
                                {{-- Modal title --}}
                                <h3 class="text-lg leading-6 font-medium text-gray-900">
                                    View / Edit Idea
                                </h3>

                                {{-- Close button (X icon) --}}
                                <button type="button"
                                        wire:click="closeEditModal"
                                        class="text-gray-400 hover:text-gray-600">
                                    ✕
                                </button>
                            </div>

                            {{-- Edit form --}}
                            <form class="mt-4 space-y-4" wire:submit.prevent="updateIdea">
                                {{-- Title field --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                                    <input
                                        type="text"
                                        wire:model.defer="editTitle"
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    >
                                    @error('editTitle')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Tags field --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tags</label>
                                    <input
                                        type="text"
                                        wire:model.defer="editTag"
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                        placeholder="e.g. laravel, ux, networking"
                                    >
                                    @error('editTag')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Idea text field --}}
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Idea</label>
                                    <textarea
                                        rows="6"
                                        wire:model.defer="editIdea"
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm resize-y"
                                    ></textarea>
                                    @error('editIdea')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Modal footer buttons --}}
                                <div class="pt-2 flex flex-col-reverse sm:flex-row sm:justify-end sm:gap-3">
                                    {{-- Cancel button --}}
                                    <button
                                        type="button"
                                        wire:click="closeEditModal"
                                        class="mt-3 sm:mt-0 inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2
                                               bg-white text-sm font-medium text-gray-700 hover:bg-gray-50"
                                    >
                                        Cancel
                                    </button>

                                    {{-- Save button --}}
                                    <button
                                        type="submit"
                                        class="inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2
                                               bg-violet-600 text-sm font-semibold text-white hover:bg-violet-700"
                                    >
                                        Save changes
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
