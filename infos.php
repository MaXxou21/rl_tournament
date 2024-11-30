<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
        <meta name="description" content="RL Winter Tournament organisation">
        <link rel="icon" type="image/png" sizes="64x64" href="/src/img/favicon.png">
        <title>RL Winter Tournament</title>
        <link href="/dist/style.css" rel="stylesheet">
        <link href="/src/css/includes.css" rel="stylesheet">
    </head>
    <body>
        <?php include("./src/includes/menu.php"); ?> 
        <article>
            <section class="default-section pb-5" id="first-section">
                <div class="container mx-auto max-w-7xl px-2 sm:px-6 lg:px-8 text-center">
                    <img class="m-auto rounded-full mb-6 sm:w-60 w-40 transition ease-out duration-400 hover:scale-105" src="/src/img/RL-Tournament_mini.png" alt="Bot discord profile picture">
                    <h2 class="uppercase font-bold leading-none text-2xl">RL Winter Tournament</h2>
                </div>
            </section>
            <section class="default-section" id="second-section">
                <div class="container mx-auto max-w-5xl px-2 sm:px-6 lg:px-8">

                    <h1 class="text-5xl font-bold mb-6">Informations</h1>
                    <p class="mb-32">Bonjour et bienvenue dans ce tournoi <b>Rocket League</b> !<br>Vous trouverez ci-dessous toutes les informations importantes concernant le tournoi :).</p>

                    <div class="px-4">

                        <div class="text-center w-full sm:w-4/5 m-auto mb-32">
                            <h2 class="text-3xl font-bold mb-4">Qu'est-ce que c'est ?</h2>
                            <p>Le RL Winter Tournament est un tournoi de Rocket League <b>amateur</b> organisé par la communauté Discord <a href="https://discord.gg/gQhqMRJvqa" target="_blank" class="text-blue-500">RL Winter Tournament</a>. Le tournoi est accessible pour tous rangs.</p>
                        </div>
                        
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 sm:gap-6 gap-4 mb-32">
                            <div class="m-auto">
                                <h2 class="text-3xl font-bold mb-4">Comment s'inscrire ?</h2>
                                <p>Pour vous inscrire, vous devez rejoindre le serveur Discord <a href="https://discord.gg/gQhqMRJvqa" target="_blank" class="text-blue-500">RL Winter Tournament</a> et <b>suivre les instructions</b> du bot. Vous pouvez retrouver toutes les commandes du bot sur la page <a href="/bot.php" class="text-blue-500">Bot</a>.</p>
                            </div>
                            <img class="m-auto sm:w-11/12 w-72 transition ease-out duration-400 hover:scale-105" src="/src/img/flat_octane.png" alt="Bot discord profile picture">
                            
                        </div>
                        
                        <div class="mb-32">
                            <h2 class="text-3xl font-bold mb-4">Comment se déroule le tournoi ?</h2>
                            <p class="mb-3">Le tournoi fonctionnera sur le <b>nombre de match remporté</b> pendant toute la durée du tournoi :</p>
                            <ul class="list-disc list-inside mb-3">
                                <li>1 match gagné = 1 point</li>
                                <li>1 match perdu = 0 point</li>
                            </ul>
                            <p class="mb-6">Les équipes s'affronteront aléatoirement en <b>2 contre 2</b> et seront classées en fonction du nombre de <b>points obtenus</b>. En cas d'égalité, le nombre de buts marqués sera pris en compte ou sinon les équipes seront départagés dans un <b>affrontement final en BO3</b> (3 manches) !</p>
                            <p>⚠ À la fin de chaque match, <b>veuillez fournir une capture d'écran</b> ou une photo dans le salon #💥・résultats afin que les organisateurs s'occupent de retranscrire les résultats de vos matchs.</p>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 sm:gap-6 gap-4 mb-32">
                            <div>
                                <img class="m-auto sm:w-96 w-72 transition ease-out duration-400 hover:scale-105" src="/src/img/access.png" alt="Bot discord profile picture">
                            </div>
                            <div class="m-auto">
                                <h2 class="text-3xl font-bold mb-4">Vos accès ?</h2>
                                <p>Une fois votre équipe créée, vous vous verrez attribuer un <b>rôle</b> comportant le <b>nom de votre équipe</b> avec une couleur aléatoire. Vous verrez également un <b>salon vocal</b> assigné à votre équipe que vous devrez rejoindre pour <b>voc avec votre mate</b> !</p>
                            </div>
                        </div>
                        
                        

                        <div class="text-center mb-32">
                            <h2 class="text-3xl font-bold mb-4">Dates et horaires ?</h2>
                            <p class="mb-16">Le tournoi se déroulera du <b>lundi 27 décembre</b> à <b>14h</b>!</p>
                            <a href="https://discord.gg/gQhqMRJvqa" target="_blank" class="m-auto btn btn-secondary">Rejoindre le serveur Discord</a>
                        </div>
                        
                    </div>

                </div>
            </section>
        </article>
        <?php include("./src/includes/footer.php"); ?>
        <script src="/src/js/includes.js"></script>
    </body>
</html>