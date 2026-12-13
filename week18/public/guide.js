// Allow a keyboard user to close the getting-started guide and return to its control.
document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    const guide = document.querySelector('details[open]');
    if (guide) {
        guide.open = false;
        guide.querySelector('summary').focus();
    }
});
