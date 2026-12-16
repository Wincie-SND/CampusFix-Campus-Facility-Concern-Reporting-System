@extends('layouts.app')

@section('title', 'Faculty accounts')

@section('content')
<main class="cf-faculty-accounts">
    <header class="cf-page-heading">
        <div>
            <p class="cf-eyebrow">Staff tools</p>
            <h1 class="cf-page-title">Faculty accounts</h1>
            <p class="cf-page-subtitle">Create faculty access and send a secure link to set a password.</p>
        </div>
    </header>

    <div class="cf-admin-grid cf-admin-grid-full">
        <section class="cf-panel cf-faculty-form-panel">
            <div class="cf-form-heading">
                <p class="cf-eyebrow">Staff-only action</p>
                <h2 class="cf-form-title">Create a faculty account</h2>
                <p class="cf-form-intro">The faculty member will set their own password and verify their email.</p>
            </div>

            @if($errors->any())
                <div class="cf-form-errors" role="alert">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('admin.faculty.store') }}" method="POST" class="cf-settings-fields">
                @csrf
                <div class="cf-field">
                    <label for="name" class="cf-label">Faculty full name</label>
                    <input class="cf-control" id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="120" autocomplete="name" placeholder="Enter full name">
                    @error('name')<p class="cf-help">{{ $message }}</p>@enderror
                </div>
                <div class="cf-field">
                    <label for="email" class="cf-label">Faculty email address</label>
                    <input class="cf-control" id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" placeholder="name@university.edu">
                    @error('email')<p class="cf-help">{{ $message }}</p>@enderror
                </div>
                <div class="cf-form-actions">
                    <button class="cf-button cf-button-primary" type="submit">Create faculty account</button>
                </div>
            </form>
        </section>

        <section class="cf-panel cf-queue-panel">
            <div class="cf-section-head">
                <div>
                    <h2 class="cf-section-title">Faculty directory</h2>
                    <p class="cf-section-copy">Only staff can create faculty accounts or resend setup links.</p>
                </div>
                <span class="cf-queue-meta">{{ $facultyAccounts->total() }} accounts</span>
            </div>

            @if($facultyAccounts->isEmpty())
                <div class="cf-empty"><strong>No faculty accounts yet</strong>Create an account above to invite a faculty member.</div>
            @else
                <div class="cf-report-table-wrap">
                    <table class="cf-report-table">
                        <thead><tr><th>Name</th><th>Email</th><th>Account</th><th>Action</th></tr></thead>
                        <tbody>
                            @foreach($facultyAccounts as $faculty)
                                <tr>
                                    <td>{{ $faculty->name }}</td>
                                    <td>{{ $faculty->email }}</td>
                                    <td>{{ $faculty->hasVerifiedEmail() ? 'Verified' : 'Setup pending' }}</td>
                                    <td>
                                        @unless($faculty->hasVerifiedEmail())
                                            <form action="{{ route('admin.faculty.setup-link', $faculty) }}" method="POST">
                                                @csrf
                                                <button class="cf-button cf-button-outline" type="submit">Resend setup link</button>
                                            </form>
                                        @else
                                            <span class="cf-queue-meta">Active</span>
                                        @endunless
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($facultyAccounts->hasPages())
                    <div class="cf-pagination"><span>Page {{ $facultyAccounts->currentPage() }} of {{ $facultyAccounts->lastPage() }}</span><div class="cf-pagination-links">{{ $facultyAccounts->links() }}</div></div>
                @endif
            @endif
        </section>
    </div>
</main>
@endsection
