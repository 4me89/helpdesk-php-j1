# Helpdesk PHP - Jour 1

Projet de gestion de tickets informatiques fait en PHP orienté objet.
Le but c'est de pouvoir créer des tickets quand un collaborateur a un problème (PC qui démarre pas, imprimante, messagerie...), changer leur priorité et les fermer.

## Prérequis

- PHP 8.4 (j'ai utilisé PHP 8.4.28)
- un terminal
- pas besoin de base de données

## Lancer le projet

```
php index.php
```

Pour les tests :

```
php tests/test-ticket.php
php tests/test-utilisateur.php
```

Les autres fichiers de test (titre vide, priorité invalide, état invalide, email invalide, accès privé) doivent afficher une erreur, c'est normal, c'est ce qu'on vérifie.

## Fonctionnalités

- créer un ticket (id, titre, description, priorité, état)
- afficher un ticket avec display()
- modifier le titre avec changeTitle()
- changer la priorité avec changePriority()
- fermer un ticket avec close()
- lire les infos avec getId(), getTitle(), getPriority(), getStatus()
- les propriétés sont en private donc on peut pas les modifier directement
- la priorité doit être basse, normale, haute ou critique sinon ça met une exception
- l'état doit être ouvert, en_cours ou ferme
- un titre vide est refusé
- une classe Utilisateur avec nom, prénom, email et changement d'email

## Difficultés rencontrées

- les chemins dans les require_once, au début je me trompais de dossier
- comprendre pourquoi un test s'arrête quand il y a une exception
- la différence entre public et private
- utiliser Git et GitHub (branches, push)
