<script>
    (function () {
        const dayUnitLabel = @json(__('store.countdown_days'));

        function pad2(val) {
            return String(val).padStart(2, '0');
        }

        function initDiscountCountdowns() {
            const containers = document.querySelectorAll('[data-discount-countdown]');
            if (!containers.length) {
                return;
            }

            containers.forEach(function (container) {
                const targetMs = Number(container.getAttribute('data-discount-countdown'));
                if (!Number.isFinite(targetMs) || targetMs <= 0) {
                    container.style.display = 'none';
                    return;
                }

                const daysEl = container.querySelector('.cd-days');
                const hoursEl = container.querySelector('.cd-hours');
                const minutesEl = container.querySelector('.cd-minutes');
                const secondsEl = container.querySelector('.cd-seconds');
                const compactEl = container.querySelector('.cd-compact');

                let timerId = null;

                function tick() {
                    const diffMs = targetMs - Date.now();
                    if (diffMs <= 0) {
                        container.style.display = 'none';
                        if (timerId !== null) {
                            clearInterval(timerId);
                        }
                        return;
                    }

                    const totalSeconds = Math.floor(diffMs / 1000);
                    const days = Math.floor(totalSeconds / 86400);
                    const hours = Math.floor((totalSeconds % 86400) / 3600);
                    const minutes = Math.floor((totalSeconds % 3600) / 60);
                    const seconds = totalSeconds % 60;

                    if (daysEl) daysEl.textContent = pad2(days);
                    if (hoursEl) hoursEl.textContent = pad2(hours);
                    if (minutesEl) minutesEl.textContent = pad2(minutes);
                    if (secondsEl) secondsEl.textContent = pad2(seconds);

                    if (compactEl) {
                        const hms = `${pad2(hours)}:${pad2(minutes)}:${pad2(seconds)}`;
                        compactEl.textContent = days > 0 ? `${days} ${dayUnitLabel} | ${hms}` : hms;
                    }
                }

                tick();
                timerId = setInterval(tick, 1000);
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initDiscountCountdowns);
        } else {
            initDiscountCountdowns();
        }
    })();
</script>
