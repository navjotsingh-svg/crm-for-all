@php
    $heading = $heading ?? $form->setting('heading', 'Get property details');
    $subheading = $subheading ?? ($form->setting('subheading') ?: $form->description);
    $design = $design ?? $form->designConfig();
    $isEmbed = $isEmbed ?? false;
    $isPreview = $isPreview ?? false;
    $logoUrl = $form->logoUrl();
    $initials = $company
        ? collect(explode(' ', $company->name))->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('')
        : '';
    $hasPairFields = $form->isFieldEnabled('city') && $form->isFieldEnabled('location');
    $hasPairSelects = $form->isFieldEnabled('budget') && $form->isFieldEnabled('property_type');
    $req = fn (string $key) => $form->isFieldRequired($key);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $heading }} — {{ $company?->name ?? config('app.name') }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($subheading ?? $heading), 160) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    @include('public.partials.capture-form-styles')
    <style>
        :root {
            --cf-hero-bg: {{ $design['hero'] ?? 'linear-gradient(145deg, #1e40af 0%, #2563eb 45%, #0ea5e9 100%)' }};
            --cf-primary: {{ $design['primary'] ?? '#2563eb' }};
            --cf-primary-light: {{ $design['primary_light'] ?? '#3b82f6' }};
            --cf-page-bg: {{ $design['page_bg'] ?? 'linear-gradient(165deg, #0f172a 0%, #1e293b 40%, #0f172a 100%)' }};
            --cf-glow: {{ $design['glow'] ?? 'rgba(37, 99, 235, 0.35)' }};
        }
        .cf-bg::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 60% at 10% 20%, var(--cf-glow) 0%, transparent 55%),
                radial-gradient(ellipse 70% 50% at 90% 80%, var(--cf-glow) 0%, transparent 50%);
            opacity: 0.65;
        }
        .cf-form-badge { color: var(--cf-primary); background: color-mix(in srgb, var(--cf-primary) 10%, white); border-color: color-mix(in srgb, var(--cf-primary) 20%, white); }
        .cf-input-wrap:focus-within i { color: var(--cf-primary); }
        .cf-field input:focus, .cf-field select:focus, .cf-field textarea:focus {
            border-color: var(--cf-primary-light);
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--cf-primary) 12%, transparent);
        }
    </style>
