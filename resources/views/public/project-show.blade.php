<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $project->name }} — {{ $company?->name ?? config('saas.name') }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($project->description ?? $project->name), 160) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    @include('public.partials.project-show-styles')
</head>
<body class="pp-page">
    <header class="pp-hero">
        @if($project->heroImageUrl())
        <div class="pp-hero-bg" style="background-image:url('{{ $project->heroImageUrl() }}')"></div>
        @else
        <div class="pp-hero-bg pp-hero-bg--fallback"></div>
        @endif
        <div class="pp-hero-overlay"></div>
        <div class="pp-hero-content">
            <div class="pp-hero-top">
                @if($company)
                <span class="pp-brand">{{ $company->name }}</span>
                @endif
                <span class="pp-type-badge">{{ $project->typeDisplay() }}</span>
            </div>
            <h1 class="pp-title">{{ $project->name }}</h1>
            @if($project->builder_name)
            <p class="pp-builder">by {{ $project->builder_name }}</p>
            @endif
            <p class="pp-location"><i class="fas fa-map-marker-alt"></i> {{ $project->locationDisplay() }}</p>
            <div class="pp-hero-stats">
                @if($project->priceRangeDisplay())
                <div class="pp-hero-stat">
                    <span class="pp-hero-stat-label">Price</span>
                    <span class="pp-hero-stat-value">{{ $project->priceRangeDisplay() }}</span>
                </div>
                @endif
                @if($project->areaRangeDisplay())
                <div class="pp-hero-stat">
                    <span class="pp-hero-stat-label">Area</span>
                    <span class="pp-hero-stat-value">{{ $project->areaRangeDisplay() }}</span>
                </div>
                @endif
                @if($project->possessionLabel())
                <div class="pp-hero-stat">
                    <span class="pp-hero-stat-label">Possession</span>
                    <span class="pp-hero-stat-value">{{ $project->possessionLabel() }}</span>
                </div>
                @endif
            </div>
            <div class="pp-hero-actions">
                @if($whatsappUrl)
                <a href="{{ $whatsappUrl }}" class="pp-btn pp-btn-wa" target="_blank" rel="noopener">
                    <i class="fab fa-whatsapp"></i> Enquire on WhatsApp
                </a>
                @endif
                @if($callUrl)
                <a href="{{ $callUrl }}" class="pp-btn pp-btn-call">
                    <i class="fas fa-phone-alt"></i> Call now
                </a>
                @endif
                @if($project->maps_url)
                <a href="{{ $project->maps_url }}" class="pp-btn pp-btn-ghost" target="_blank" rel="noopener">
                    <i class="fas fa-map"></i> View on map
                </a>
                @endif
            </div>
        </div>
    </header>

    <main class="pp-main">
        <section class="pp-grid-stats">
            @if($project->total_towers)
            <div class="pp-stat-card"><i class="fas fa-building"></i><strong>{{ $project->total_towers }}</strong><span>Towers</span></div>
            @endif
            @if($project->total_floors)
            <div class="pp-stat-card"><i class="fas fa-layer-group"></i><strong>{{ $project->total_floors }}</strong><span>Floors</span></div>
            @endif
            @if($project->total_units)
            <div class="pp-stat-card"><i class="fas fa-door-open"></i><strong>{{ number_format($project->total_units) }}</strong><span>Units</span></div>
            @endif
            @if($project->unit_types)
            <div class="pp-stat-card pp-stat-card--wide"><i class="fas fa-th-large"></i><strong>{{ $project->unitTypesDisplay() }}</strong><span>Configurations</span></div>
            @endif
            @if($project->rera_number)
            <div class="pp-stat-card pp-stat-card--wide"><i class="fas fa-certificate"></i><strong>{{ $project->rera_number }}</strong><span>RERA</span></div>
            @endif
        </section>

        @if($project->description)
        <section class="pp-section">
            <h2 class="pp-section-title">About this property</h2>
            <div class="pp-prose">{!! nl2br(e($project->description)) !!}</div>
        </section>
        @endif

        @if($project->highlightLines())
        <section class="pp-section">
            <h2 class="pp-section-title">Highlights</h2>
            <ul class="pp-highlights">
                @foreach($project->highlightLines() as $line)
                <li><i class="fas fa-check-circle"></i> {{ $line }}</li>
                @endforeach
            </ul>
        </section>
        @endif

        @if($project->amenityLabels())
        <section class="pp-section">
            <h2 class="pp-section-title">Amenities</h2>
            <div class="pp-amenities">
                @foreach($project->amenityLabels() as $amenity)
                <span class="pp-amenity"><i class="fas fa-check"></i> {{ $amenity }}</span>
                @endforeach
            </div>
        </section>
        @endif

        @if($project->gallery->isNotEmpty())
        <section class="pp-section">
            <h2 class="pp-section-title">Gallery</h2>
            <div class="pp-gallery">
                @foreach($project->gallery as $image)
                @if($image->url())
                <a href="{{ $image->url() }}" class="pp-gallery-item" target="_blank" rel="noopener">
                    <img src="{{ $image->url() }}" alt="{{ $image->title ?? $project->name }}" loading="lazy">
                </a>
                @endif
                @endforeach
            </div>
        </section>
        @endif

        @if($project->floorPlans->isNotEmpty())
        <section class="pp-section">
            <h2 class="pp-section-title">Floor plans</h2>
            <div class="pp-floor-grid">
                @foreach($project->floorPlans as $plan)
                <a href="{{ $plan->url() }}" class="pp-floor-card" target="_blank" rel="noopener">
                    @if($plan->isImage())
                    <img src="{{ $plan->url() }}" alt="{{ $plan->title ?? 'Floor plan' }}" loading="lazy">
                    @else
                    <div class="pp-floor-file"><i class="fas fa-file-pdf"></i></div>
                    @endif
                    <span>{{ $plan->title ?? 'Floor plan' }}</span>
                </a>
                @endforeach
            </div>
        </section>
        @endif

        @if($project->brochures->isNotEmpty())
        <section class="pp-section">
            <h2 class="pp-section-title">Brochure</h2>
            <div class="pp-brochures">
                @foreach($project->brochures as $brochure)
                <a href="{{ $brochure->url() }}" class="pp-brochure-btn" target="_blank" rel="noopener">
                    <i class="fas fa-file-download"></i> {{ $brochure->title ?? 'Download brochure' }}
                </a>
                @endforeach
            </div>
        </section>
        @endif
    </main>

    @if($whatsappUrl || $callUrl)
    <div class="pp-sticky-bar">
        @if($whatsappUrl)
        <a href="{{ $whatsappUrl }}" class="pp-sticky-btn pp-sticky-wa" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        @endif
        @if($callUrl)
        <a href="{{ $callUrl }}" class="pp-sticky-btn pp-sticky-call"><i class="fas fa-phone"></i> Call</a>
        @endif
    </div>
    @endif

    <footer class="pp-footer">
        <p>Shared by <strong>{{ $company?->name ?? config('saas.name') }}</strong></p>
        @if($company?->phone)<p class="pp-footer-contact"><i class="fas fa-phone"></i> {{ $company->phone }}</p>@endif
    </footer>
</body>
</html>
