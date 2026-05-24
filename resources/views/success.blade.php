@extends('layouts.app')

@section('title', 'Payment Successful')

@section('background')
background: linear-gradient(135deg, #022c22 0%, #065f46 50%, #022c22 100%);
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/success.css') }}">
@endpush

@section('content')
<div class="text-center max-w-sm w-full">

    <div class="pop-in flex justify-center mb-8">
        <div class="w-24 h-24 rounded-full bg-emerald-500/20 border border-emerald-400 flex items-center justify-center">
            <span class="text-3xl text-emerald-400">✓</span>
        </div>
    </div>

    <h1 class="text-3xl font-bold text-white mb-3">
        Payment Successful!
    </h1>

    <p class="text-slate-400 mb-8">
        Thank you for your purchase. A receipt has been sent to your email.
    </p>

    <div class="bg-white/5 border border-white/10 rounded-2xl p-5 mb-8 text-left space-y-3">

        <div class="flex items-center gap-3">
            <span class="text-emerald-400">✔</span>
            <div>
                <p class="text-slate-400 text-sm">Status</p>
                <p class="text-white font-semibold">Confirmed & Paid</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <span>📦</span>
            <div>
                <p class="text-slate-400 text-sm">Product</p>
                <p class="text-white font-semibold">Premium License — Lifetime Access</p>
            </div>
        </div>

    </div>

    <a href="{{ route('checkout.show') }}"
        class="w-full inline-block py-3 rounded-xl bg-indigo-500 text-white font-semibold">
        Return to Home
    </a>

</div>
@endsection@extends('layouts.app')

@section('title', 'Payment Successful')

@section('background')
background: linear-gradient(135deg, #022c22 0%, #065f46 50%, #022c22 100%);
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/success.css') }}">
@endpush

@section('content')
<div class="text-center max-w-sm w-full">

    <div class="pop-in flex justify-center mb-8">
        <div class="w-24 h-24 rounded-full bg-emerald-500/20 border border-emerald-400 flex items-center justify-center">
            <span class="text-3xl text-emerald-400">✓</span>
        </div>
    </div>

    <h1 class="text-3xl font-bold text-white mb-3">
        Payment Successful!
    </h1>

    <p class="text-slate-400 mb-8">
        Thank you for your purchase. A receipt has been sent to your email.
    </p>

    <div class="bg-white/5 border border-white/10 rounded-2xl p-5 mb-8 text-left space-y-3">

        <div class="flex items-center gap-3">
            <span class="text-emerald-400">✔</span>
            <div>
                <p class="text-slate-400 text-sm">Status</p>
                <p class="text-white font-semibold">Confirmed & Paid</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <span>📦</span>
            <div>
                <p class="text-slate-400 text-sm">Product</p>
                <p class="text-white font-semibold">Premium License — Lifetime Access</p>
            </div>
        </div>

    </div>

    <a href="{{ route('checkout.show') }}"
        class="w-full inline-block py-3 rounded-xl bg-indigo-500 text-white font-semibold">
        Return to Home
    </a>

</div>
@endsection
