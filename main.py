import random
import asyncio
import json
import discord
from discord.ext import commands
from team_database import TeamDatabaseAdd
from team_database import TeamDatabaseDelete
from team_database import resultDatabaseAdd

# Intents are required to access certain events
default_intents = discord.Intents.default()
default_intents.members = True # We need members intent to access member events
default_intents.guilds = True # We need guilds intent to access guild events
default_intents.message_content = True # We need messages intent to access message events

#client = discord.Client(intents=default_intents) # Create a client instance
bot = commands.Bot(command_prefix="!", intents=default_intents) # Create a bot instance


@bot.event # Create an on_ready() event
async def on_ready(): 
    print("le bot {bot.user} est prêt")


@bot.event # Member join event
async def on_member_join(member):
    # Récupérer le salon #bienvenue
    welcome_channel: discord.TextChannel = bot.get_channel(1182132001164230817)
    # Envoyer un message de bienvenue
    await welcome_channel.send(content=f"Bienvenue {member.mention} ! Rend toi au plus vite dans le salon ⁠#📢・informations :partying_face:")
    # Attribuer le role avec l'ID
    default_role = member.guild.get_role(1182319223943462992)
    await member.add_roles(default_role)




# Commande !delete <nombre de messages>
@bot.command() # Command exemple : !delete 10
async def delete(ctx):
    # Vérifier si l'auteur de la commande est dans un serveur
    if ctx.guild is None:
        await ctx.send("Cette commande ne peut être utilisée que dans un serveur.")
        return
    # Spliter les arguments de la commande
    args = ctx.message.content.split(" ")
    if len(args) != 2:
        await ctx.send("La commande n'a pas été utilisée correctement.")
        return
    # Vérifier si l'argument est un nombre
    try:
        number = int(args[1])
    except ValueError:
        await ctx.send("L'argument doit être un nombre.")
        return
    # Vérifier si le nombre est compris entre 1 et 100
    if number < 1 or number > 100:
        await ctx.send("Le nombre doit être compris entre 1 et 100.")
        return
    # Supprimer les messages
    await ctx.channel.purge(limit=number)
    # Envoyer un message de confirmation
    confirmation_message =  await ctx.send(f"{number} messages ont été supprimés.")
    # Supprimer le dernier message après 3 secondes
    await asyncio.sleep(3)
    await confirmation_message.delete()




@bot.command() # Command exemple : !team <nom de l'équipe> <joueur 1> <joueur 2>
async def team(ctx):
    # Vérifier si l'auteur de la commande est dans un serveur
    if ctx.guild is None:
        await ctx.send("Cette commande ne peut être utilisée que dans un serveur.")
        return
    
    # Vérifier si la commande a été utilisée dans le salon #team
    team_channel: discord.TextChannel = bot.get_channel(1182140126650974298)
    if ctx.channel != team_channel:
        await ctx.send("Cette commande ne peut être utilisée que dans le salon #creation-team.")
        return
    
    # Spliter les arguments de la commande
    args = ctx.message.content.split(" ") # ["!team", "nom de l'équipe", "joueur 1", "joueur 2"]
    if len(args) != 4:
        await ctx.send("La commande n'a pas été utilisée correctement.")
        return
    
    team_name = args[1] # Récupérer le nom de l'équipe
    player1 = args[2] # Récupérer les joueurs
    player2 = args[3] # Récupérer les joueurs

    # Vérifier si l'équipe existe déjà
    for role in ctx.guild.roles:
        if role.name == team_name:
            await ctx.send(f"L'équipe {team_name} existe déjà.")
            return
    
    # Vérifier si les joueurs sont dans le serveur
    member1 = ctx.guild.get_member_named(player1)
    member2 = ctx.guild.get_member_named(player2)
    if member1 is None or member2 is None:
        await ctx.send("Au moins un des joueurs n'est pas dans le serveur.")
        return

    # Récupérer le rôle par défaut
    default_role = ctx.guild.get_role(1182319223943462992)
    # Obtenir la position actuelle du rôle par défaut
    new_role_position = default_role.position + 1

    # Créer un rôle pour l'équipe
    role = await ctx.guild.create_role(name=team_name)

    # Ajouter le rôle aux deux joueurs (player1 et player2)
    await member1.add_roles(role)
    await member2.add_roles(role)

    # Mettre à jour le rôle nouvellement créé
    await role.edit(position=new_role_position) # Mettre à jour la position du rôle nouvellement créé
    await role.edit(hoist=True) # Rendre le rôle affiché séparément des autres membres du serveur
    random_color = random.randint(0, 0xFFFFFF) # Définir une couleur héxadécimale aléatoire pour le rôle
    await role.edit(color=discord.Color(random_color)) # Appliquer la couleur au rôle

    # Sélectionner la catégorie avec l'ID 1182141995523776592
    category = bot.get_channel(1182141995523776592)
    # Créer un salon vocal pour l'équipe
    await ctx.guild.create_voice_channel(name=team_name, category=category)
    # Gestion des permissions
    await ctx.guild.get_channel(category.id).set_permissions(default_role, connect=False) # Les autres roles ne peuvent pas rejoindre le salon vocal
    await ctx.guild.get_channel(category.id).set_permissions(ctx.guild.default_role, connect=False) # Le role Everyone ne peut pas rejoindre le salon vocal
    # Seul les membres de l'équipe peuvent rejoindre le salon vocal
    await ctx.guild.get_channel(category.id).set_permissions(role, connect=True, view_channel=True)

    # Supprimer le message de la commande de l'utilisateur
    await ctx.message.delete()
    # Envoyer un message de confirmation
    await ctx.send(f"L'équipe **{team_name}** composée de **{player1}** et **{player2}** à été crée avec succès ! :tada:")

    # Utiliser la fonction TeamDatabaseAdd pour ajouter l'équipe dans la base de données
    if TeamDatabaseAdd(team_name, player1, player2):
       print("L'équipe à été ajoutée dans notre base de données.")
    else:
        await ctx.send("Erreur lors de l'ajout de l'équipe dans notre base de données.")




