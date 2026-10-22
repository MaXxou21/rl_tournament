const notifsButton = document.getElementById('notifications-button');
const notifs = document.getElementById('notifications-container');

function toggleNotifs() {
    // Toggle the 'hidden' class to show/hide the dropdown menu

    // Add transition classes for animation
    notifs.classList.toggle('transform');
    notifs.classList.toggle('opacity-0');
    notifs.classList.toggle('scale-95');
    notifs.classList.toggle('pointer-events-none');

    // Use setTimeout to delay the transition classes
    setTimeout(function () {
    notifs.classList.toggle('opacity-100');
    notifs.classList.toggle('scale-100');
    }, 50); // Adjust the delay time as needed
}

// Mobile menu open animation
const mobileMenuButton = document.getElementById('mobile-menu-button');
const mobileMenu = document.getElementById('mobile-menu');

function toggleMobileMenu() {
    // Toggle the 'hidden' class to show/hide the dropdown menu
    
    // Add transition classes for animation
    mobileMenu.classList.toggle('transform');
    mobileMenu.classList.toggle('opacity-0');
    mobileMenu.classList.toggle('translate-y-negative-full');
    mobileMenu.classList.toggle('pointer-events-none');

    // Use setTimeout to delay the transition classes
    setTimeout(function () {
    mobileMenu.classList.toggle('opacity-100');
    mobileMenu.classList.toggle('translate-y-0');
    }, 50); // Adjust the delay time as needed
}


    
window.addEventListener('DOMContentLoaded', function() {
    // On sélectionne la balise nav
    const navTop = document.getElementById('nav-top');
    // Si on est pas sur la racine / on ajoute la classe bg-dark à la balise nav
    if (window.location.pathname !== '/') {
        navTop.classList.add('bg-gray-800');
    }

    // On récupère l'url de la page
    const url = window.location.href;
    // On récupère le nom de la page
    const page = url.substring(url.lastIndexOf('/') + 1);
    // On récupère tous les liens de la navbar
    const links = document.querySelectorAll('.nl');

    // On boucle sur les liens
    links.forEach(link => {
        // On récupère le nom du lien
        const linkName = link.getAttribute('href').substring(link.getAttribute('href').lastIndexOf('/') + 1);
        // Si le nom du lien est égal au nom de la page
        if (linkName === page) {
            // Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-gray-700 hover:text-white"
            link.classList.add('bg-gray-900', 'text-white');
            link.classList.remove('text-gray-300', 'hover:bg-gray-700', 'hover:text-white');
        }
    });

    // On récupère tous les liens de la navbar
    const mobileLinks = document.querySelectorAll('.mobile-link');
    // On boucle sur les liens
    mobileLinks.forEach(link => {
        // On récupère le nom du lien
        const linkName = link.getAttribute('href').substring(link.getAttribute('href').lastIndexOf('/') + 1);
        // Si le nom du lien est égal au nom de la page
        if (linkName === page) {
            // Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-gray-700 hover:text-white"
            link.classList.add('bg-gray-900', 'text-white');
            link.classList.remove('text-gray-300', 'hover:bg-gray-700', 'hover:text-white');
        }
    });

    if (window.innerWidth < 640) {
        // On supprime la classe bg-gray-800 à la balise nav
        const nav = document.querySelector('nav');
        nav.classList.remove('bg-gray-800');
        // On supprime la classe hidden à la balise nav
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenu.classList.remove('hidden');
        if (window.location.pathname == '/') {
            mobileMenu.classList.remove('bg-gray-800');
        }
    }
    
    if(window.location.pathname == '/bot.php') {
        const profileBot = document.getElementById('profile-bot');
        console.log(profileBot);
        profileBot.classList.add('ring-white');
        profileBot.classList.add('ring-2');
        profileBot.classList.add('outline-none');
        profileBot.classList.add('ring-offset-2');
        profileBot.classList.add('ring-offset-gray-800');

    }






    

});
