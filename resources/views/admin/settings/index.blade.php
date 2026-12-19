@extends('admin.layout.app')

@section('content')
@php
    $popularSearchRows = old('popular_searches', $settings['popular_searches']);
    $popularSearchRows = $popularSearchRows ?: [''];
    $testimonialRows = old('testimonials', $settings['testimonials']);
    $testimonialRows = $testimonialRows ?: [[]];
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
            if (!template || container.children.length >= (button.dataset.namePrefix === 'testimonials' ? 6 : 8)) return;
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