</head>
<body class="cf-page {{ $isEmbed ? 'cf-embed' : '' }}">
    <div class="cf-bg" aria-hidden="true"></div>

    <div class="cf-shell">
        <div class="cf-container">
        <div class="cf-layout">
            <aside class="cf-hero">
                <div class="cf-hero-inner">
                    @if($company)
                    <div class="cf-company-row">
                        <div class="cf-company-avatar">
                            @if($logoUrl)
                            <img src="{{ $logoUrl }}" alt="{{ $company->name }} logo">
                            @else
                            {{ $initials }}
                            @endif
                        </div>
                        <div>
                            <p class="cf-company-name">Enquiry with</p>
                            <p class="cf-company-tag">{{ $company->name }}</p>
                        </div>
                    </div>
                    @endif

                    <h1 class="cf-hero-title">{{ $heading }}</h1>
                    @if($subheading)
                    <p class="cf-hero-desc">{{ $subheading }}</p>
                    @else
                    <p class="cf-hero-desc">Share your requirements and our property experts will reach out with the best options for you.</p>
                    @endif

                    <ul class="cf-trust-list">
                        <li>
                            <span class="cf-trust-icon"><i class="fas fa-bolt"></i></span>
                            <span>Quick response from our sales team</span>
                        </li>
                        <li>
                            <span class="cf-trust-icon"><i class="fas fa-home"></i></span>
                            <span>Matched projects based on your budget &amp; location</span>
                        </li>
                        <li>
                            <span class="cf-trust-icon"><i class="fas fa-shield-alt"></i></span>
                            <span>Your details are kept private &amp; secure</span>
                        </li>
                    </ul>
                </div>

                @if(($callUrl ?? null) || ($whatsappUrl ?? null))
                <div class="cf-hero-contact">
                    @if($whatsappUrl ?? null)
                    <a href="{{ $whatsappUrl }}" class="cf-contact-chip" target="_blank" rel="noopener">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                    @endif
                    @if($callUrl ?? null)
                    <a href="{{ $callUrl }}" class="cf-contact-chip">
                        <i class="fas fa-phone-alt"></i> Call us
                    </a>
                    @endif
                </div>
                @endif
            </aside>

            <main class="cf-form-panel">
                @if(session('capture_success'))
                <div class="cf-success-panel">
                    <div class="cf-success-ring">
                        <div class="cf-success-icon"><i class="fas fa-check"></i></div>
                    </div>
                    <h2>You're all set!</h2>
                    <p>{{ $form->setting('success_message', 'Thank you! Our team will contact you shortly.') }}</p>
                    <div class="cf-success-actions">
                        @if($whatsappUrl ?? null)
                        <a href="{{ $whatsappUrl }}" class="cf-btn-outline" target="_blank" rel="noopener">
                            <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                        </a>
                        @endif
                        @if($callUrl ?? null)
                        <a href="{{ $callUrl }}" class="cf-btn-outline">
                            <i class="fas fa-phone"></i> Call now
                        </a>
                        @endif
                    </div>
                </div>
                @else
                <div class="cf-form-head">
                    <span class="cf-form-badge"><i class="fas fa-pen"></i> Enquiry form</span>
                    <h2>Tell us what you're looking for</h2>
                    <p>Fill in your details — takes less than a minute.</p>
                </div>

                <form method="POST" action="{{ route('capture-forms.public.submit', $form->public_token) }}">
                    @csrf
                    @if(request('utm_source'))<input type="hidden" name="utm_source" value="{{ request('utm_source') }}">@endif
                    @if(request('utm_medium'))<input type="hidden" name="utm_medium" value="{{ request('utm_medium') }}">@endif
                    @if(request('utm_campaign'))<input type="hidden" name="utm_campaign" value="{{ request('utm_campaign') }}">@endif

                    <div class="cf-honeypot" aria-hidden="true">
                        <label>Website</label>
                        <input type="text" name="company_website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="cf-field">
                        <label>Full name <span class="req">*</span></label>
                        <div class="cf-input-wrap">
                            <i class="fas fa-user"></i>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                class="@error('name') invalid @enderror" placeholder="Amit Sharma" autocomplete="name">
                        </div>
                        @error('name')<div class="cf-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                    </div>

                    <div class="cf-field">
                        <label>Mobile number <span class="req">*</span></label>
                        <div class="cf-input-wrap">
                            <i class="fas fa-phone"></i>
                            <input type="tel" name="phone" value="{{ old('phone') }}" required
                                class="@error('phone') invalid @enderror" placeholder="98XXX XXXXX" autocomplete="tel">
                        </div>
                        @error('phone')<div class="cf-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                    </div>

                    @if($form->isFieldEnabled('email'))
                    <div class="cf-field">
                        <label>Email @if($req('email'))<span class="req">*</span>@endif</label>
                        <div class="cf-input-wrap">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email" value="{{ old('email') }}" @if($req('email')) required @endif
                                class="@error('email') invalid @enderror" placeholder="you@email.com" autocomplete="email">
                        </div>
                        @error('email')<div class="cf-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                    </div>
                    @endif

                    @if($hasPairFields)
                    <div class="cf-fields-grid cf-fields-grid--pair">
                        <div class="cf-field">
                            <label>City @if($req('city'))<span class="req">*</span>@endif</label>
                            <div class="cf-input-wrap">
                                <i class="fas fa-city"></i>
                                <input type="text" name="city" value="{{ old('city') }}" @if($req('city')) required @endif placeholder="Kharar">
                            </div>
                            @error('city')<div class="cf-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        <div class="cf-field">
                            <label>Location / area @if($req('location'))<span class="req">*</span>@endif</label>
                            <div class="cf-input-wrap">
                                <i class="fas fa-map-marker-alt"></i>
                                <input type="text" name="location" value="{{ old('location') }}" @if($req('location')) required @endif placeholder="Near Airport Road">
                            </div>
                            @error('location')<div class="cf-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                    </div>
                    @else
                        @if($form->isFieldEnabled('city'))
                        <div class="cf-field">
                            <label>City @if($req('city'))<span class="req">*</span>@endif</label>
                            <div class="cf-input-wrap">
                                <i class="fas fa-city"></i>
                                <input type="text" name="city" value="{{ old('city') }}" @if($req('city')) required @endif placeholder="Kharar">
                            </div>
                            @error('city')<div class="cf-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        @endif
                        @if($form->isFieldEnabled('location'))
                        <div class="cf-field">
                            <label>Location / area @if($req('location'))<span class="req">*</span>@endif</label>
                            <div class="cf-input-wrap">
                                <i class="fas fa-map-marker-alt"></i>
                                <input type="text" name="location" value="{{ old('location') }}" @if($req('location')) required @endif placeholder="Sector, landmark">
                            </div>
                            @error('location')<div class="cf-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        @endif
                    @endif

                    @if($hasPairSelects)
                    <div class="cf-fields-grid cf-fields-grid--pair">
                        @if($form->isFieldEnabled('budget'))
                        <div class="cf-field">
                            <label>Budget @if($req('budget'))<span class="req">*</span>@endif</label>
                            <div class="cf-input-wrap">
                                <i class="fas fa-rupee-sign"></i>
                                <select name="budget" @if($req('budget')) required @endif>
                                    <option value="">{{ $req('budget') ? 'Select budget' : 'Select budget (optional)' }}</option>
                                    @foreach($budgetOptions as $budget)
                                    <option value="{{ $budget }}" @selected(old('budget') === $budget)>{{ $budget }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('budget')<div class="cf-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        @endif
                        @if($form->isFieldEnabled('property_type'))
                        <div class="cf-field">
                            <label>Property type @if($req('property_type'))<span class="req">*</span>@endif</label>
                            <div class="cf-input-wrap">
                                <i class="fas fa-building"></i>
                                <select name="property_type" @if($req('property_type')) required @endif>
                                    <option value="">{{ $req('property_type') ? 'Select type' : 'Select type (optional)' }}</option>
                                    @foreach($propertyTypes as $type)
                                    <option value="{{ $type }}" @selected(old('property_type') === $type)>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('property_type')<div class="cf-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        @endif
                    </div>
                    @else
                        @if($form->isFieldEnabled('budget'))
                        <div class="cf-field">
                            <label>Budget @if($req('budget'))<span class="req">*</span>@endif</label>
                            <div class="cf-input-wrap">
                                <i class="fas fa-rupee-sign"></i>
                                <select name="budget" @if($req('budget')) required @endif>
                                    <option value="">{{ $req('budget') ? 'Select budget' : 'Select budget (optional)' }}</option>
                                    @foreach($budgetOptions as $budget)
                                    <option value="{{ $budget }}" @selected(old('budget') === $budget)>{{ $budget }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('budget')<div class="cf-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        @endif
                        @if($form->isFieldEnabled('property_type'))
                        <div class="cf-field">
                            <label>Property type @if($req('property_type'))<span class="req">*</span>@endif</label>
                            <div class="cf-input-wrap">
                                <i class="fas fa-building"></i>
                                <select name="property_type" @if($req('property_type')) required @endif>
                                    <option value="">{{ $req('property_type') ? 'Select type' : 'Select type (optional)' }}</option>
                                    @foreach($propertyTypes as $type)
                                    <option value="{{ $type }}" @selected(old('property_type') === $type)>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('property_type')<div class="cf-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>
                        @endif
                    @endif

                    @if($form->isFieldEnabled('project'))
                    <div class="cf-field">
                        <label>Interested project @if($req('project'))<span class="req">*</span>@endif</label>
                        <div class="cf-input-wrap">
                            <i class="fas fa-home"></i>
                            <select name="project" @if($req('project')) required @endif>
                                <option value="">{{ $req('project') ? 'Select project' : 'Select project (optional)' }}</option>
                                @foreach($projects as $projectName)
                                <option value="{{ $projectName }}" @selected(old('project') === $projectName)>{{ $projectName }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('project')<div class="cf-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                    </div>
                    @endif

                    @if($form->isFieldEnabled('notes'))
                    <div class="cf-field">
                        <label>Your requirements @if($req('notes'))<span class="req">*</span>@endif</label>
                        <div class="cf-input-wrap">
                            <i class="fas fa-comment-alt cf-icon-top"></i>
                            <textarea name="notes" rows="3" @if($req('notes')) required @endif placeholder="2BHK near Airport Road, possession by 2026…">{{ old('notes') }}</textarea>
                        </div>
                        @error('notes')<div class="cf-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                    </div>
                    @endif

                    <button type="{{ $isPreview ? 'button' : 'submit' }}" class="cf-submit" @if($isPreview) disabled @endif>
                        @if($isPreview)
                        Preview only
                        @else
                        Submit enquiry <i class="fas fa-arrow-right"></i>
                        @endif
                    </button>

                    <p class="cf-secure-note">
                        <i class="fas fa-lock"></i> Your information is secure and never shared
                    </p>
                </form>
                @endif
            </main>
        </div>

        <p class="cf-foot">Powered by secure lead capture</p>
        </div>
    </div>
</body>
</html>
