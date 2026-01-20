# Ideas App

A simple, authenticated idea-capture app built with Laravel + Livewire. Create ideas, tag them, track blockers, and optionally receive a weekly email digest summarizing what you captured.

## Project Introduction

**Ideas App** is a personal (or team) idea journal designed to make it frictionless to record ideas as they happen, then review and refine them later. It includes authentication out of the box (Jetstream) and a clean UI powered by Livewire + Tailwind.

## Purpose and Features

### Purpose
- Quickly capture ideas with context (tags, date, blockers)
- Organize ideas by topic using multi-tag support
- Encourage consistency with a weekly digest email + streak stats
- Add a small daily inspiration quote to keep momentum

### Features
- **Auth-protected ideas page** (`/ideas`) using Jetstream authentication
- **Create ideas** with:
  - Title
  - Main idea text
  - Date
  - Tags (comma-separated, case-insensitive)
  - Blockers (optional)
- **Edit ideas** via a modal (“View / Edit”)
- **Tag filtering**
  - Tags are stored as normalized comma-separated values
  - Filter by tag with exact matching (avoids partial matches like `php` matching `phpstorm`)
- **Weekly email digest toggle** per user (`weekly_ideas_digest_enabled`)
- **Weekly digest command**
  - Artisan command: `php artisan ideas:send-weekly-digest`
  - Sends a summary of the last 7 days (ideas count, active days, streak indicator)
- **Daily inspiration quote**
  - Pulls from ZenQuotes (`https://zenquotes.io/api/today`)
  - Cached for 24 hours to reduce requests

## Installation Instructions

### Requirements
- PHP **8.1+**
- Composer
- Node.js + npm
- A database (SQLite / MySQL / Postgres)

### Setup
1. **Clone the repo**
   ```bash
   git clone <your-repo-url>
   cd ideas-app
