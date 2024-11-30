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
            <section class="default-section" id="first-section">
                <div class="container mx-auto max-w-5xl px-2 sm:px-6 lg:px-8 text-center">
                    <img class="m-auto rounded-full mb-6 sm:w-60 w-40 transition ease-out duration-400 hover:scale-105" src="/src/img/RL-Tournament_mini.png" alt="Bot discord profile picture">
                    <p class="uppercase font-bold leading-none">RL Winter Tournament</p>
                    <h1 class="text-5xl font-bold mb-5">Le Bot Discord</h1>
                    <p class="mb-10">Vous trouverez ici toutes les commandes du bot du <a href="https://discord.gg/gQhqMRJvqa" target="_blank" class="text-blue-500">serveur Discord</a> pour votre inscription à saisir dans le salon #📝・créations-teams !</p>
                    <a href="https://discord.gg/gQhqMRJvqa" target="_blank" class="m-auto btn btn-secondary ">Rejoindre le serveur Discord</a>
                </div>
            </section>

            <section class="default-section" id="second-section">
                <div class="container mx-auto max-w-5xl px-2 sm:px-6 lg:px-8">

                    <p class="uppercase font-bold leading-none">RL Winter Tournament</p>
                    <h1 class="text-5xl font-bold mb-16">Liste des commandes</h1>
                    
                    <div class="px-6">

                        <div class="bg-white scrollable shadow rounded-lg px-4 py-5 sm:p-6 transition ease-out duration-400 hover:scale-105">
                            <h2 class="text-lg leading-6 font-medium text-gray-900">Créer son équipe</h2>
                            <div class="flex">
                                <p class="text-gray-500 mr-4">!team</p>
                                <p class="text-gray-500 mr-4"><i>Nom_de_l'équipe</i></p>
                                <p class="text-gray-500 mr-4"><i>username_discord_1</i></p>
                                <p class="text-gray-500"><i>username_discord_2</i></p>
                            </div>
                        </div>

                        <div class="px-6">
                            <p class="mt-5">⚠ Votre nom d'équipe ne doit pas contenir d'espaces !</p>
                            <p class="mt-3">⚠ Le nom d'utilisateur Discord est trouvable sur votre profil en dessous de votre nom d'affichage ! (pas de "@" à écrire)</p>
                            <a class="contents w-auto" href="https://www.youtube.com/@darkola016" target="blank"><img class="mt-5 sm:ml-6 sm:w-60 w-full" src="/src/img/username_discord.png" alt="Example username Discord"></a>
                        </div>
                        

                        <div class="bg-white scrollable shadow rounded-lg px-4 py-5 sm:p-6 mt-10 transition ease-out duration-400 hover:scale-105">
                            <h2 class="text-lg leading-6 font-medium text-gray-900">Supprimer son équipe</h2>
                            <div class="flex">
                                <p class="text-gray-500 mr-4">!delteam</p>
                                <p class="text-gray-500"><i>Nom_de_l'équipe</i></p>
                            </div>
                        </div>

                    </div>

                </div>
            </section>
        </article>
        <?php include("./src/includes/footer.php"); ?>
        <script src="/src/js/includes.js"></script>
    </body>
</html>