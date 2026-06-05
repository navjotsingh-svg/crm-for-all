@php
    $project = $project ?? null;
    $possessionStatuses = $possessionStatuses ?? config('projects.possession_statuses', []);
    $unitTypeOptions = $unitTypeOptions ?? config('projects.unit_type_options', []);
    $amenityOptions = $amenityOptions ?? config('projects.amenity_options', []);
    $selectedUnits = old('unit_types', $project->unit_types ?? []);
    $selectedAmenities = old('amenities', $project->amenities ?? []);
@endphp

<div class="crm-project-form-section mb-4">
    <h5 class="font-weight-bold mb-3"><i class="fas fa-id-card text-primary mr-2"></i>Project identity</h5>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Builder / developer</label>
            <input type="text" name="builder_name" class="form-control @error('builder_name') is-invalid @enderror"
                value="{{ old('builder_name', $project->builder_name ?? '') }}" placeholder="e.g. ABC Developers">
            @error('builder_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">RERA registration no.</label>
            <input type="text" name="rera_number" class="form-control @error('rera_number') is-invalid @enderror"
                value="{{ old('rera_number', $project->rera_number ?? '') }}" placeholder="State RERA ID">
            @error('rera_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">City</label>
            <input type="text" name="city" class="form-control" value="{{ old('city', $project->city ?? '') }}" placeholder="Noida">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">State</label>
            <input type="text" name="state" class="form-control" value="{{ old('state', $project->state ?? '') }}" placeholder="Uttar Pradesh">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">Pincode</label>
            <input type="text" name="pincode" class="form-control" value="{{ old('pincode', $project->pincode ?? '') }}" placeholder="201301">
        </div>
        <div class="col-12 mb-0">
            <label class="form-label fw-semibold">Google Maps link</label>
            <input type="url" name="maps_url" class="form-control @error('maps_url') is-invalid @enderror"
                value="{{ old('maps_url', $project->maps_url ?? '') }}" placeholder="https://maps.google.com/...">
            @error('maps_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="crm-project-form-section mb-4">
    <h5 class="font-weight-bold mb-3"><i class="fas fa-building text-info mr-2"></i>Configuration</h5>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">Towers / blocks</label>
            <input type="number" name="total_towers" min="0" class="form-control"
                value="{{ old('total_towers', $project->total_towers ?? '') }}" placeholder="e.g. 3">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">Floors (typical)</label>
            <input type="number" name="total_floors" min="0" class="form-control"
                value="{{ old('total_floors', $project->total_floors ?? '') }}" placeholder="e.g. 18">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label fw-semibold">Total units</label>
            <input type="number" name="total_units" min="0" class="form-control"
                value="{{ old('total_units', $project->total_units ?? '') }}" placeholder="e.g. 240">
        </div>
        <div class="col-12 mb-3">
            <label class="form-label fw-semibold d-block">Unit types available</label>
            <div class="d-flex flex-wrap gap-2">
                @foreach($unitTypeOptions as $value => $label)
                <label class="crm-check-chip">
                    <input type="checkbox" name="unit_types[]" value="{{ $value }}"
                        {{ in_array($value, $selectedUnits, true) ? 'checked' : '' }}>
                    <span>{{ $label }}</span>
                </label>
                @endforeach
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Area min (sq.ft)</label>
            <input type="number" step="0.01" name="area_min" class="form-control"
                value="{{ old('area_min', $project->area_min ?? '') }}" placeholder="850">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Area max (sq.ft)</label>
            <input type="number" step="0.01" name="area_max" class="form-control"
                value="{{ old('area_max', $project->area_max ?? '') }}" placeholder="2200">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Price from (₹)</label>
            <input type="number" step="0.01" name="price_min" class="form-control"
                value="{{ old('price_min', $project->price_min ?? '') }}" placeholder="4500000">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Price to (₹)</label>
            <input type="number" step="0.01" name="price_max" class="form-control"
                value="{{ old('price_max', $project->price_max ?? '') }}" placeholder="12500000">
        </div>
    </div>
</div>

<div class="crm-project-form-section mb-4">
    <h5 class="font-weight-bold mb-3"><i class="fas fa-calendar-alt text-warning mr-2"></i>Possession</h5>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Possession status</label>
            <select name="possession_status" class="form-control custom-select">
                <option value="">— Select —</option>
                @foreach($possessionStatuses as $value => $label)
                <option value="{{ $value }}" {{ old('possession_status', $project->possession_status ?? '') === $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Expected possession date</label>
            <input type="date" name="possession_date" class="form-control"
                value="{{ old('possession_date', optional($project?->possession_date)->format('Y-m-d')) }}">
        </div>
    </div>
</div>

<div class="crm-project-form-section mb-4">
    <h5 class="font-weight-bold mb-3"><i class="fas fa-images text-success mr-2"></i>Visuals &amp; floor plans</h5>

    @if($project && $project->heroImageUrl())
    <div class="mb-3">
        <label class="form-label fw-semibold d-block">Current hero image</label>
        <img src="{{ $project->heroImageUrl() }}" alt="{{ $project->name }}" class="crm-project-thumb-lg">
        <p class="small text-muted mt-1 mb-0">Upload a new file below to replace it.</p>
    </div>
    @endif
    <div class="mb-3">
        <label class="form-label fw-semibold">Hero / main visual</label>
        <input type="file" name="hero_image" class="form-control-file" accept="image/*">
        <small class="text-muted">Main project image shown in listings (JPG, PNG, max 5 MB).</small>
        @error('hero_image')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    @if($project && $project->gallery->isNotEmpty())
    <div class="mb-3">
        <label class="form-label fw-semibold d-block">Gallery</label>
        <div class="crm-project-media-grid">
            @foreach($project->gallery as $item)
            <label class="crm-project-media-item">
                <img src="{{ $item->url() }}" alt="">
                <span class="media-remove">
                    <input type="checkbox" name="remove_media[]" value="{{ $item->id }}"> Remove
                </span>
            </label>
            @endforeach
        </div>
    </div>
    @endif
    <div class="mb-3">
        <label class="form-label fw-semibold">Add gallery photos</label>
        <input type="file" name="gallery_files[]" class="form-control-file" accept="image/*" multiple>
        <small class="text-muted">Project photos, renders, site progress (multiple allowed).</small>
    </div>

    @if($project && $project->floorPlans->isNotEmpty())
    <div class="mb-3">
        <label class="form-label fw-semibold d-block">Existing floor plans</label>
        <ul class="list-unstyled mb-0">
            @foreach($project->floorPlans as $item)
            <li class="d-flex align-items-center justify-content-between border rounded px-3 py-2 mb-2">
                <span>
                    <i class="fas fa-layer-group text-muted mr-2"></i>
                    {{ $item->title ?: 'Floor plan' }}
                    <a href="{{ $item->url() }}" target="_blank" rel="noopener" class="small ml-2">View</a>
                </span>
                <label class="mb-0 small text-danger">
                    <input type="checkbox" name="remove_media[]" value="{{ $item->id }}"> Remove
                </label>
            </li>
            @endforeach
        </ul>
    </div>
    @endif
    <div class="mb-3">
        <label class="form-label fw-semibold">Add floor plans</label>
        <input type="file" name="floor_plan_files[]" class="form-control-file" accept="image/*,.pdf" multiple>
        <small class="text-muted">Upload one or more floor plan images or PDFs (max 10 MB each).</small>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Floor plan labels <span class="text-muted font-weight-normal">(optional, same order as files)</span></label>
        <input type="text" name="floor_plan_titles[]" class="form-control mb-2" placeholder="e.g. 2 BHK — Tower A">
        <input type="text" name="floor_plan_titles[]" class="form-control mb-2" placeholder="e.g. 3 BHK — Tower B">
        <input type="text" name="floor_plan_titles[]" class="form-control" placeholder="e.g. Master plan">
    </div>

    @if($project && $project->brochures->isNotEmpty())
    @php $brochure = $project->brochures->first(); @endphp
    <div class="mb-2">
        <label class="form-label fw-semibold d-block">Current brochure</label>
        <a href="{{ $brochure->url() }}" target="_blank" rel="noopener"><i class="fas fa-file-pdf mr-1"></i> Download brochure</a>
        <label class="ml-3 small text-danger mb-0">
            <input type="checkbox" name="remove_media[]" value="{{ $brochure->id }}"> Remove
        </label>
    </div>
    @endif
    <div class="mb-0">
        <label class="form-label fw-semibold">Brochure (PDF or image)</label>
        <input type="file" name="brochure_file" class="form-control-file" accept=".pdf,image/*">
    </div>
</div>

<div class="crm-project-form-section mb-4">
    <h5 class="font-weight-bold mb-3"><i class="fas fa-star text-warning mr-2"></i>Highlights &amp; amenities</h5>
    <div class="mb-3">
        <label class="form-label fw-semibold d-block">Amenities</label>
        <div class="d-flex flex-wrap gap-2">
            @foreach($amenityOptions as $value => $label)
            <label class="crm-check-chip">
                <input type="checkbox" name="amenities[]" value="{{ $value }}"
                    {{ in_array($value, $selectedAmenities, true) ? 'checked' : '' }}>
                <span>{{ $label }}</span>
            </label>
            @endforeach
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Key highlights</label>
        <textarea name="highlights" class="form-control" rows="3"
            placeholder="Corner units, metro nearby, payment plan, special offers…">{{ old('highlights', $project->highlights ?? '') }}</textarea>
    </div>
</div>

<style>
.crm-project-form-section {
    border: 1px solid #e8eef4;
    border-radius: 12px;
    padding: 1.25rem;
    background: #fafbfc;
}
.crm-check-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    border: 1px solid #dbe3ec;
    border-radius: 50px;
    padding: 0.35rem 0.75rem;
    background: #fff;
    font-size: 0.85rem;
    margin: 0;
    cursor: pointer;
}
.crm-check-chip input { margin: 0; }
.crm-project-thumb-lg {
    max-width: 220px;
    max-height: 140px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
}
.crm-project-media-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
}
.crm-project-media-item {
    position: relative;
    width: 96px;
    margin: 0;
    cursor: pointer;
}
.crm-project-media-item img {
    width: 96px;
    height: 72px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
}
.crm-project-media-item .media-remove {
    display: block;
    font-size: 0.68rem;
    color: #dc2626;
    margin-top: 0.2rem;
}
</style>
