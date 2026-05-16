@extends('layouts.app')

@section('title', 'Payment Successful')

@section('content')
<div class="text-center max-w-sm w-full">

    {{-- Animated Checkmark --}}
    <div class="flex justify-center mb-8">
        <div class="animate-circle w-24 h-24 rounded-full bg-emerald-500/20 border-2 border-emerald-400/40 flex items-center justify-center">
            <svg class="w-12 h-12" viewBox="0 0 48 48" fill="none">
                <path
                    class="animate-check"
                    d="M12 24L20 32L36 16"
                    stroke="#34d399"
                    stroke-width="3.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />
            </svg>
        </div>
    </div>

    {{-- Text --}}
    <h1 class="animate-text-1 text-3xl font-bold text-white mb-3">
        Payment Successful!
    </h1>

    <p class="animate-text-2 text-slate-400 mb-8">
        Thank you for your purchase. A receipt has been sent to your email.
    </p>

    {{-- Details --}}
    <div class="animate-text-3 bg-white/5 border border-white/10 rounded-2xl p-5 mb-8 text-left space-y-3">

        <div class="flex items-center gap-3">
            <div class="icon-success">
                ✔
            </div>
            <div>
                <p class="label">Status</p>
                <p class="value-success">Confirmed & Paid</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="icon-info">
                📦
            </div>
            <div>
                <p class="label">Product</p>
                <p class="value">Premium License — Lifetime Access</p>
            </div>
        </div>

    </div>

    {{-- CTA --}}
    <a href="{{ route('checkout.show') }}"
        class="btn-return">
        Return to Home
    </a>

</div>
@endsection
@push('styles')
<link rel="stylesheet" href="{{ asset('css/success.css') }}">
@endpush
