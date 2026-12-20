@extends('admin.layout.app')

@section('content')
@php
    $popularSearchRows = old('popular_searches', $settings['popular_searches']);
    $popularSearchRows = $popularSearchRows ?: [''];
    $testimonialRows = old('testimonials', $settings['testimonials']);
    $testimonialRows = $testimonialRows ?: [[]];
    $priceRanges = old('price_ranges', $settings['price_ranges']);
    $socialRows = old('social_links', $settings['social_links']);
    $socialRows = $socialRows ?: [[]];
    $homepageCopy = old('homepage_copy', $settings['homepage_copy']);
    $copyGroups = [
        'Hero' => ['hero_title' => 'Heading', 'hero_description' => 'Description'],
        'Homepage statistics' => ['stats_catalog_label' => 'Phone count label', 'stats_brands_label' => 'Brand count label', 'stats_ai_label' => 'AI count label', 'stats_guides_label' => 'Guide count label'],
        'Use case section' => ['use_cases_eyebrow' => 'Eyebrow', 'use_cases_title' => 'Heading', 'use_cases_description' => 'Description'],
        'Brands section' => ['brands_eyebrow' => 'Eyebrow', 'brands_title' => 'Heading'],
        'Latest phones' => ['latest_eyebrow' => 'Eyebrow', 'latest_title' => 'Heading', 'latest_description' => 'Description'],
        'Feature cards' => ['features_compare_title' => 'Compare title', 'features_compare_description' => 'Compare description', 'features_guides_title' => 'Guides title', 'features_guides_description' => 'Guides description', 'features_ai_title' => 'AI title', 'features_ai_description' => 'AI description'],
        'Popular phones' => ['popular_eyebrow' => 'Eyebrow', 'popular_title' => 'Heading', 'budget_eyebrow' => 'Value section eyebrow'],
        'Comparisons' => ['comparisons_eyebrow' => 'Eyebrow', 'comparisons_title' => 'Heading', 'comparisons_description' => 'Description'],
        'Spotlight' => ['spotlight_eyebrow' => 'Eyebrow', 'spotlight_title' => 'Heading', 'spotlight_description' => 'Description'],
        'Testimonials' => ['testimonials_eyebrow' => 'Eyebrow', 'testimonials_title' => 'Heading', 'testimonials_description' => 'Description'],
        'Upcoming phones' => ['upcoming_eyebrow' => 'Eyebrow', 'upcoming_title' => 'Heading'],
        'Guides' => ['guides_eyebrow' => 'Eyebrow', 'guides_title' => 'Heading'],
        'Final call to action' => ['cta_title' => 'Heading', 'cta_description' => 'Description'],
    ];
