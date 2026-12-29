// Le site fonctionne sans ce fichier ; il ajoute trois commodités.

// 1. Le menu mobile se referme quand le lien choisi mène à la page déjà ouverte.
const menu = document.getElementById('menu');
menu.addEventListener('click', (event) => {
    if (event.target.closest('a') && menu.matches(':popover-open')) menu.hidePopover();
});

// 2. Le billet de la devise choisie passe devant les autres.
const currency = document.getElementById('devise');
if (currency) {
    const show = () => document.querySelectorAll('.fan .note').forEach((note) => note.classList.toggle('is-chosen', note.classList.contains(`note-${currency.value}`)));
    currency.addEventListener('change', show);
    addEventListener('pageshow', show);
}

// 3. Formulaire de contact : un seul envoi, même si l'on clique deux fois.
const send = document.querySelector('[data-sending]');
if (send) {
    const label = send.textContent;
    send.form.addEventListener('submit', () => {
        send.disabled = true;
        send.textContent = send.dataset.sending;
    });
    // Retour arrière du navigateur : le bouton redevient utilisable.
    addEventListener('pageshow', () => {
        send.disabled = false;
        send.textContent = label;
    });
}
