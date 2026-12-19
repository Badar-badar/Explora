@extends('layouts.app')

@section('content')
<section class="container-page py-5" style="max-width: 34rem">
    <div class="rounded-4 border bg-white p-4 p-md-5 shadow-sm">
        <div class="mb-4">
            <span class="text-primary"><i class="bi bi-shield-lock"></i> Admin access</span>
            <h1 class="h3 mt-2 mb-1">Sign in</h1>
            <p class="text-muted mb-0">Use an active administrator or editor account.</p>
        </div>
        @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        <form action="{{ route('login.store') }}" method="POST" class="d-grid gap-3">
            @csrf
            <label class="form-label">Email<input class="form-control" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus></label>
            <label class="form-label">Password<input class="form-control" type="password" name="password" autocomplete="current-password" required></label>
            <label class="form-check"><input class="form-check-input" type="checkbox" name="remember" value="1"><span class="form-check-label">Remember me</span></label>
            <button class="btn btn-primary">Sign in</button>
        </form>
    </div>
</section>
@endsection
