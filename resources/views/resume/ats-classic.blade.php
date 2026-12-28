@php
    $header = $snapshot['header'] ?? [];
    $summary = $snapshot['summary'] ?? null;
    $skills = $snapshot['skills'] ?? [];
    $experience = $snapshot['experience'] ?? [];
    $projects = $snapshot['projects'] ?? [];
    $education = $snapshot['education'] ?? [];
    $certifications = $snapshot['certifications'] ?? [];
    $achievements = $snapshot['achievements'] ?? [];
    $isPreview = $isPreview ?? false;
    $forPdf = $forPdf ?? false;

    $formatLink = static function (string $url): string {
        $clean = preg_replace('#^https?://(www\.)?#i', '', trim($url));

        return rtrim((string) $clean, '/');
    };
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    @if ($isPreview)
        <meta name="robots" content="noindex, nofollow" />
    @endif
    <title>{{ ($header['full_name'] ?? 'Resume').' — '.($snapshot['variant']['name'] ?? 'Resume') }}</title>
    <style>
        @page {
            size: A4;
            margin: 13mm 15mm 14mm 15mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: {{ $forPdf ? '0' : '28px 16px 40px 16px' }};
            background: {{ $forPdf ? '#ffffff' : '#f1f3f4' }};
            color: #202124;
            font-family: 'Inter', 'Hind Siliguri', 'DejaVu Sans', Arial, sans-serif;
            font-size: 10pt;
            line-height: 1.46;
            -webkit-font-smoothing: antialiased;
        }

        .sheet {
            max-width: {{ $forPdf ? 'none' : '210mm' }};
            margin: 0 auto;
            padding: {{ $forPdf ? '0' : '14mm 15mm' }};
            background: #ffffff;
            border: {{ $forPdf ? 'none' : '1px solid #dadce0' }};
            box-shadow: {{ $forPdf ? 'none' : '0 4px 20px rgba(60, 64, 67, 0.12)' }};
            border-radius: {{ $forPdf ? '0' : '8px' }};
        }

        .preview-banner {
            max-width: 210mm;
            margin: 0 auto 14px auto;
            padding: 10px 16px;
            background: #202124;
            color: #e8eaed;
            font-size: 9.5pt;
            border-radius: 9999px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .preview-banner-btn {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 9999px;
            background: #1a73e8;
            color: #ffffff;
            font-weight: 600;
            font-size: 9pt;
            text-decoration: none;
            white-space: nowrap;
        }

        .header-block {
            border-top: 2.5pt solid #1a73e8;
            border-bottom: 1pt solid #dadce0;
            padding-top: 8pt;
            padding-bottom: 9pt;
            margin-bottom: 11pt;
        }

        h1 {
            margin: 0;
            font-size: 20pt;
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -0.015em;
            color: #111827;
        }

        .headline {
            margin: 3pt 0 5pt 0;
            font-size: 10.75pt;
            font-weight: 600;
            color: #1a73e8;
        }

        .contact-line {
            margin: 0 0 2pt 0;
            font-size: 9pt;
            color: #4b5563;
        }

        .contact-line:last-child {
            margin-bottom: 0;
        }

        .contact-line a {
            color: #1f2937;
            text-decoration: none;
        }

        .link-label {
            font-weight: 600;
            color: #5f6368;
        }

        section {
            margin-bottom: 10.5pt;
        }

        section:last-child {
            margin-bottom: 0;
        }

        h2 {
            margin: 0 0 5.5pt 0;
            padding-bottom: 2.5pt;
            border-bottom: 0.75pt solid #cbd5e1;
            font-size: 9.25pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: #1a73e8;
            page-break-after: avoid;
            break-after: avoid;
        }

        p {
            margin: 0 0 3.5pt 0;
            color: #374151;
        }

        .summary-text {
            margin: 0;
            color: #374151;
            font-size: 10pt;
            line-height: 1.48;
        }

        .entry {
            margin-bottom: 8pt;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .entry:last-child {
            margin-bottom: 0;
        }

        .entry-title {
            margin: 0;
            font-size: 10.25pt;
            font-weight: 700;
            color: #111827;
        }

        .entry-org {
            font-weight: 600;
            color: #374151;
        }

        .entry-meta {
            margin: 1pt 0 3pt 0;
            font-size: 8.75pt;
            color: #5f6368;
        }

        .entry-url {
            margin: 1.5pt 0 0 0;
            font-size: 8.75pt;
            color: #1a73e8;
        }

        .entry-url a {
            color: #1a73e8;
            text-decoration: none;
        }

        ul {
            margin: 2.5pt 0 0 14pt;
            padding: 0;
        }

        li {
            margin: 0 0 2pt 0;
            color: #374151;
        }

        li:last-child {
            margin-bottom: 0;
        }

        .skill-group {
            margin: 0 0 3.5pt 0;
            font-size: 9.75pt;
            line-height: 1.42;
        }

        .skill-group:last-child {
            margin-bottom: 0;
        }

        .skill-category {
            font-weight: 700;
            color: #111827;
        }

        @media print {
            body {
                padding: 0;
                background: #ffffff;
            }

            .sheet {
                max-width: none;
                padding: 0;
                border: none;
                box-shadow: none;
                border-radius: 0;
            }

            .preview-banner {
                display: none;
            }
        }
    </style>
</head>
<body>
    @if ($isPreview && ! $forPdf)
        <div class="preview-banner">
            <span>Live A4 Preview — {{ $snapshot['variant']['name'] ?? 'Resume' }} (ATS Classic). Edits reflect immediately.</span>
            <a href="javascript:window.print()" class="preview-banner-btn">Print / Save PDF</a>
        </div>
    @endif

    <main class="sheet">
        <header class="header-block">
            @if (! empty($header['full_name']))
                <h1>{{ $header['full_name'] }}</h1>
            @endif

            @if (! empty($header['headline']))
                <p class="headline">{{ $header['headline'] }}</p>
            @endif

            @php
                $contactParts = array_filter([
                    $header['location'] ?? null,
                    $header['email'] ?? null,
                    $header['phone'] ?? null,
                ]);
            @endphp
            @if (! empty($contactParts))
                <p class="contact-line">{{ implode('  ·  ', $contactParts) }}</p>
            @endif

            @if (! empty($header['links']))
                <p class="contact-line">
                    @foreach ($header['links'] as $idx => $link)
                        @if ($idx > 0) &nbsp;·&nbsp; @endif<span class="link-label">{{ ucfirst($link['platform']) }}:</span> <a href="{{ $link['url'] }}">{{ $formatLink($link['url']) }}</a>
                    @endforeach
                </p>
            @endif
        </header>

        @if (! empty($summary))
            <section>
                <h2>Summary</h2>
                <p class="summary-text">{{ $summary }}</p>
            </section>
        @endif

        @if (! empty($skills))
            <section>
                <h2>Core Skills</h2>
                @foreach ($skills as $group)
                    <p class="skill-group">
                        <span class="skill-category">{{ $group['category'] }}:</span>
                        {{ implode(', ', $group['items']) }}
                    </p>
                @endforeach
            </section>
        @endif

        @if (! empty($experience))
            <section>
                <h2>Experience</h2>
                @foreach ($experience as $item)
                    <article class="entry">
                        <p class="entry-title">
                            {{ $item['title'] }} <span class="entry-org">— {{ $item['organization'] }}</span>
                        </p>
                        @php
                            $meta = implode('  ·  ', array_filter([$item['period'] ?? null, $item['location'] ?? null]));
                        @endphp
                        @if ($meta !== '')
                            <p class="entry-meta">{{ $meta }}</p>
                        @endif
                        @if (! empty($item['summary']))
                            <p>{{ $item['summary'] }}</p>
                        @endif
                        @if (! empty($item['bullets']))
                            <ul>
                                @foreach ($item['bullets'] as $bullet)
                                    <li>{{ $bullet }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </article>
                @endforeach
            </section>
        @endif

        @if (! empty($projects))
            <section>
                <h2>Selected Projects</h2>
                @foreach ($projects as $project)
                    <article class="entry">
                        <p class="entry-title">{{ $project['title'] }}</p>
                        @php
                            $meta = implode('  ·  ', array_filter([
                                $project['role'] ?? null,
                                $project['period'] ?? null,
                                ! empty($project['tools']) ? implode(', ', $project['tools']) : null,
                            ]));
                        @endphp
                        @if ($meta !== '')
                            <p class="entry-meta">{{ $meta }}</p>
                        @endif
                        @if (! empty($project['description']))
                            <p>{{ $project['description'] }}</p>
                        @endif
                        @if (! empty($project['url']))
                            <p class="entry-url">
                                <a href="{{ $project['url'] }}">{{ $formatLink($project['url']) }}</a>
                            </p>
                        @endif
                    </article>
                @endforeach
            </section>
        @endif

        @if (! empty($education))
            <section>
                <h2>Education</h2>
                @foreach ($education as $ed)
                    <article class="entry">
                        <p class="entry-title">
                            {{ $ed['qualification'] }}@if (! empty($ed['field'])) <span class="entry-org">— {{ $ed['field'] }}</span>@endif
                        </p>
                        @php
                            $meta = implode('  ·  ', array_filter([$ed['institution'] ?? null, $ed['period'] ?? null]));
                        @endphp
                        @if ($meta !== '')
                            <p class="entry-meta">{{ $meta }}</p>
                        @endif
                        @if (! empty($ed['result']))
                            <p>{{ $ed['result'] }}</p>
                        @endif
                    </article>
                @endforeach
            </section>
        @endif

        @if (! empty($certifications))
            <section>
                <h2>Certifications</h2>
                <ul>
                    @foreach ($certifications as $cert)
                        <li>
                            <strong>{{ $cert['name'] }}</strong>
                            @if (! empty($cert['issuer'])), {{ $cert['issuer'] }}@endif
                            @if (! empty($cert['issued_on'])) ({{ $cert['issued_on'] }})@endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if (! empty($achievements))
            <section>
                <h2>Achievements</h2>
                @foreach ($achievements as $ach)
                    <article class="entry">
                        <p class="entry-title">{{ $ach['title'] }}</p>
                        @php
                            $meta = implode('  ·  ', array_filter([$ach['awarded_by'] ?? null, $ach['achieved_on'] ?? null]));
                        @endphp
                        @if ($meta !== '')
                            <p class="entry-meta">{{ $meta }}</p>
                        @endif
                        @if (! empty($ach['description']))
                            <p>{{ $ach['description'] }}</p>
                        @endif
                    </article>
                @endforeach
            </section>
        @endif
    </main>
</body>
</html>
