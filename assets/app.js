import './stimulus_bootstrap.js';
import './styles/app.css';

document.addEventListener('click', (event) => {
    const bouton = event.target.closest('#affiche_precedent, #affiche_suivant');
    if (!bouton) return;

    const carroussel = document.getElementById(bouton.getAttribute('aria-controls'));
    const affiche = carroussel?.querySelector('img');
    if (!affiche) return;

    const largeurAffiche = affiche.getBoundingClientRect().width;
    const ecart = parseFloat(getComputedStyle(carroussel).columnGap);
    const sens = bouton.id === 'affiche_suivant' ? 1 : -1;

    carroussel.scrollBy({
        left: sens * (largeurAffiche + ecart),
        behavior: 'smooth',
    });
});
