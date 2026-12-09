# Helpdesk PHP - Jour 2

Projet de gestion de tickets informatiques fait en PHP orienté objet.
Le but c'est de pouvoir créer des tickets quand un collaborateur a un problème (PC qui démarre pas, imprimante, messagerie...), changer leur priorité et les fermer.

## Prérequis

- PHP 8.4 (j'ai utilisé PHP 8.4.28)
- un terminal
- pas besoin de base de données

## Lancer le projet

```
php index.php
php examples/demo_relations.php
php examples/demo_inheritance.php
php examples/demo_polymorphism.php
```

Pour les tests :

```
php tests/test-ticket.php
php tests/test-utilisateur.php
php tests/test-relations.php
php tests/test-heritage.php
php tests/test-notification.php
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

Ajouté au jour 2 :

- un ticket connaît son créateur (un Utilisateur)
- on peut assigner un technicien avec assignTo() et l'enlever avec unassign()
- on peut ajouter des commentaires avec addComment() (classe Comment)
- Utilisateur est devenue une classe abstraite, on peut plus faire new Utilisateur
- deux classes enfants : Client et Technician (avec une spécialité)
- getRole() est abstraite, chaque enfant la définit (Client / Technicien)
- une interface NotifiableInterface avec getNotificationMessage(), implémentée par Ticket et Comment
- dans demo_polymorphism.php une fonction displayNotification() affiche le message de n'importe quel objet qui implémente l'interface

## Choix de conception

- j'ai gardé le nom Utilisateur au lieu de User parce que tout le projet l'utilisait déjà depuis le jour 1
- les propriétés de Utilisateur sont en protected pour que Client et Technician puissent les utiliser
- Technician appelle parent::__construct() pour pas réécrire le constructeur
- l'interface est rangée dans src/Contract

## Difficultés rencontrées

- les chemins dans les require_once, au début je me trompais de dossier
- comprendre pourquoi un test s'arrête quand il y a une exception
- la différence entre public et private
- utiliser Git et GitHub (branches, push)
- quand j'ai ajouté le créateur dans le constructeur de Ticket, tous mes anciens tests ont cassé et il a fallu les modifier
- quand Utilisateur est devenue abstraite il a fallu remplacer tous les new Utilisateur par Client ou Technician
