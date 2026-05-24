@extends('layouts.payment')

@section('title', 'Card Payment · Razorpay')

@section('background')
background: linear-gradient(135deg, #f0f4ff 0%, #e8f0fe 50%, #f5f3ff 100%);
@endsection

@push('styles')
<style>
    .rzp-btn {
        background: linear-gradient(135deg, #072654 0%, #1a56db 100%);
        transition: all 0.2s;
    }
    .rzp-btn:hover { filter: brightness(1.12); transform: translateY(-1px); }
    .rzp-btn:active { transform: translateY(0); }
</style>
@endpush

@section('content')
<div class="w-full max-w-md">

        {{-- Razorpay Branding Strip --}}
        <div class="fade-up fade-up-1 flex items-center justify-center gap-2 mb-6">
            <div class="w-8 h-8 rounded-full flex items-center justify-center" style="background:#072654;">
                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M3 5h18v14H3V5zm2 2v10h14V7H5zm2 2h10v2H7V9zm0 4h6v2H7v-2z"/>
                </svg>
            </div>
            <span class="text-sm font-semibold text-gray-500 tracking-wide">Secured by Razorpay</span>
        </div>

        {{-- Main Card --}}
        <div class="fade-up fade-up-2 bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">

            {{-- Header --}}
            <div class="px-8 py-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-blue-600 uppercase tracking-widest mb-1">Card Payment</p>
                        <h1 class="text-2xl font-bold text-gray-900">Premium License</h1>
                        <p class="text-sm text-gray-400 mt-0.5">Lifetime access · All features</p>
                    </div>
                    <div class="text-right">
                        <p class="text-3xl font-bold text-gray-900">₹{{ $amountDisplay }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">INR · One-time</p>
                    </div>
                </div>
            </div>

            {{-- Form --}}
            <div class="px-8 py-6 space-y-4">

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Full Name</label>
                    <input type="text" id="name" placeholder="Rahul Sharma"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Email Address</label>
                    <input type="email" id="email" placeholder="rahul@example.com"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Phone Number</label>
                    <div class="flex gap-2">
                        <div class="flex items-center px-3 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-500 font-medium">+91</div>
                        <input type="tel" id="phone" placeholder="9876543210" maxlength="10"
                            class="flex-1 px-4 py-3 rounded-xl border border-gray-200 text-gray-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" />
                    </div>
                </div>

                {{-- Error Message --}}
                <div id="error-box" class="hidden p-3 rounded-xl bg-red-50 border border-red-200 text-red-600 text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span id="error-message"></span>
                </div>

                {{-- Pay Button --}}
                <button id="pay-btn" type="button"
                    class="rzp-btn w-full py-4 rounded-2xl text-white font-bold text-base tracking-wide mt-2 disabled:opacity-60 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    <span id="btn-label">Pay ₹{{ $amountDisplay }} with Card</span>
                </button>

                {{-- UPI Alternative Link --}}
                <div class="text-center pt-2">
                    <span class="text-xs text-gray-400">Prefer UPI? </span>
                    <a href="{{ route('razorpay.upi.checkout') }}" class="text-xs font-semibold text-blue-600 hover:underline">Pay via UPI instead →</a>
                </div>
            </div>
        </div>

        <p class="fade-up fade-up-3 text-center text-xs text-gray-400 mt-5">
            256-bit SSL encrypted · PCI DSS compliant
        </p>
    </div>
@endsection

@push('scripts')
 <script>
    (function () {
        'use strict';

        const payBtn    = document.getElementById('pay-btn');
        const btnLabel  = document.getElementById('btn-label');
        const errorBox  = document.getElementById('error-box');
        const errorMsg  = document.getElementById('error-message');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        function showError(msg) {
            errorMsg.textContent = msg;
            errorBox.classList.remove('hidden');
            errorBox.classList.add('flex');
        }

        function hideError() {
            errorBox.classList.add('hidden');
            errorBox.classList.remove('flex');
        }

        function setLoading(loading) {
            payBtn.disabled = loading;
            btnLabel.textContent = loading ? 'Opening Razorpay…' : 'Pay ₹{{ $amountDisplay }} with Card';
        }

        payBtn.addEventListener('click', async function () {
            hideError();

            const name  = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();

            if (!name || !email || !phone) {
                showError('Please fill in all fields before proceeding.');
                return;
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showError('Please enter a valid email address.');
                return;
            }
            if (!/^[6-9]\d{9}$/.test(phone)) {
                showError('Please enter a valid 10-digit Indian mobile number.');
                return;
            }

            setLoading(true);

            try {
                // Step 1: Create a Razorpay Order server-side
                const res = await fetch('{{ route("razorpay.card.order") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ name, email, phone }),
                });

                const data = await res.json();

                if (!res.ok || data.error) {
                    showError(data.error || 'Server error. Please try again.');
                    setLoading(false);
                    return;
                }

                setLoading(false);

                // Step 2: Open Razorpay Checkout modal restricted to Card only
                const options = {
                    key:        data.key_id,
                    amount:     data.amount,
                    currency:   data.currency.toUpperCase(),
                    name:       'Your Company Name',
                    description:'Premium License · Lifetime Access',
                    order_id:   data.order_id,
                    method: {
                        // Restrict to card only on this page
                        card: true,
                        upi:  false,
                        netbanking: false,
                        wallet: false,
                        emi: false,
                    },
                    prefill: {
                        name:    data.customer_name,
                        email:   data.customer_email,
                        contact: '+91' + data.customer_phone,
                    },
                    theme: { color: '#1a56db' },

                    handler: async function (response) {
                        // Step 3: Verify signature server-side after payment
                        try {
                            const verifyRes = await fetch('{{ route("razorpay.card.verify") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                },
                                body: JSON.stringify({
                                    razorpay_order_id:   response.razorpay_order_id,
                                    razorpay_payment_id: response.razorpay_payment_id,
                                    razorpay_signature:  response.razorpay_signature,
                                }),
                            });

                            const verifyData = await verifyRes.json();

                            if (verifyData.success) {
                                window.location.href = verifyData.redirect_url;
                            } else {
                                showError(verifyData.error || 'Payment verification failed.');
                            }
                        } catch (err) {
                            showError('Network error during verification. Contact support.');
                        }
                    },

                    modal: {
                        ondismiss: function () {
                            setLoading(false);
                        },
                    },
                };

                const rzp = new Razorpay(options);

                rzp.on('payment.failed', function (resp) {
                    showError('Payment failed: ' + (resp.error.description || 'Unknown error.'));
                });

                rzp.open();

            } catch (err) {
                showError('A network error occurred. Please try again.');
                setLoading(false);
            }
        });
    })();
    </script>
@endpush
