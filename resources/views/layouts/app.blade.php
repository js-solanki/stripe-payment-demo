<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>@yield('title', 'Checkout')</title>

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Stripe --}}
    <script src="https://js.stripe.com/v3/"></script>

    {{-- Fonts (same pattern as Razorpay) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    {{-- Common Styles (Razorpay-like reusable base) --}}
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

        @keyframes popIn {
            0% { transform: scale(0); opacity: 0; }
            70% { transform: scale(1.1); }
            100% { transform: scale(1); opacity: 1; }
        }

        .pop-in { animation: popIn 0.55s cubic-bezier(.34,1.56,.64,1) both; }
    </style>

    {{-- Page-specific styles --}}
    @stack('styles')
</head>

<body class="min-h-screen flex items-center justify-center p-4"
      style="@yield('background', 'background: linear-gradient(135deg, #020617 0%, #1e1b4b 50%, #020617 100%);')">

    @yield('content')

    {{-- Pass PHP data to JS --}}
    <script>
        window.appConfig = {
            stripeKey: "{{ $stripeKey ?? '' }}",
            checkoutUrl: "{{ route('checkout.process') }}",
            successUrl: "{{ route('payment.success') }}",
            amountDisplay: "{{ $amountDisplay ?? '' }}"
        };
    </script>

    {{-- Custom JS --}}
    <script src="{{ asset('js/checkout.js') }}"></script>

    {{-- Page scripts --}}
    @stack('scripts')

</body>
</html>
