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
            margin: 14mm 15mm;
        }

        body {
            margin: 0;
            padding: {{ $forPdf ? '0' : '24px 16px' }};
            background: {{ $forPdf ? '#ffffff' : '#f5f4f1' }};
            color: #111111;
            font-family: 'Inter', 'Hind Siliguri', 'DejaVu Sans', Arial, sans-serif;
            font-size: 10.5pt;
            line-height: 1.45;
        }

        .sheet {
            max-width: {{ $forPdf ? 'none' : '210mm' }};
            margin: 0 auto;
            padding: {{ $forPdf ? '0' : '14mm 15mm' }};
            background: #ffffff;
            border: {{ $forPdf ? 'none' : '1px solid #d9d7d2' }};
        }

        .preview-banner {
            max-width: 210mm;
            margin: 0 auto 12px auto;
            padding: 10px 14px;
            background: #111111;
            color: #ffffff;
            font-size: 9.5pt;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .preview-banner a {
            color: #ffffff;
            text-decoration: underline;
        }

        h1 {
            margin: 0;
            font-size: 20pt;
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -0.01em;
            color: #111111;
        }

        .headline {
            margin: 3pt 0 6pt 0;
            font-size: 11.5pt;
            font-weight: 600;
            color: #b3121b;
        }

        .contact-line {
            margin: 0;
            font-size: 9.5pt;
            color: #444444;
        }

        .contact-line a {
            color: #111111;
            text-decoration: none;
        }

        .header-block {
            border-bottom: 1.5pt solid #111111;
            padding-bottom: 10pt;
            margin-bottom: 12pt;
        }

        section {
            margin-bottom: 12pt;
        }

        h2 {
            margin: 0 0 6pt 0;
            padding-bottom: 2pt;
            border-bottom: 0.75pt solid #d9d7d2;
            font-size: 10pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #111111;
        }

        p {
            margin: 0 0 4pt 0;
        }

        .entry {
            margin-bottom: 8pt;
            page-break-inside: avoid;
        }

        .entry:last-child {
            margin-bottom: 0;
        }

        .entry-title {
            margin: 0;
            font-size: 10.5pt;
            font-weight: 700;
            color: #111111;
        }

        .entry-meta {
            margin: 1pt 0 3pt 0;
            font-size: 9.5pt;
            color: #555555;
        }

        ul {
            margin: 3pt 0 0 16pt;
            padding: 0;
        }

        li {
            margin: 0 0 2pt 0;
        }

        .skill-group {
            margin: 0 0 3pt 0;
        }

        .skill-category {
            font-weight: 700;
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
            <span>Live preview — {{ $snapshot['variant']['name'] ?? 'Resume' }} (ATS Classic, A4). Edits to your profile reflect immediately here.</span>
            <a href="javascript:window.print()">Print / Save PDF</a>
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
                <p class="contact-line">{{ implode('  |  ', $contactParts) }}</p>
            @endif

            @if (! empty($header['links']))
                <p class="contact-line">
                    @foreach ($header['links'] as $idx => $link)
                        @if ($idx > 0)  |  @endif<a href="{{ $link['url'] }}">{{ $link['platform'] }}: {{ $link['url'] }}</a>
                    @endforeach
                </p>
            @endif
        </header>

        @if (! empty($summary))
            <section>
                <h2>Summary</h2>
                <p>{{ $summary }}</p>
            </section>
        @endif

        @if (! empty($skills))
            <section>
                <h2>Skills</h2>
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
                        <p class="entry-title">{{ $item['title'] }} — {{ $item['organization'] }}</p>
                        @php
                            $meta = implode('  |  ', array_filter([$item['period'] ?? null, $item['location'] ?? null]));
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
                <h2>Projects</h2>
                @foreach ($projects as $project)
                    <article class="entry">
                        <p class="entry-title">{{ $project['title'] }}</p>
                        @php
                            $meta = implode('  |  ', array_filter([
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
                            <p class="entry-meta">{{ $project['url'] }}</p>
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
                            {{ $ed['qualification'] }}@if (! empty($ed['field'])) — {{ $ed['field'] }} @endif
                        </p>
                        @php
                            $meta = implode('  |  ', array_filter([$ed['institution'] ?? null, $ed['period'] ?? null]));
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
                            @if (! empty($cert['issuer']))
                                , {{ $cert['issuer'] }}
                            @endif
                            @if (! empty($cert['issued_on']))
                                ({{ $cert['issued_on'] }})
                            @endif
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
                            $meta = implode('  |  ', array_filter([$ach['awarded_by'] ?? null, $ach['achieved_on'] ?? null]));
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
