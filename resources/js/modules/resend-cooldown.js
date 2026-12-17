// Kirim email (verifikasi / reset password) tanpa memuat ulang halaman, lalu kunci tombol selama jeda (default 60 detik).
export default function resendCooldown(form) {
    const button = form.querySelector('[data-resend-button]');
    const message = form.querySelector('[data-resend-message]');
    if (!button) return;

    const label = button.textContent.trim();
    const fallbackSeconds = Number(form.dataset.seconds) || 60;
    const waitPrefix = form.dataset.waitPrefix || 'Resend in';
    let timer = null;

    const say = (text, isError) => {
        if (!message) return;
        message.textContent = text;
        message.classList.remove('hidden', 'text-danger', 'text-buy');
        message.classList.add(isError ? 'text-danger' : 'text-buy');
    };

    const unlock = () => {
        clearInterval(timer);
        button.disabled = false;
        button.textContent = label;
    };

    const countdown = (seconds) => {
        clearInterval(timer);
        if (!(seconds > 0)) return unlock();

        const endsAt = Date.now() + seconds * 1000;
        const render = () => {
            const left = Math.ceil((endsAt - Date.now()) / 1000);
            if (left <= 0) return unlock();
            button.disabled = true;
            button.textContent = `${waitPrefix} ${left}s`;
        };
        render();
        timer = setInterval(render, 250);
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (button.disabled) return;

        button.disabled = true;
        button.textContent = 'Sending...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                },
                body: new FormData(form),
            });
            const data = await response.json().catch(() => ({}));

            if (response.ok) {
                if (data.redirect) {
                    window.location.href = data.redirect;
                    return;
                }
                say(data.message || 'Email sent.', false);
                countdown(Number(data.retry_after) || fallbackSeconds);
            } else if (response.status === 422) {
                const first = data.errors ? Object.values(data.errors)[0]?.[0] : null;
                say(first || data.message || 'Please check what you entered.', true);
                unlock();
            } else if (response.status === 429) {
                const wait = Number(data.retry_after) || Number(response.headers.get('Retry-After')) || fallbackSeconds;
                say(data.message || 'Please wait a moment before trying again.', true);
                countdown(wait);
            } else {
                console.error('Email request failed', response.status, data);
                say(`We could not send the email (error ${response.status}). Please try again in a moment.`, true);
                unlock();
            }
        } catch (error) {
            say('Connection problem. Please try again.', true);
            unlock();
        }
    });

    countdown(Number(form.dataset.cooldown) || 0);
}
