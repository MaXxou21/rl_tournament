// Script pour sélectionner la balise où l'on écrira le résultat
const teamContainer = document.querySelector('#team-container');
const insertTeam = document.querySelector('#insert-team');
// Bouton qui déclenchera la recherche d'une équipe aléatoire
const randomTeamButton = document.querySelector('#random-team-button');

// On récupère la valeur sélectionnée dans le select
const selectTeam = document.querySelector('#team-selected');

// Fonction pour sélectionner aléatoirement une équipe
const teamFinder = function() {
    // On récupère la valeur sélectionnée dans le select
    const teamSelected = selectTeam.value;
    // On récupère les équipes dans les options du select
    const teams = selectTeam.options;
    // On stocke les équipes dans un tableau
    const teamsArray = [];
    // On parcourt les équipes
    for (let i = 0; i < teams.length; i++) {
        // On ajoute les équipes dans le tableau
        teamsArray.push(teams[i].value);
    }

    // On stocke la valeur sélectionnée dans une variable
    const team = teamSelected;
    // On exclut la valeur sélectionnée du tableau
    const teamsArrayWithoutSelected = teamsArray.filter(function(element) {
        return element !== team;
    });

    // On donne aléatoirement une équipe dans le tableau sans la valeur sélectionnée
    const randomTeam = teamsArrayWithoutSelected[Math.floor(Math.random() * teamsArrayWithoutSelected.length)];

    // On affiche le résultat dans le HTML
    insertTeam.textContent = randomTeam;
    // On supprime la classe hidden
    teamContainer.classList.remove('hidden');    
    
};

// On écoute le clic sur le bouton pour lancer la fonction teamFinder
randomTeamButton.addEventListener('click', teamFinder);