@extends('admin.layout.app')

@section('content')
<div class="max-w-2xl space-y-5">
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
        <div class="flex justify-end"><button class="btn btn-dark">Save changes</button></div>
    </form>
</div>
@endsection
