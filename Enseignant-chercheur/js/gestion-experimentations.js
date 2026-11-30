const selectionForm = document.querySelector('#selection-actions');
const selectedExperiments = document.querySelectorAll('input[name="selected_experiments[]"]');
const selectionCount = document.querySelector('#compteur-selection');
const actionButtons = selectionForm.querySelectorAll('button[name="action"]');
const english = document.documentElement.lang === 'en';

const updateSelection = () => {
    const selectedCount = Array.from(selectedExperiments)
        .filter(checkbox => checkbox.checked)
        .length;

    actionButtons.forEach(button => {
        button.disabled = selectedCount === 0;
    });

    selectionCount.textContent = selectedCount === 0
        ? english ? 'No experiment selected.' : 'Aucune expérimentation sélectionnée.'
        : english
            ? `${selectedCount} experiment${selectedCount > 1 ? 's' : ''} selected.`
            : `${selectedCount} expérimentation${selectedCount > 1 ? 's' : ''} sélectionnée${selectedCount > 1 ? 's' : ''}.`;
};

selectedExperiments.forEach(checkbox => {
    checkbox.addEventListener('change', updateSelection);
});

selectionForm.addEventListener('submit', event => {
    if (!event.submitter) {
        return;
    }

    const selectedCount = Array.from(selectedExperiments)
        .filter(checkbox => checkbox.checked)
        .length;
    const confirmation = event.submitter.value === 'delete'
        ? english
            ? `Permanently delete these ${selectedCount} experiment${selectedCount > 1 ? 's' : ''} and their related data? This action cannot be undone.`
            : `Supprimer définitivement ces ${selectedCount} expérimentation${selectedCount > 1 ? 's' : ''} et leurs données liées ? Cette action est irréversible.`
        : english
            ? `Archive ${selectedCount} selected experiment${selectedCount > 1 ? 's' : ''}? You can still find them using the archived experiments filter.`
            : `Archiver ${selectedCount} expérimentation${selectedCount > 1 ? 's' : ''} sélectionnée${selectedCount > 1 ? 's' : ''} ? Vous pourrez toujours les retrouver avec le filtre des expérimentations archivées.`;

    if (!window.confirm(confirmation)) {
        event.preventDefault();
    }
});

updateSelection();
