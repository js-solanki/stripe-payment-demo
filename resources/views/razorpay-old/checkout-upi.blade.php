<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>UPI Payment · Razorpay</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        * { font-family: 'DM Sans', sans-serif; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp 0.5s ease both; }
        .fade-up-1 { animation-delay: 0.05s; }
        .fade-up-2 { animation-delay: 0.15s; }
        .fade-up-3 { animation-delay: 0.25s; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .spin { animation: spin 0.9s linear infinite; }
        .upi-btn {
            background: linear-gradient(135deg, #00804a 0%, #00b563 100%);
            transition: all 0.2s;
        }
        .upi-btn:hover { filter: brightness(1.1); transform: translateY(-1px); }
        .upi-btn:active { transform: translateY(0); }
        .upi-app-pill {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 6px 12px; border-radius: 999px;
            border: 1px solid #e5e7eb; background: #f9fafb;
            font-size: 12px; font-weight: 600; color: #374151;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4"
      style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 40%, #f0f9ff 100%);">

    <div class="w-full max-w-md">

        {{-- Header Badge --}}
        <div class="fade-up fade-up-1 flex items-center justify-center gap-2 mb-6">
            <div class="w-8 h-8 rounded-full flex items-center justify-center bg-green-600">
                <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2L3 7l9 5 9-5-9-5zM3 17l9 5 9-5M3 12l9 5 9-5"/>
                </svg>
            </div>
            <span class="text-sm font-semibold text-gray-500 tracking-wide">Secured by Razorpay</span>
        </div>

        {{-- Main Card --}}
        <div class="fade-up fade-up-2 bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">

            {{-- UPI Header --}}
            <div class="px-8 py-6 border-b border-gray-100" style="background: linear-gradient(135deg, #f0fdf4, #ffffff);">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-700 uppercase tracking-wider">UPI</span>
                            <span class="text-xs text-gray-400">Instant transfer</span>
                        </div>
                        <h1 class="text-2xl font-bold text-gray-900">Premium License</h1>
                        <p class="text-sm text-gray-400 mt-0.5">Lifetime access · All features</p>
                    </div>
                    <div class="text-right">
                        <p class="text-3xl font-bold text-gray-900">₹{{ $amountDisplay }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">INR · One-time</p>
                    </div>
                </div>

                {{-- Supported UPI Apps --}}
                <div class="flex flex-wrap gap-2 mt-4">
                    <span class="upi-app-pill">🟣 PhonePe</span>
                    <span class="upi-app-pill">🔵 Google Pay</span>
                    <span class="upi-app-pill">🟠 Paytm</span>
                    <span class="upi-app-pill">+ Any UPI</span>
                </div>
            </div>

            {{-- Form --}}
            <div class="px-8 py-6 space-y-4">

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Full Name</label>
                    <input type="text" id="name" placeholder="Rahul Sharma"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-900 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Email Address</label>
                    <input type="email" id="email" placeholder="rahul@example.com"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-900 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Phone Number</label>
                    <div class="flex gap-2">
                        <div class="flex items-center px-3 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-500 font-medium">+91</div>
                        <input type="tel" id="phone" placeholder="9876543210" maxlength="10"
                            class="flex-1 px-4 py-3 rounded-xl border border-gray-200 text-gray-900 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition" />
                    </div>
                </div>

                {{-- Info Box --}}
                <div class="p-3 rounded-xl bg-green-50 border border-green-200 flex items-start gap-2">
                    <svg class="w-4 h-4 text-green-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-xs text-green-700 leading-relaxed">
                        You will be shown a <strong>UPI QR Code</strong> or <strong>VPA input</strong> in the Razorpay window. Open any UPI app to scan or approve.
                    </p>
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
                    class="upi-btn w-full py-4 rounded-2xl text-white font-bold text-base tracking-wide mt-2 disabled:opacity-60 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 18h.01M8 21l4-4 4 4M3 9l9-8 9 8v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                    </svg>
                    <span id="btn-label">Pay ₹{{ $amountDisplay }} via UPI</span>
                </button>

                {{-- Card Alternative Link --}}
                <div class="text-center pt-2">
                    <span class="text-xs text-gray-400">Prefer credit/debit card? </span>
                    <a href="{{ route('razorpay.card.checkout') }}" class="text-xs font-semibold text-blue-600 hover:underline">Pay via Card instead →</a>
                </div>
            </div>
        </div>

        <p class="fade-up fade-up-3 text-center text-xs text-gray-400 mt-5">
            Powered by NPCI UPI · 256-bit SSL encrypted
        </p>
    </div>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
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
            btnLabel.textContent = loading ? 'Opening UPI…' : 'Pay ₹{{ $amountDisplay }} via UPI';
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
                // Step 1: Create Razorpay UPI Order server-side
                const res = await fetch('{{ route("razorpay.upi.order") }}', {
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

                // Step 2: Open Razorpay Checkout restricted to UPI only
                const options = {
                    key:        data.key_id,
                    amount:     data.amount,
                    currency:   data.currency.toUpperCase(),
                    name:       'Your Company Name',
                    description:'Premium License · Lifetime Access',
                    order_id:   data.order_id,
                    method: {
                        // Restrict to UPI only on this page
                        upi:        true,
                        card:       false,
                        netbanking: false,
                        wallet:     false,
                        emi:        false,
                    },
                    config: {
                        display: {
                            // Show UPI collect (VPA input) + UPI QR code
                            blocks: {
                                utib: {
                                    name: 'Pay via UPI',
                                    instruments: [
                                        { method: 'upi', flows: ['collect', 'intent', 'qr'] },
                                    ],
                                },
                            },
                            sequence: ['block.utib'],
                            preferences: { show_default_blocks: false },
                        },
                    },
                    prefill: {
                        name:    data.customer_name,
                        email:   data.customer_email,
                        contact: '+91' + data.customer_phone,
                        method:  'upi',
                    },
                    theme: { color: '#00804a' },

                    handler: async function (response) {
                        // Step 3: Verify signature server-side
                        try {
                            const verifyRes = await fetch('{{ route("razorpay.upi.verify") }}', {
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
                                showError(verifyData.error || 'UPI payment verification failed.');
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
                    showError('UPI payment failed: ' + (resp.error.description || 'Unknown error.'));
                });

                rzp.open();

            } catch (err) {
                showError('A network error occurred. Please try again.');
                setLoading(false);
            }
        });
    })();
    </script>
</body>
</html>
