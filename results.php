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
            <section class="default-section min-h-screen">
                <div class="container mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
                    <p class="uppercase font-bold leading-none">RL Winter Tournament</p>
                    <h1 class="text-5xl font-bold mb-5">Résultats des matchs !</h1>
                    <p class="mb-10">Vous trouverez ici en direct, tous les résultats des matchs joués.</p>


                    <div class="mb-36">
                        <?php // On se connecte à la BDD
                            $destinataire  =    'mysql:host=localhost;dbname=RL_Winter_Tournament;port=3306'; 
                            $utilisateur   =    '*****';
                            $motPasse      =    '***SUPPRIME***'; 
                            $bdd = new PDO($destinataire, $utilisateur, $motPasse);

                            $sql = "SELECT * FROM results";
                            $query = $bdd->query($sql);
                            $results = $query->fetchAll(PDO::FETCH_ASSOC);
                            foreach($results as $result){
                                $time = date("H:i:s", strtotime($result['timestamp']));
                                echo '<div class="bg-white overflow-hidden shadow rounded-lg px-4 py-5 sm:p-6 transition ease-out duration-400 hover:scale-105 mb-5">
                                        <div class="flex justify-between">
                                            <h2 class="text-lg leading-6 font-medium text-gray-900 mb-3">Résultat de match</h2>
                                            <p class="max-w-xl text-sm text-gray-500">'.$time.'</p>
                                        </div>
                                        <div class="flex">
                                            <p class="mr-2">'.$result['result'].'</p>
                                        </div>
                                    </div>';
                            }
                        ?>
                    </div>

                    
                    <div class=" m-auto w-auto">
                        <h2 class="text-3xl leading-6 font-medium text-gray-900 mb-10 w-auto">Résultats du tournoi</h2>
                        <p class="max-w-xl text-sm text-gray-500 mb-5 w-auto">Classement des équipes :</p>
                        <ul class="list-disc list-inside mb-10 w-auto">
                            <li>1er : <b>No_idea</b> avec 4 points</li>
                            <li>4ème : <b>Craquinette</b> avec 2 points</li>
                            <li>4ème : <b>BlueDansLeSac</b> avec 2 points</li>
                            <li>4ème : <b>ZouzTeam</b> avec 2 points</li>
                            <li>5ème : <b>Nordis</b> avec 0 points</li>
                        </ul>

                        <p class="max-w-xl text-sm text-gray-500 mb-5 w-auto">Total de buts par équipes :</p>
                        <ul class="list-disc list-inside mb-5 w-auto">
                            <li>1er : <b>No_idea</b> avec 24 buts</li>
                            <li>2ème : <b>ZouzTeam</b> avec 20 buts</li>
                            <li>3ème : <b>BlueDansLeSac</b> avec 18 buts</li>
                            <li>4ème : <b>Craquinette</b> avec 16 buts</li>
                            <li>5ème : <b>Nordis</b> avec 10 buts</li>
                        </ul>
                    </div>

                    

                </div>
            </section>
        </article>
        <?php include("./src/includes/footer.php"); ?>
        <script src="/src/js/includes.js"></script>
        <script type="text/javascript">
            //actualiser la page toutes les 10 secondes
            //setTimeout("location.reload(true);",10000);
        </script>
    </body>
</html>