<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Payment Successful · Razorpay</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        * { font-family: 'DM Sans', sans-serif; }
        @keyframes popIn {
            0%   { transform: scale(0); opacity: 0; }
            70%  { transform: scale(1.1); }
            100% { transform: scale(1); opacity: 1; }
        }
        @keyframes checkDraw {
            from { stroke-dashoffset: 80; }
            to   { stroke-dashoffset: 0; }
        }
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .pop-in   { animation: popIn 0.55s cubic-bezier(.34,1.56,.64,1) 0.1s both; }
        .check    { stroke-dasharray: 80; animation: checkDraw 0.5s ease-out 0.6s both; }
        .slide-1  { animation: fadeSlideUp 0.5s ease 0.85s both; }
        .slide-2  { animation: fadeSlideUp 0.5s ease 1.0s both; }
        .slide-3  { animation: fadeSlideUp 0.5s ease 1.15s both; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4"
      style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #f0f9ff 100%);">

    <div class="text-center max-w-sm w-full">

        {{-- Animated Check --}}
        <div class="pop-in flex justify-center mb-8">
            <div class="w-28 h-28 rounded-full flex items-center justify-center shadow-2xl"
                 style="background: linear-gradient(135deg, #00804a, #00b563);">
                <svg viewBox="0 0 56 56" class="w-14 h-14" fill="none">
                    <path class="check" d="M14 28L23 37L42 18"
                          stroke="white" stroke-width="4"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>

        <h1 class="slide-1 text-4xl font-extrabold text-gray-900 mb-3">
            Payment Successful!
        </h1>

        <p class="slide-2 text-gray-500 text-base leading-relaxed mb-8 max-w-xs mx-auto">
            Your transaction has been confirmed. A receipt will be sent to your email shortly.
        </p>

        {{-- Status Card --}}
        <div class="slide-3 bg-white rounded-2xl shadow-lg border border-gray-100 p-5 mb-8 text-left space-y-3">
            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <span class="text-sm text-gray-400">Status</span>
                <span class="text-sm font-bold text-green-600 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    Confirmed & Paid
                </span>
            </div>
            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <span class="text-sm text-gray-400">Product</span>
                <span class="text-sm font-semibold text-gray-900">Premium License</span>
            </div>
            <div class="flex items-center justify-between py-2">
                <span class="text-sm text-gray-400">Gateway</span>
                <span class="text-sm font-semibold text-gray-900">Razorpay</span>
            </div>
        </div>

        {{-- CTAs --}}
        <div class="slide-3 flex flex-col gap-3">
            <a href="{{ route('razorpay.card.checkout') }}"
               class="w-full py-3 rounded-xl text-white font-semibold text-sm transition"
               style="background: linear-gradient(135deg, #072654, #1a56db);">
                Make Another Payment
            </a>
            <a href="/"
               class="w-full py-3 rounded-xl border border-gray-200 text-gray-600 font-semibold text-sm hover:bg-gray-50 transition">
                Return to Home
            </a>
        </div>
    </div>

</body>
</html>
