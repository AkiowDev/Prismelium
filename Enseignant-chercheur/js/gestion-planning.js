(() => {
    const form = document.querySelector('[data-planning-form]');
    if (!form) {
        return;
    }

    const sessionIdInput = form.querySelector('[data-session-id]');
    const updateButton = form.querySelector('[data-action-update]');
    const deleteButton = form.querySelector('[data-action-delete]');
    const addButton = form.querySelector('[name="action"][value="add"]');
    const fields = {
        date: form.elements.namedItem('date'),
        startTime: form.elements.namedItem('start_time'),
        endTime: form.elements.namedItem('end_time'),
        maxPlaces: form.elements.namedItem('max_places'),
    };
    const events = Array.from(document.querySelectorAll('.planning-evenement'));
    const deleteConfirmation = document.documentElement.lang === 'en'
        ? 'Delete this session from the schedule?'
        : 'Supprimer cette séance du planning ?';

    const clearSelection = () => {
        sessionIdInput.value = '';
        updateButton.disabled = true;
        deleteButton.disabled = true;
        events.forEach((event) => event.setAttribute('aria-pressed', 'false'));
    };

    events.forEach((event) => {
        event.addEventListener('click', () => {
            sessionIdInput.value = event.dataset.sessionId;
            fields.date.value = event.dataset.date;
            fields.startTime.value = event.dataset.startTime;
            fields.endTime.value = event.dataset.endTime;
            fields.maxPlaces.value = event.dataset.maxPlaces;
            updateButton.disabled = false;
            deleteButton.disabled = false;
            events.forEach((candidate) => {
                candidate.setAttribute('aria-pressed', candidate === event ? 'true' : 'false');
            });
        });
    });

    addButton.addEventListener('click', clearSelection);

    form.addEventListener('submit', (event) => {
        if (event.submitter === deleteButton && !window.confirm(deleteConfirmation)) {
            event.preventDefault();
        }
    });

    const experimentSelect = document.querySelector('#planning-experimentation');
    experimentSelect.addEventListener('change', () => experimentSelect.form.submit());
})();
