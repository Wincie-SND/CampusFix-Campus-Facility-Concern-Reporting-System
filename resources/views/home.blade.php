@extends('layouts.app')

@section('title', 'Report a campus facility concern')

@section('standalone')
<main>
    <section class="cf-entry relative overflow-hidden bg-campus-ink">
        <div class="absolute -right-24 -top-32 h-96 w-96 rounded-full border-[44px] border-white/[.04]"></div>
        <div class="absolute -bottom-48 right-[18%] h-96 w-96 rounded-full border-[1px] border-white/[.08]"></div>
        <div class="cf-entry-content relative">
            <div class="cf-entry-intro">
                <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[.06] px-3 py-1.5 text-xs font-semibold tracking-wide text-blue-100">
                    <span class="h-2 w-2 rounded-full bg-campus-gold"></span>
                    A better campus starts with a report
                </div>
                <h1 class="cf-entry-title font-extrabold tracking-tight text-white">
                    Help us keep your campus <span class="text-campus-gold">working well.</span>
                </h1>
                <p class="cf-entry-description text-base leading-7 text-blue-100/80">
                    Notice a damaged chair, a faulty light, or equipment that needs attention? Send a clear report and follow its progress from review to resolution.
                </p>
                <div class="cf-entry-actions">
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-3 rounded-xl bg-campus-gold text-sm font-extrabold text-campus-ink shadow-lg shadow-black/10 transition hover:bg-amber-300">
                        Submit a concern <span aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('login') }}" class="cf-entry-signin inline-flex items-center justify-center rounded-xl border border-white/20 text-sm font-semibold transition hover:bg-white/10">Sign in to track a report</a>
                </div>
                <p class="mt-4 text-xs text-blue-100/55">For students, guests, faculty, and university staff</p>
            </div>

            <div class="relative">
                <div class="absolute -left-5 -top-5 h-24 w-24 rounded-3xl bg-campus-gold/15"></div>
                <div class="relative rounded-3xl border border-white/15 bg-white p-6 shadow-2xl shadow-black/20">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[.16em] text-campus-blue">A simple process</p>
                            <h2 class="mt-2 text-xl font-extrabold text-campus-ink">From concern to care</h2>
                        </div>
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-blue-50 text-campus-blue" aria-hidden="true">
                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M7 3.8h7l4 4V20H7a2 2 0 0 1-2-2V5.8a2 2 0 0 1 2-2Z"/><path d="M14 4v4h4M8.5 12h7M8.5 15.5h7" stroke-linecap="round"/></svg>
                        </span>
                    </div>
                    <ol class="cf-entry-steps" role="list">
                        <li class="flex gap-3">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-blue-50 text-xs font-extrabold text-campus-blue" aria-hidden="true">01</span>
                            <div><h3 class="font-bold text-campus-ink">Tell us what needs attention</h3><p class="mt-1 text-sm leading-6 text-slate-500">Choose a category, add the campus location, and describe the issue.</p></div>
                        </li>
                        <li class="flex gap-3">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-amber-50 text-xs font-extrabold text-amber-700" aria-hidden="true">02</span>
                            <div><h3 class="font-bold text-campus-ink">Staff and faculty review it</h3><p class="mt-1 text-sm leading-6 text-slate-500">Your report enters a shared queue for authorized campus reviewers.</p></div>
                        </li>
                        <li class="flex gap-3">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-emerald-50 text-xs font-extrabold text-emerald-700" aria-hidden="true">03</span>
                            <div><h3 class="font-bold text-campus-ink">Follow the status</h3><p class="mt-1 text-sm leading-6 text-slate-500">Check your report for its latest status and review notes.</p></div>
                        </li>
                    </ol>
                    <div class="mt-5 rounded-2xl bg-campus-pale px-4 py-3 text-xs leading-5 text-slate-500"><span class="font-bold text-campus-ink">CampusFix keeps it focused:</span> facility reports, records, and status tracking in one place.</div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
