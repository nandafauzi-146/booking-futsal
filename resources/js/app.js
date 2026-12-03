const root = document.documentElement;
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-toggle-password]');
    if (!(button instanceof HTMLButtonElement)) return;

    const input = document.getElementById(button.getAttribute('aria-controls'));
    if (!(input instanceof HTMLInputElement)) return;

    const isVisible = input.type === 'text';
    input.type = isVisible ? 'password' : 'text';
    button.setAttribute('aria-pressed', String(!isVisible));
    button.setAttribute('aria-label', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
});

document.getElementById('themeBtn')?.addEventListener('click', () => {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const isDark = root.dataset.theme === 'dark' || (!root.dataset.theme && prefersDark);
    root.dataset.theme = isDark ? 'light' : 'dark';

    try {
        window.localStorage.setItem('theme', root.dataset.theme);
    } catch {
        // The selected theme remains applied for this page view.
    }
});

function dismissToast(toast) {
    if (!toast.isConnected || toast.classList.contains('is-leaving')) return;

    toast.classList.add('is-leaving');
    window.setTimeout(() => toast.remove(), reduceMotion ? 0 : 180);
}

document.querySelectorAll('[data-toast][data-auto-dismiss]').forEach((toast) => {
    window.setTimeout(() => dismissToast(toast), 5500);
});

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-dismiss-toast]');
    if (!(button instanceof HTMLButtonElement)) return;

    const toast = button.closest('[data-toast]');
    if (toast) dismissToast(toast);
});

function confirmAction(message, onConfirm, label) {
    const modal = document.createElement('div');
    modal.className = 'mod';
    modal.innerHTML = `
        <div class="card" role="dialog" aria-modal="true" aria-labelledby="confirm-title">
            <h2 id="confirm-title"></h2>
            <p>Tindakan ini tidak bisa dibatalkan.</p>
            <div class="acts">
                <button class="btn o s" type="button">Kembali</button>
                <button class="btn d s" type="button"></button>
            </div>
        </div>`;
    modal.querySelector('h2').textContent = message;
    const [cancelButton, confirmButton] = modal.querySelectorAll('button');
    confirmButton.textContent = label;
    function closeModal() {
        modal.remove();
        document.removeEventListener('keydown', handleEscape);
    }

    function handleEscape(event) {
        if (event.key === 'Escape' && modal.isConnected) closeModal();
    }

    cancelButton.addEventListener('click', closeModal);
    confirmButton.addEventListener('click', () => {
        closeModal();
        onConfirm();
    });
    modal.addEventListener('click', (event) => {
        if (event.target === modal) closeModal();
    });
    document.addEventListener('keydown', handleEscape);
    document.body.append(modal);
    cancelButton.focus();
}

document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || !form.dataset.confirm) return;

    event.preventDefault();
    confirmAction(form.dataset.confirm, () => form.submit(), form.dataset.label || 'Hapus');
});

document.querySelectorAll('[data-count]').forEach((element) => {
    const count = Number(element.dataset.count);
    const isCurrency = element.hasAttribute('data-rp');
    const format = (value) => `${isCurrency ? 'Rp ' : ''}${value.toLocaleString('id-ID')}`;

    if (reduceMotion) {
        element.textContent = format(count);
        return;
    }

    const startedAt = performance.now();
    const animateCount = (now) => {
        const progress = Math.min((now - startedAt) / 900, 1);
        element.textContent = format(Math.round(count * (1 - (1 - progress) ** 3)));
        if (progress < 1) window.requestAnimationFrame(animateCount);
    };

    window.requestAnimationFrame(animateCount);
});

const slotForm = document.querySelector('[data-slots]');

if (slotForm instanceof HTMLFormElement) {
    const buttons = [...slotForm.querySelectorAll('.sl')];
    const startInput = document.getElementById('start_time');
    const endInput = document.getElementById('end_time');
    const message = document.getElementById('slotMsg');
    const hint = document.getElementById('slotHint');
    const clearButton = slotForm.querySelector('[data-clear-slots]');
    const submitButton = slotForm.querySelector('[data-submit-booking]');
    const price = Number(slotForm.dataset.price);
    const formatHour = (hour) => `${String(hour).padStart(2, '0')}:00`;
    const isTaken = (hour) => buttons.find((button) => Number(button.dataset.h) === hour)?.disabled ?? false;
    let selectedHours = [];

    if (startInput?.value && endInput?.value) {
        const start = Number.parseInt(startInput.value, 10);
        const end = Number.parseInt(endInput.value, 10);
        const range = Array.from({ length: end - start }, (_, index) => start + index);
        if (range.length && !range.some(isTaken)) selectedHours = range;
    }

    function paintSelection() {
        buttons.forEach((button) => {
            const selected = selectedHours.includes(Number(button.dataset.h));
            button.classList.toggle('sel', selected);
            button.setAttribute('aria-pressed', String(selected));
        });

        if (clearButton instanceof HTMLButtonElement) clearButton.disabled = selectedHours.length === 0;
        if (submitButton instanceof HTMLButtonElement) submitButton.disabled = selectedHours.length === 0;

        const first = selectedHours[0];
        const last = selectedHours[selectedHours.length - 1];
        if (startInput) startInput.value = selectedHours.length ? formatHour(first) : '';
        if (endInput) endInput.value = selectedHours.length ? formatHour(last + 1) : '';

        const startLabel = document.getElementById('sumJam');
        const durationLabel = document.getElementById('sumDur');
        const totalLabel = document.getElementById('sumTotal');
        if (startLabel) startLabel.textContent = selectedHours.length ? `${formatHour(first)} - ${formatHour(last + 1)}` : '-';
        if (durationLabel) durationLabel.textContent = selectedHours.length ? `${selectedHours.length} jam` : '-';
        if (totalLabel) totalLabel.textContent = selectedHours.length ? `Rp ${(selectedHours.length * price).toLocaleString('id-ID')}` : '-';
        if (hint) {
            hint.textContent = selectedHours.length === 0
                ? 'Pilih jam mulai, lalu slot jam terakhir. Untuk booking satu jam, pilih satu slot.'
                : selectedHours.length === 1
                    ? `${formatHour(first)} dipilih sebagai jam mulai. Pilih slot jam terakhir untuk menambah durasi.`
                    : `Rentang ${formatHour(first)}–${formatHour(last + 1)} dipilih. Pilih slot lain untuk mengubah rentang.`;
        }
    }

    clearButton?.addEventListener('click', () => {
        selectedHours = [];
        if (message) message.textContent = '';
        paintSelection();
    });

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const hour = Number(button.dataset.h);
            if (message) message.textContent = '';

            if (selectedHours.length === 1 && selectedHours[0] !== hour) {
                const first = Math.min(selectedHours[0], hour);
                const last = Math.max(selectedHours[0], hour);
                const range = Array.from({ length: last - first + 1 }, (_, index) => first + index);

                if (range.some(isTaken)) {
                    if (message) message.textContent = 'Rentang jam melewati jadwal yang sudah terisi.';
                } else {
                    selectedHours = range;
                }
            } else if (selectedHours.length === 1 && selectedHours[0] === hour) {
                selectedHours = [];
            } else {
                selectedHours = [hour];
            }

            paintSelection();
        });
    });

    paintSelection();
}
