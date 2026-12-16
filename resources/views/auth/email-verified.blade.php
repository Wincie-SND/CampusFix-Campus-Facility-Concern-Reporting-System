@extends('layouts.app')

@section('title', 'Email verified')

@section('content')
<main class="cf-auth-wrap cf-recovery-wrap">
    <section class="cf-auth-card cf-recovery-card">
        <p class="cf-eyebrow">Account ready</p>
        <h1>Email verified</h1>
        <p><strong>{{ $email }}</strong> is verified. Your CampusFix account is ready to use on this device.</p>
        <div class="cf-auth-form">
            <a href="{{ route('login') }}" class="cf-button cf-button-primary">Continue to sign in</a>
        </div>
    </section>
</main>
@endsection
