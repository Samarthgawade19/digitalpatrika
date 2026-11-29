/**
 * Razorpay Checkout launcher (kept out of inline <script> so the CSP can forbid inline JS).
 * Options are read from data attributes rendered by the server; the browser only relays
 * Razorpay's ids + signature to /orders/{order}/verify, where the server verifies them.
 */
const button = document.getElementById('pay-button');

if (button) {
    const options = JSON.parse(button.dataset.options || '{}');
    const messages = JSON.parse(button.dataset.messages || '{}');
    const form = document.getElementById('verify-form');
    const message = document.getElementById('pay-message');
    const show = (text) => { message.hidden = false; message.textContent = text; };

    button.addEventListener('click', () => {
        if (typeof window.Razorpay === 'undefined') { show(messages.network); return; }

        const rzp = new window.Razorpay({
            ...options,
            handler(response) {
                form.razorpay_order_id.value = response.razorpay_order_id;
                form.razorpay_payment_id.value = response.razorpay_payment_id;
                form.razorpay_signature.value = response.razorpay_signature;
                form.submit();
            },
            modal: { ondismiss: () => show(messages.cancelled) },
        });
        rzp.on('payment.failed', (r) => show(r?.error?.description || messages.retry));
        rzp.open();
    });
}
