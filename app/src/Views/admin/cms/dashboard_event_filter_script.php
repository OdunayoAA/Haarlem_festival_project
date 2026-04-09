<script>
    (() => {
        const filter = document.getElementById('dashboard-event-filter');
        const cards = Array.from(document.querySelectorAll('#dashboard-event-grid [data-event-type], #dashboard-landing-grid [data-event-type]'));
        if (!filter || cards.length === 0) {
            return;
        }

        const applyFilter = () => {
            const selected = filter.value;
            cards.forEach((card) => {
                const type = card.dataset.eventType || '';
                const visible = selected === 'all' ?
                    true :
                    (type !== 'all' && type === selected);
                card.hidden = !visible;
            });
        };

        filter.addEventListener('change', applyFilter);
        applyFilter();
    })();
</script>