# Commande !delteam <nom de l'équipe>
@bot.command() # Command exemple : !delteam <nom de l'équipe>
async def delteam(ctx):
    # Vérifier si l'auteur de la commande est dans un serveur
    if ctx.guild is None:
        await ctx.send("Cette commande ne peut être utilisée que dans un serveur.")
        return
    # Vérifier si la commande a été utilisée dans le salon #team
    team_channel: discord.TextChannel = bot.get_channel(1182140126650974298)
    if ctx.channel != team_channel:
        await ctx.send("Cette commande ne peut être utilisée que dans le salon #creation-team.")
        return

    # Spliter les arguments de la commande
    args = ctx.message.content.split(" ")
    if len(args) != 2:
        await ctx.send("La commande n'a pas été utilisée correctement.")
        return
    
    team_name = args[1] # Récupérer le nom de l'équipe

    # Vérifier si l'équipe existe
    role = None
    for r in ctx.guild.roles:
        if r.name == team_name:
            role = r
            break
    if role is None:
        await ctx.send(f"L'équipe **{team_name}** n'existe pas.")
        return
    
    # Vérifier si l'auteur de la commande est dans l'équipe
    if role not in ctx.author.roles:
        await ctx.send(f"Vous ne faites pas partie de l'équipe **{team_name}**.")
        return
    
    # Supprimer le rôle de l'équipe
    await role.delete()
    # Supprimer le salon vocal de l'équipe
    for channel in ctx.guild.channels:
        if channel.name == team_name:
            await channel.delete()
            break

    # Supprimer la team de la base de données
    if TeamDatabaseDelete(team_name):
        print("L'équipe à été supprimée de notre base de données.")
    else:
        await ctx.send("Erreur lors de la suppression de l'équipe de notre base de données.")

    
    # Supprimer le message de la commande de l'utilisateur
    await ctx.message.delete()
    
    # Envoyer un message de confirmation
    await ctx.send(f"L'équipe **{team_name}** à été supprimée avec succès ! :x:")
    
@bot.command()
async def startTournament(ctx):
    # Vérifier si l'auteur de la commande est dans un serveur
    if ctx.guild is None:
        await ctx.send("Cette commande ne peut être utilisée que dans un serveur.")
        return
    # On supprime le message de la commande de l'utilisateur
    await ctx.message.delete()
    # On affiche le message de démarrage du tournoi en mentionnant tous les membres du serveur
    await ctx.send(f"Le tournoi va commencer ! :tada: \n @everyone")


@bot.command()
async def result(ctx):
    # Vérifier si l'auteur de la commande est dans un serveur
    if ctx.guild is None:
        await ctx.send("Cette commande ne peut être utilisée que dans un serveur.")
        return
    # On supprime le message de la commande de l'utilisateur
    await ctx.message.delete()
    # On récupère le long message de la commande après le !result
    message = ctx.message.content.split("!result ")
    # On récupère le message de l'utilisateur
    result = message[1]
    # On affiche le message de résultat du match
    await ctx.send(f"Résultat de match : {result}")
    # On utilise la fonction resultDatabaseAdd pour ajouter le résultat dans la base de données
    if resultDatabaseAdd(result):
        print("Le résultat du match à été ajouté dans notre base de données.")
    else:
        print("Erreur lors de l'ajout du résultat du match dans notre base de données.")
    
    

# A sécuriser
bot.run('***SUPPRIME***')