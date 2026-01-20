@php
    use Carbon\Carbon;

    $fromHuman = Carbon::instance($fromDate)->format('M d');
    $toHuman   = Carbon::instance($toDate)->format('M d, Y');

    // In this template we assume ideas are Eloquent models with:
    // title, idea, tag (CSV), blockers, created_at
    $ideasList = $ideas ?? collect();

    $parseTags = function ($csv) {
        if (!$csv) return [];
        return collect(explode(',', $csv))
            ->map(fn ($t) => trim($t))
            ->filter()
            ->values()
            ->all();
    };

    $badgeColor = function ($tag) {
        // A tiny deterministic-ish palette based on tag hash
        $palette = [
            ['bg' => '#EEF2FF', 'fg' => '#3730A3', 'bd' => '#E0E7FF'], // indigo
            ['bg' => '#ECFDF5', 'fg' => '#065F46', 'bd' => '#D1FAE5'], // green
            ['bg' => '#FDF2F8', 'fg' => '#9D174D', 'bd' => '#FCE7F3'], // pink
            ['bg' => '#EFF6FF', 'fg' => '#1D4ED8', 'bd' => '#DBEAFE'], // blue
            ['bg' => '#FFF7ED', 'fg' => '#9A3412', 'bd' => '#FFEDD5'], // orange
        ];
        $i = abs(crc32($tag)) % count($palette);
        return $palette[$i];
    };

    // email-safe: keep excerpts modest
    $excerpt = function ($text, $limit = 260) {
        $text = trim((string) $text);
        if (mb_strlen($text) <= $limit) return $text;
        return mb_substr($text, 0, $limit - 1) . '…';
    };
@endphp

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Weekly Ideas Digest</title>
</head>