@endphp
<div class="max-w-3xl space-y-5">
    <div><h1 class="text-2xl font-semibold">Settings</h1><p class="text-sm text-muted-foreground">Site identity and public feature visibility.</p></div>
    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-5 rounded-xl border bg-white p-6 shadow-sm">
        @csrf @method('PUT')
        <label class="form-label">Site name<input name="site_name" maxlength="80" required value="{{ old('site_name', $settings['site_name']) }}" class="form-control"></label>
        <label class="form-label">Contact email<input name="contact_email" type="email" maxlength="255" required value="{{ old('contact_email', $settings['contact_email']) }}" class="form-control"></label>
        <div class="form-check form-switch">
            <input type="hidden" name="enable_ai" value="0"><input id="enable-ai" name="enable_ai" value="1" type="checkbox" class="form-check-input" @checked(old('enable_ai', $settings['enable_ai']))>
            <label for="enable-ai" class="form-check-label fw-medium">Enable AI assistant</label>
            <p class="text-xs text-muted mb-0">Show the AI assistant page and related public links.</p>
        </div>
        <div class="form-check form-switch">
            <input type="hidden" name="show_upcoming" value="0"><input id="show-upcoming" name="show_upcoming" value="1" type="checkbox" class="form-check-input" @checked(old('show_upcoming', $settings['show_upcoming']))>
            <label for="show-upcoming" class="form-check-label fw-medium">Show upcoming devices</label>
            <p class="text-xs text-muted mb-0">Show upcoming devices on the public site.</p>
        </div>
        <section class="border-t pt-4">
            <h2 class="h5">Price range pages</h2>
            <p class="text-xs text-muted">Edit labels, descriptions, and price boundaries. Minimum is inclusive; maximum is exclusive. Range URLs stay fixed.</p>
            @foreach($priceRanges as $key => $range)
                <div class="grid gap-2 rounded border p-3 mb-3 sm:grid-cols-2">
                    <strong class="sm:col-span-2">{{ $key }}</strong>
                    <label class="form-label">Page title<input name="price_ranges[{{ $key }}][label]" maxlength="80" required value="{{ $range['label'] }}" class="form-control"></label>
                    <label class="form-label">Description<input name="price_ranges[{{ $key }}][description]" maxlength="200" required value="{{ $range['description'] }}" class="form-control"></label>
                    <label class="form-label">Minimum price<input name="price_ranges[{{ $key }}][min]" type="number" min="0" value="{{ $range['min'] }}" class="form-control"></label>
                    <label class="form-label">Maximum price<input name="price_ranges[{{ $key }}][max]" type="number" min="1" value="{{ $range['max'] }}" class="form-control"></label>
                </div>
            @endforeach
            @error('price_ranges.*')<div class="text-danger text-sm">{{ $message }}</div>@enderror
        </section>
        <section class="border-t pt-4">
            <h2 class="h5">Homepage section copy</h2>
            <p class="text-xs text-muted">Edit the homepage headings, descriptions, and feature-card copy.</p>
            @foreach($copyGroups as $group => $fields)
                <div class="grid gap-2 rounded border p-3 mb-3 sm:grid-cols-2">
                    <strong class="sm:col-span-2">{{ $group }}</strong>
                    @foreach($fields as $key => $label)
                        <label class="form-label">{{ $label }}
                            @if(str_ends_with($key, 'description'))
                                <textarea name="homepage_copy[{{ $key }}]" maxlength="220" required class="form-control">{{ $homepageCopy[$key] }}</textarea>
                            @else
                                <input name="homepage_copy[{{ $key }}]" maxlength="220" required value="{{ $homepageCopy[$key] }}" class="form-control">
                            @endif
                        </label>
                    @endforeach
                </div>
            @endforeach
            @error('homepage_copy.*')<div class="text-danger text-sm">{{ $message }}</div>@enderror
        </section>
        <section class="border-t pt-4">
            <h2 class="h5">Footer social links</h2>
            <p class="text-xs text-muted">Add up to six external social profiles. The contact email link is always shown separately.</p>
            <div id="social-link-rows" class="space-y-2">
                @foreach($socialRows as $index => $social)
                    <div class="grid gap-2 rounded border p-3 sm:grid-cols-3" data-setting-row>
                        <input name="social_links[{{ $index }}][label]" maxlength="40" value="{{ $social['label'] ?? '' }}" class="form-control" placeholder="Network name">
                        <input name="social_links[{{ $index }}][url]" type="url" maxlength="500" value="{{ $social['url'] ?? '' }}" class="form-control" placeholder="Profile URL">
                        <div class="flex gap-2"><select name="social_links[{{ $index }}][icon]" class="form-select"><option value="">Choose icon</option>@foreach(['bi-twitter-x' => 'X', 'bi-instagram' => 'Instagram', 'bi-facebook' => 'Facebook', 'bi-youtube' => 'YouTube', 'bi-linkedin' => 'LinkedIn', 'bi-github' => 'GitHub'] as $icon => $name)<option value="{{ $icon }}" @selected(($social['icon'] ?? '') === $icon)>{{ $name }}</option>@endforeach</select><button type="button" class="btn btn-outline-danger" data-remove-row aria-label="Remove social link">Remove</button></div>
                    </div>
                @endforeach
            </div>
            @error('social_links.*')<div class="text-danger text-sm">{{ $message }}</div>@enderror
            <button type="button" class="btn btn-sm btn-outline-secondary mt-2" data-add-row="social-link-rows" data-name-prefix="social_links">Add social link</button>
        </section>
        <section class="border-t pt-4">
            <h2 class="h5">Homepage popular searches</h2>
            <p class="text-xs text-muted">Add up to eight search chips shown below the homepage search box.</p>
            <div id="popular-search-rows" class="space-y-2">
                @foreach($popularSearchRows as $index => $term)
                    <div class="flex gap-2" data-setting-row>
                        <input name="popular_searches[{{ $index }}]" maxlength="120" value="{{ $term }}" class="form-control" placeholder="For example, Galaxy S24">
                        <button type="button" class="btn btn-outline-danger" data-remove-row aria-label="Remove search">Remove</button>
                    </div>
                @endforeach
            </div>
            @error('popular_searches.*')<div class="text-danger text-sm">{{ $message }}</div>@enderror
            <button type="button" class="btn btn-sm btn-outline-secondary mt-2" data-add-row="popular-search-rows" data-name-prefix="popular_searches">Add search</button>
        </section>
        <section class="border-t pt-4">
            <h2 class="h5">Homepage testimonials</h2>
            <p class="text-xs text-muted">Add up to six testimonials. Name and quote are required for a row to appear.</p>
            <div id="testimonial-rows" class="space-y-3">
                @foreach($testimonialRows as $index => $testimonial)
                    <div class="grid gap-2 rounded border p-3 sm:grid-cols-2" data-setting-row>
                        <input name="testimonials[{{ $index }}][name]" maxlength="80" value="{{ $testimonial['name'] ?? '' }}" class="form-control" placeholder="Name">
                        <input name="testimonials[{{ $index }}][role]" maxlength="80" value="{{ $testimonial['role'] ?? '' }}" class="form-control" placeholder="Role or description">
                        <textarea name="testimonials[{{ $index }}][quote]" maxlength="500" class="form-control sm:col-span-2" placeholder="Testimonial">{{ $testimonial['quote'] ?? '' }}</textarea>
                        <input name="testimonials[{{ $index }}][avatar]" type="url" maxlength="500" value="{{ $testimonial['avatar'] ?? '' }}" class="form-control" placeholder="Avatar image URL (optional)">
                        <button type="button" class="btn btn-outline-danger sm:justify-self-end" data-remove-row>Remove testimonial</button>
                    </div>
                @endforeach
            </div>
            @error('testimonials.*')<div class="text-danger text-sm">{{ $message }}</div>@enderror
            <button type="button" class="btn btn-sm btn-outline-secondary mt-2" data-add-row="testimonial-rows" data-name-prefix="testimonials">Add testimonial</button>
        </section>
        <div class="flex justify-end"><button class="btn btn-dark">Save changes</button></div>
    </form>
</div>
<script>
    (() => {
        const templates = new Map([...document.querySelectorAll('[data-setting-row]')].map((row) => [row.parentElement.id, row.cloneNode(true)]));
        document.querySelectorAll('[data-add-row]').forEach((button) => button.addEventListener('click', () => {
            const container = document.getElementById(button.dataset.addRow);
            const template = container.querySelector('[data-setting-row]') || templates.get(container.id);
            const limit = button.dataset.namePrefix === 'testimonials' || button.dataset.namePrefix === 'social_links' ? 6 : 8;
            if (!template || container.children.length >= limit) return;
            const clone = template.cloneNode(true);
            const index = Date.now();
            clone.querySelectorAll('[name]').forEach((field) => {
                field.name = field.name.replace(/\[\d+\]/, `[${index}]`);
                field.value = '';
            });
            container.append(clone);
        }));
        document.addEventListener('click', (event) => {
            const button = event.target.closest('[data-remove-row]');
            if (button) button.closest('[data-setting-row]').remove();
        });
    })();
</script>
@endsection

