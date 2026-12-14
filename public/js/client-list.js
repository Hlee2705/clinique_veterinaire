document.addEventListener('DOMContentLoaded', function () {

    const formulaire = document.getElementById('clientsSearchForm');
    const rechercheInput = document.getElementById('recherche');

    if (!formulaire || !rechercheInput) {
        return;
    }

    let delaiRecherche = null;

    rechercheInput.addEventListener('input', function () {

        // Annuler le délai précédent.
        clearTimeout(delaiRecherche);

        // Attendre 500 ms après la dernière frappe.
        delaiRecherche = setTimeout(function () {

            formulaire.submit();

        }, 500);

    });

});