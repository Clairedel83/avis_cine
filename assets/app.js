import './stimulus_bootstrap.js';
import './styles/app.css';

// ---------------------- BARRE DE RECHERCHE -----------------------
const overlayRecherche = document.querySelector('.overlay_recherche');
const btnsRecherche = document.querySelectorAll('#btn-recherche, #btn-recherche-tel');
const inputRecherche = document.querySelector('#inputRecherche');
const resultats = document.querySelector('.resultats');
let derniereRecherche = 0;

// Ouvrir/fermer la recherche
btnsRecherche.forEach((bouton) => {
    bouton.addEventListener('click', () => {
        if (overlayRecherche.style.display === 'flex') {
            overlayRecherche.style.display = 'none';
            bouton.focus();
        } else {
            overlayRecherche.style.display = 'flex';
            inputRecherche.focus();
        }
    });
});


inputRecherche.addEventListener('input', async () =>{
    const filmSaisi = inputRecherche.value.trim();
    const numeroRecherche = ++derniereRecherche;

    // Si l'input reste vide, ne rien envoyer
    if(filmSaisi === ''){
        // vide la div
        resultats.textContent = '';
        return;
    }
        

    // défini le paramètre qui sera envoyé à Symfony pour la recherche
    const parametres = new URLSearchParams( { inputRecherche : filmSaisi});

    try{
        // fetch récupère les données envoyées par Symfony en fonction du paramètre envoyé : les films en fonction du film saisi
        const reponse = await fetch(`/recherche?${parametres}`);

        // fetch peut recevoir une réponse HTTP 400 ou 500.
        // On transforme ces réponses en erreurs pour les traiter dans catch.
        if (!reponse.ok) {
            throw new Error(`Impossible de charger les films (HTTP ${reponse.status})`);
        }

        // récupère la réponse texte générée par twig
        const filmsTrouves = await reponse.text();

        if (numeroRecherche !== derniereRecherche) {
            return;
        }

        // intègre le résultat dans la div resultats
        resultats.innerHTML = filmsTrouves;
        
    } catch(erreur){
        console.error(erreur);
    }
})




// ----------------------- CARROUSSEL ----------------------------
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


