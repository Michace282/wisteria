(function () {
    const form = document.querySelector('[data-newsletter-form]');
    if (!form || typeof wisteriaNewsletter === 'undefined') {
        return;
    }

    const messageEl = form.querySelector('[data-newsletter-message]');

    const setMessage = (text, type) => {
        if (!messageEl) return;
        messageEl.textContent = text || '';
        messageEl.className = 'newsletter__message ' + (type ? 'newsletter__message--' + type : '');
    };

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        const email = (form.querySelector('input[name="email"]') || {}).value || '';

        if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            setMessage(wisteriaNewsletter.invalid, 'error');
            return;
        }

        setMessage('', '');
        const submitButton = form.querySelector('button[type="submit"]');
        if (submitButton) {
            submitButton.disabled = true;
        }

        const formData = new FormData();
        formData.append('action', 'wisteria_subscribe');
        formData.append('nonce', wisteriaNewsletter.nonce);
        formData.append('email', email);

        fetch(wisteriaNewsletter.ajaxUrl, {
            method: 'POST',
            credentials: 'same-origin',
            body: formData,
        })
            .then((response) => response.json())
            .then((payload) => {
                if (payload.success) {
                    setMessage(payload.data && payload.data.message ? payload.data.message : wisteriaNewsletter.success, 'success');
                    form.reset();
                } else {
                    const message = payload.data && payload.data.message ? payload.data.message : wisteriaNewsletter.error;
                    if (message && message.toLowerCase().includes('already')) {
                        setMessage(wisteriaNewsletter.duplicate, 'info');
                    } else {
                        setMessage(message, 'error');
                    }
                }
            })
            .catch(() => setMessage(wisteriaNewsletter.error, 'error'))
            .finally(() => {
                if (submitButton) {
                    submitButton.disabled = false;
                }
            });
    });
})();
