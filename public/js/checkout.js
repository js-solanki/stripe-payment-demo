(function () {
    'use strict';

    const stripe = Stripe(window.appConfig.stripeKey);

    const elements = stripe.elements({
        appearance: { theme: 'night' }
    });

    // ✅ Split Elements
    const cardNumber = elements.create('cardNumber');
    const cardExpiry = elements.create('cardExpiry');
    const cardCvc    = elements.create('cardCvc');

    cardNumber.mount('#card-number');
    cardExpiry.mount('#card-expiry');
    cardCvc.mount('#card-cvc');

    // Error handling
    [cardNumber, cardExpiry, cardCvc].forEach(el => {
        el.on('change', function (event) {
            if (event.error) {
                showError(event.error.message);
            }
        });
    });

    const form = document.getElementById('payment-form');

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const email = document.getElementById('email').value;

        if (!email) {
            showError('Email is required');
            return;
        }

        setLoading(true);

        try {
            // Step 1: Create PaymentIntent
            const res = await fetch(window.appConfig.checkoutUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ email })
            });

            const data = await res.json();

            if (!res.ok) {
                throw new Error(data.error || 'Server error');
            }

            // Step 2: Confirm Payment
            const result = await stripe.confirmCardPayment(data.client_secret, {
                payment_method: {
                    card: cardNumber, // 👈 only cardNumber needed
                    billing_details: { email }
                }
            });

            if (result.error) {
                showError(result.error.message);
                setLoading(false);
                return;
            }

            // Step 3: Success
            if (result.paymentIntent.status === 'succeeded') {
                window.location.href = window.appConfig.successUrl;
            }

        } catch (err) {
            showError(err.message || 'Something went wrong');
            setLoading(false);
        }
    });

    function showError(msg) {
        const el = document.getElementById('card-errors');
        el.textContent = msg;
        el.classList.remove('hidden');
    }

    function setLoading(state) {
        const btn = document.getElementById('submit-btn');
        btn.disabled = state;
        btn.textContent = state ? 'Processing...' : 'Pay ' + window.appConfig.amountDisplay;
    }

})();
