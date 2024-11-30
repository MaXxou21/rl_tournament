import requests
import json

def TeamDatabaseAdd(team_name, player1, player2):
    # Données à envoyer à l'API
    data = {
        "team_name": team_name,
        "player_1": player1,
        "player_2": player2
    }
    # Envoi de la requête
    response = requests.post("https://rl-tournament.mathysdev.fr/api/create_team.php", data=json.dumps(data))
    # Récupération de la réponse de l'API
    response = response.json()
    # Vérification de la réponse de l'API
    if response["message"] == "Team created":
        print(f"L'équipe {team_name} à été ajoutée dans la base de données.")
        return True
    else:
        print(f"Erreur lors de l'ajout de l'équipe {team_name} dans la base de données.")
        print(response["message"])
        return False
    
def TeamDatabaseDelete(team_name):
    # Données à envoyer à l'API
    data = {
        "team_name": team_name
    }
    # Envoi de la requête
    response = requests.post("https://rl-tournament.mathysdev.fr/api/delete_team.php", data=json.dumps(data))
    # Récupération de la réponse de l'API
    response = response.json()
    # Vérification de la réponse de l'API
    if response["message"] == "Team deleted":
        print(f"L'équipe {team_name} à été supprimée de la base de données.")
        return True
    else:
        print(f"Erreur lors de la suppression de l'équipe {team_name} dans la base de données.")
        print(response["message"])
        return False
    

def resultDatabaseAdd(result):
    # Données à envoyer à l'API
    data = {
        "result": result
    }
    # Envoi de la requête
    response = requests.post("https://rl-tournament.mathysdev.fr/api/add_result.php", data=json.dumps(data))
    # Récupération de la réponse de l'API
    response = response.json()
    # Vérification de la réponse de l'API
    if response["message"] == "result added":
        print(f"Le résultat de l'équipe à été ajouté dans la base de données.")
        return True
    else:
        print(f"Erreur lors de l'ajout du résultat de l'équipe dans la base de données.")
        print(response["message"])
        return False