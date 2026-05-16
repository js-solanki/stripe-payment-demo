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

    {{-- Custom CSS --}}
    @stack('styles')
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 flex items-center justify-center p-4">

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
</body>
</html>
