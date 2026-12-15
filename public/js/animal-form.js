document.addEventListener('DOMContentLoaded', function () {


    // ==========================================
    // PROTECTION CONTRE LE DOUBLE ENVOI
    // ==========================================

    const formulaires = document.querySelectorAll('form');

    formulaires.forEach(function (formulaire) {

        formulaire.addEventListener('submit', function () {

            // Vérifier si le formulaire a déjà été envoyé.
            if (formulaire.dataset.envoiEnCours === 'true') {
                return;
            }

            // Marquer le formulaire comme étant en cours d'envoi.
            formulaire.dataset.envoiEnCours = 'true';

            // Désactiver les boutons de soumission.
            const boutons = formulaire.querySelectorAll(
                'button[type="submit"], input[type="submit"]'
            );

            boutons.forEach(function (bouton) {
                bouton.disabled = true;
            });

        });

    });
    // ==========================================
    // RECHERCHE TEXTUELLE AVEC DÉLAI
    // ==========================================

    const formulaire = document.querySelector('form[action="/animals"]');
    const rechercheInput = document.getElementById('recherche');

    if (formulaire && rechercheInput) {

        let delaiRecherche = null;

        rechercheInput.addEventListener('input', function () {

            // Annuler le délai précédent.
            clearTimeout(delaiRecherche);

            // Attendre 500 ms après la dernière frappe.
            delaiRecherche = setTimeout(function () {

                formulaire.submit();

            }, 500);

        });

    }


    // ==========================================
    // CHARGEMENT DES RACES SELON L'ESPÈCE
    // ==========================================

    const especeSelect = document.getElementById('id_espece');
    const raceSelect = document.getElementById('id_race');

    // Vérifier que les deux listes existent.
    if (!especeSelect || !raceSelect) {
        return;
    }

    /**
     * Charger les races correspondant à une espèce.
     */
    function chargerRaces(idEspece) {

        // Réinitialiser la liste des races.
        raceSelect.innerHTML = '<option value="">-- Choisir une race --</option>';

        // Ne rien charger si aucune espèce n'est sélectionnée.
        if (!idEspece) {
            return;
        }

        // Appeler la route AJAX.
        fetch('/api/especes/' + idEspece + '/races')
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Erreur lors du chargement des races.');
                }

                return response.json();
            })
            .then(function (data) {

                if (!data.ok) {
                    throw new Error(data.message || 'Impossible de récupérer les races.');
                }

                // Ajouter les races récupérées.
                data.races.forEach(function (race) {

                    const option = document.createElement('option');

                    option.value = race.id;
                    option.textContent = race.libelle;

                    raceSelect.appendChild(option);
                });

            })
            .catch(function (error) {
                console.error(error);
            });
    }

    // Détecter le changement d'espèce.
    especeSelect.addEventListener('change', function () {
        chargerRaces(this.value);
    });

});
