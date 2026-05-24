<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Card Payment · Razorpay</title>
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
        .rzp-btn {
            background: linear-gradient(135deg, #072654 0%, #1a56db 100%);
            transition: all 0.2s;
        }
        .rzp-btn:hover { filter: brightness(1.12); transform: translateY(-1px); }
        .rzp-btn:active { transform: translateY(0); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4"
      style="background: linear-gradient(135deg, #f0f4ff 0%, #e8f0fe 50%, #f5f3ff 100%);">



    {{-- Razorpay Checkout.js --}}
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
</body>
</html>
