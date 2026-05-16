@push('styles')
<link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
@endpush

@extends('layouts.app')

@section('title', 'Secure Checkout')

@section('content')
<div class="w-full max-w-md">

    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold text-white">Secure Checkout</h1>
    </div>

    <div class="bg-white/5 border border-white/10 rounded-2xl p-6">

        {{-- Order Summary --}}
        <div class="flex justify-between mb-6">
            <span class="text-white">Premium License</span>
            <span class="text-white font-bold">${{ $amountDisplay }}</span>
        </div>

        <form id="payment-form">
            @csrf

            {{-- Email --}}
            <input id="email" type="email" placeholder="you@example.com"
                class="w-full mb-4 px-4 py-3 rounded-lg bg-white/10 text-white" />

            {{-- Card Number --}}
            <div class="mb-4">
                <label class="text-slate-300 text-xs mb-1 block">Card Number</label>
                <div id="card-number" class="stripe-input"></div>
            </div>

            {{-- Expiry + CVV --}}
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="text-slate-300 text-xs mb-1 block">Expiry</label>
                    <div id="card-expiry" class="stripe-input"></div>
                </div>
                <div>
                    <label class="text-slate-300 text-xs mb-1 block">CVV</label>
                    <div id="card-cvc" class="stripe-input"></div>
                </div>
            </div>

            {{-- Errors --}}
            <div id="card-errors" class="hidden text-red-400 mb-4"></div>

            {{-- Button --}}
            <button id="submit-btn"
                class="w-full py-3 bg-indigo-500 text-white rounded-lg">
                Pay ${{ $amountDisplay }}
            </button>
        </form>
    </div>
</div>
@endsection
