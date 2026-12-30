/* Confirmation avant refus, suppression ou planification globale */
document.querySelectorAll('.module-regroupement form[data-confirmer]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirmer)) event.preventDefault();
    });
});