<body style="margin:0;padding:0;background:#F3F4F6;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Arial,sans-serif;color:#111827;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F3F4F6;padding:24px 0;">
    <tr>
        <td align="center" style="padding:0 12px;">
            {{-- Card container --}}
            <table role="presentation" width="640" cellpadding="0" cellspacing="0" style="max-width:640px;width:100%;background:#FFFFFF;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,0.08);">
                {{-- Header gradient --}}
                <tr>
                    <td style="padding:0;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                               style="background:#6D28D9;background-image:linear-gradient(135deg,#4F46E5 0%,#9333EA 55%,#7C3AED 100%);">
                            <tr>
                                <td align="center" style="padding:34px 24px 28px;">
                                    <div style="width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,0.18);display:inline-block;line-height:44px;text-align:center;font-size:20px;color:#FFFFFF;">
                                        ✨
                                    </div>
                                    <div style="height:14px;"></div>
                                    <div style="font-size:22px;font-weight:800;letter-spacing:-0.02em;color:#FFFFFF;">
                                        Weekly Ideas Digest
                                    </div>
                                    <div style="height:6px;"></div>
                                    <div style="font-size:13px;color:rgba(255,255,255,0.9);">
                                        Your brilliant ideas from the past week
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- Body --}}
                <tr>
                    <td style="padding:22px 22px 10px;">
                        <div style="font-size:14px;color:#111827;line-height:1.55;">
                            Hi {{ $userName }},
                            <div style="height:6px;"></div>
                            <span style="color:#374151;">Here are your ideas from</span>
                            <strong style="color:#111827;">{{ $fromHuman }} → {{ $toHuman }}</strong>.
                        </div>

                        <div style="height:14px;"></div>

                        {{-- Stats bar --}}
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                               style="background:#EEF2FF;border:1px solid #E0E7FF;border-radius:12px;">
                            <tr>
                                <td style="padding:16px 8px;">
                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td align="center" style="width:33.33%;border-right:1px solid #E0E7FF;">
                                                <div style="font-size:20px;font-weight:800;color:#4F46E5;line-height:1;">
                                                    {{ $ideasCreated }}
                                                </div>
                                                <div style="font-size:12px;color:#4B5563;margin-top:4px;">
                                                    Ideas Created
                                                </div>
                                            </td>
                                            <td align="center" style="width:33.33%;border-right:1px solid #E0E7FF;">
                                                <div style="font-size:20px;font-weight:800;color:#7C3AED;line-height:1;">
                                                    {{ $daysActive }}
                                                </div>
                                                <div style="font-size:12px;color:#4B5563;margin-top:4px;">
                                                    Days Active
                                                </div>
                                            </td>
                                            <td align="center" style="width:33.33%;">
                                                <div style="font-size:20px;font-weight:800;color:#F97316;line-height:1;">
                                                    {{ $onStreak ? '🔥' : '—' }}
                                                </div>
                                                <div style="font-size:12px;color:#4B5563;margin-top:4px;">
                                                    {{ $onStreak ? 'On a streak!' : 'Build a streak' }}
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>

                        <div style="height:16px;"></div>

                        {{-- Section title --}}
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="padding:0;">
                                    <div style="font-size:13px;font-weight:800;color:#111827;">
                                        <span style="display:inline-block;width:4px;height:14px;background:#7C3AED;border-radius:999px;vertical-align:middle;margin-right:10px;"></span>
                                        Your Ideas This Week
                                    </div>
                                </td>
                            </tr>
                        </table>

                        <div style="height:10px;"></div>

                        {{-- Ideas list --}}
                        @forelse($ideasList as $idx => $idea)
                            @php
                                $tagsArr = $parseTags($idea->tag ?? null);
                                $created = $idea->created_at ? Carbon::parse($idea->created_at)->format('M d, Y') : null;

                                // Accent border color rotates a little for visual variety
                                $accent = ['#4F46E5', '#7C3AED', '#10B981', '#F97316', '#06B6D4'][($idx ?? 0) % 5];
                            @endphp

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                   style="border:1px solid #E5E7EB;border-left:3px solid {{ $accent }};border-radius:14px;overflow:hidden;margin-top:12px;">
                                <tr>
                                    <td style="padding:16px 16px 14px;">
                                        <div style="font-size:14px;font-weight:800;color:#111827;margin-bottom:8px;">
                                            {{ $idea->title }}
                                        </div>

                                        @if(count($tagsArr))
                                            <div style="margin-bottom:10px;">
                                                @foreach($tagsArr as $t)
                                                    @php($c = $badgeColor($t))
                                                    <span style="display:inline-block;font-size:11px;line-height:1;
                                                                 padding:5px 8px;border-radius:999px;
                                                                 background:{{ $c['bg'] }};color:{{ $c['fg'] }};
                                                                 border:1px solid {{ $c['bd'] }};
                                                                 margin-right:6px;margin-bottom:6px;">
                                                        {{ $t }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif

                                        <div style="font-size:13px;line-height:1.55;color:#374151;">
                                            {{ $excerpt($idea->idea ?? '') }}
                                        </div>

                                        @if(!empty($idea->blockers))
                                            <div style="margin-top:12px;background:#FFFBEB;border:1px solid #FDE68A;border-radius:10px;padding:10px;">
                                                <div style="font-size:12px;font-weight:800;color:#92400E;margin-bottom:4px;">
                                                    Blockers
                                                </div>
                                                <div style="font-size:12px;color:#92400E;line-height:1.5;">
                                                    {{ $excerpt($idea->blockers, 180) }}
                                                </div>
                                            </div>
                                        @endif

                                        @if($created)
                                            <div style="margin-top:12px;font-size:12px;color:#6B7280;">
                                                🗓️ Created: {{ $created }}
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        @empty
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                   style="border:1px solid #E5E7EB;border-radius:14px;margin-top:12px;">
                                <tr>
                                    <td style="padding:16px;color:#374151;font-size:13px;line-height:1.55;">
                                        No new ideas logged in the last 7 days. The universe remains un-bothered… for now. 🙂
                                    </td>
                                </tr>
                            </table>
                        @endforelse

                        <div style="height:16px;"></div>

                        {{-- CTA box --}}
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                               style="border:1px solid #E5E7EB;border-radius:14px;background:#F9FAFB;">
                            <tr>
                                <td align="center" style="padding:18px 16px;">
                                    <div style="font-size:13px;color:#374151;margin-bottom:12px;">
                                        Keep the momentum going! Add more ideas to your collection.
                                    </div>

                                    <table role="presentation" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td align="center" style="border-radius:999px;background:#7C3AED;">
                                                <a href="{{ $ideasUrl }}"
                                                   style="display:inline-block;padding:10px 18px;border-radius:999px;
                                                          color:#FFFFFF;text-decoration:none;font-weight:800;font-size:13px;">
                                                    View All Ideas →
                                                </a>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>

                        <div style="height:14px;"></div>
                    </td>
                </tr>

                {{-- Footer --}}
                <tr>
                    <td style="padding:14px 22px 18px;border-top:1px solid #E5E7EB;background:#FFFFFF;">
                        <div style="font-size:11px;color:#6B7280;text-align:center;line-height:1.5;">
                            You’re receiving this because you subscribed to weekly idea digests.
                            <div style="height:8px;"></div>
                            <a href="{{ $manageUrl }}" style="color:#6D28D9;text-decoration:none;">Manage Preferences</a>
                            <span style="color:#9CA3AF;">&nbsp;&nbsp;·&nbsp;&nbsp;</span>
                            <a href="{{ $unsubscribeUrl }}" style="color:#6B728D;text-decoration:none;">Unsubscribe</a>
                            <div style="height:10px;"></div>
                            <span style="color:#9CA3AF;">© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
                        </div>
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>
</body>
</html>
