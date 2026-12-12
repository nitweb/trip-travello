<style>
    .tt-page { background: #f5f7fc; padding: 30px 0 70px; color: #0d233e; }
    .tt-card { background: #fff; border: 1px solid #e6eaf3; border-radius: 16px; box-shadow: 0 8px 24px rgba(13, 35, 62, .06); }
    .tt-bar { background: #0d233e; padding: 16px 0; }
    .tt-bar label { display: block; margin-bottom: 4px; color: #b8c6de; font-size: 12px; font-weight: 700; text-transform: uppercase; }
    .tt-input { width: 100%; height: 44px; padding: 0 14px; border: 1px solid #dbe2ef; border-radius: 10px; background: #fff; color: #0d233e; }
    .tt-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 10px 20px; border: 0; border-radius: 10px; background: #287dfa; color: #fff; font-weight: 700; }
    .tt-btn:hover { background: #0d233e; color: #fff; }
    .tt-btn:disabled { background: #b8c0cf; cursor: not-allowed; }
    .tt-outline { padding: 5px 12px; border: 1px solid #dbe2ef; border-radius: 8px; background: #fff; color: #0d233e; font-size: 12px; font-weight: 600; }
    .tt-outline:hover { border-color: #287dfa; color: #287dfa; }
    .tt-chip { display: inline-block; padding: 3px 11px; border: 1px solid #d6e5fe; border-radius: 20px; background: #eef5ff; font-size: 12px; font-weight: 600; }
    .tt-chips { display: flex; flex-wrap: wrap; gap: 6px; }
    .tt-stars { color: #f5a623; }
    .tt-price { color: #287dfa; font-size: 26px; font-weight: 800; }
    .tt-old { color: #8d99ae; text-decoration: line-through; }
    .tt-badge { position: absolute; z-index: 2; padding: 3px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; color: #fff; }
    .tt-off { top: 12px; left: 12px; background: #f59e0b; }
    .tt-free { bottom: 12px; left: 12px; background: #0f9d58; }
    .tt-modal { position: fixed; inset: 0; z-index: 99999; display: none; align-items: center; justify-content: center; padding: 16px; background: rgba(13, 35, 62, .65); }
    .tt-modal.open { display: flex; }
    .tt-dialog { display: flex; flex-direction: column; width: 100%; max-width: 640px; max-height: 90vh; overflow: hidden; border-radius: 18px; background: #fff; }
    .tt-head { display: flex; justify-content: space-between; align-items: center; padding: 14px 22px; background: #0d233e; color: #fff; font-weight: 700; }
    .tt-head button { width: 34px; height: 34px; border: 0; border-radius: 50%; background: rgba(255, 255, 255, .15); color: #fff; }
    .tt-body { overflow-y: auto; padding: 18px 22px; }
    .tt-tabs { display: flex; gap: 22px; margin-bottom: 18px; border-bottom: 2px solid #e6eaf3; }
    .tt-tabs button { padding: 8px 0; margin-bottom: -2px; border: 0; border-bottom: 2px solid transparent; background: none; color: #6b7a90; font-weight: 700; }
    .tt-tabs button.active { border-color: #287dfa; color: #0d233e; }
    .tt-pane { display: none; }
    .tt-pane.active { display: block; }
    .tt-rate { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 18px; border-radius: 14px; background: #0d233e; color: #fff; }
    .tt-title { margin: 18px 0 10px; color: #8d99ae; font-size: 12px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; }
    .tt-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .tt-grid div { padding: 12px 14px; border: 1px solid #e6eaf3; border-radius: 10px; background: #f8fafd; font-weight: 700; }
    .tt-grid small { display: block; color: #8d99ae; font-size: 11px; text-transform: uppercase; }
    .tt-note { padding: 14px 16px; border: 1px solid #fde3a7; border-radius: 12px; background: #fff9ec; white-space: pre-line; }
</style>

<div class="tt-modal" id="tt-modal">
    <div class="tt-dialog" role="dialog" aria-modal="true" aria-label="Details">
        <div class="tt-head">
            <span id="tt-modal-title">Details</span>
            <button type="button" data-close aria-label="Close">&times;</button>
        </div>
        <div class="tt-body" id="tt-modal-body"></div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('tt-modal');
        const body = document.getElementById('tt-modal-body');

        function tab(name) {
            body.querySelectorAll('[data-tab], [data-pane]').forEach(el => {
                el.classList.toggle('active', (el.dataset.tab || el.dataset.pane) === name);
            });
        }

        document.addEventListener('click', event => {
            const opener = event.target.closest('[data-modal]');
            const tabButton = event.target.closest('[data-tab]');

            if (opener) {
                body.innerHTML = document.getElementById(opener.dataset.modal).innerHTML;
                document.getElementById('tt-modal-title').textContent = opener.dataset.title;
                tab(opener.dataset.open);
                modal.classList.add('open');
            } else if (tabButton) {
                tab(tabButton.dataset.tab);
            } else if (event.target === modal || event.target.closest('[data-close]')) {
                modal.classList.remove('open');
            }
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') modal.classList.remove('open');
        });

        // Keep check out after check in
        const checkIn = document.querySelector('input[name="check_in"][type="date"]');
        const checkOut = document.querySelector('input[name="check_out"][type="date"]');

        if (checkIn && checkOut) {
            checkIn.addEventListener('change', () => {
                const next = new Date(checkIn.value);
                next.setDate(next.getDate() + 1);
                checkOut.min = next.toISOString().slice(0, 10);
                if (checkOut.value < checkOut.min) checkOut.value = checkOut.min;
            });
        }
    });
</script>
