<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>@yield('title', 'Payment')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <style>
        * { font-family: 'DM Sans', sans-serif; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        @keyframes popIn {
            0% { transform: scale(0); opacity: 0; }
            70% { transform: scale(1.1); }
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

        .fade-up { animation: fadeUp 0.5s ease both; }
        .fade-up-1 { animation-delay: 0.05s; }
        .fade-up-2 { animation-delay: 0.15s; }
        .fade-up-3 { animation-delay: 0.25s; }

        .spin { animation: spin 0.9s linear infinite; }

        .pop-in   { animation: popIn 0.55s cubic-bezier(.34,1.56,.64,1) 0.1s both; }
        .check    { stroke-dasharray: 80; animation: checkDraw 0.5s ease-out 0.6s both; }
        .slide-1  { animation: fadeSlideUp 0.5s ease 0.85s both; }
        .slide-2  { animation: fadeSlideUp 0.5s ease 1.0s both; }
        .slide-3  { animation: fadeSlideUp 0.5s ease 1.15s both; }
    </style>

    @stack('styles')
</head>

<body class="min-h-screen flex items-center justify-center p-4"
      style="@yield('background')">

    @yield('content')

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    @stack('scripts')

</body>
</html>
