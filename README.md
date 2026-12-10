# Helpdesk PHP - Jour 3

Projet de gestion de tickets informatiques fait en PHP orienté objet.
Le but c'est de pouvoir créer des tickets quand un collaborateur a un problème (PC qui démarre pas, imprimante, messagerie...), changer leur priorité et les fermer.

## Prérequis

- PHP 8.4 (j'ai utilisé PHP 8.4.28)
- Composer
- un terminal
- pas besoin de base de données

## Installation

```
composer dump-autoload
```

## Lancer le projet

```
php public/index.php
```

## Architecture

```
src/
├── Contract/
│   └── NotifiableInterface.php
├── Controllers/
│   └── TicketController.php
├── Entities/
│   ├── Client.php
│   ├── Comment.php
│   ├── Technician.php
│   ├── Ticket.php
│   └── Utilisateur.php
├── Exceptions/
│   └── TicketNotFoundException.php
├── Repositories/
│   ├── InMemoryTicketRepository.php
│   └── TicketRepositoryInterface.php
└── Services/
    └── TicketService.php
```

Le projet suit une architecture en couches :

- **Entities** : les classes métier (Ticket, Utilisateur, Client, Technician, Comment)
- **Repositories** : l'accès aux données, avec une interface et une implémentation en mémoire (tableau)
- **Services** : la logique métier (création, fermeture, suppression de tickets)
- **Controllers** : le point d'entrée qui coordonne les appels entre l'utilisateur et le service
- **Exceptions** : les exceptions métier (TicketNotFoundException)
- **Contract** : les interfaces (NotifiableInterface)

L'injection de dépendances est utilisée : le service reçoit le repository par le constructeur, et le contrôleur reçoit le service.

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

Ajouté au jour 3 :

- architecture en couches (Entities, Repositories, Services, Controllers, Exceptions)
- namespaces PSR-4 avec autoloading Composer
- TicketRepositoryInterface pour abstraire l'accès aux données
- InMemoryTicketRepository (stockage en tableau, pas de base de données)
- TicketService avec les règles métier
- TicketController pour coordonner les interactions
- TicketNotFoundException pour les tickets introuvables
- injection de dépendances (le service reçoit le repository, le contrôleur reçoit le service)

## Choix de conception

- j'ai gardé le nom Utilisateur au lieu de User parce que tout le projet l'utilisait déjà depuis le jour 1
- les propriétés de Utilisateur sont en protected pour que Client et Technician puissent les utiliser
- Technician appelle parent::__construct() pour pas réécrire le constructeur
- l'interface est rangée dans src/Contract
- le repository utilise un tableau associatif avec l'id comme clé pour pouvoir retrouver un ticket rapidement
- le service vérifie qu'un ticket existe avant de le fermer ou le supprimer

## Difficultés rencontrées

- les chemins dans les require_once, au début je me trompais de dossier
- comprendre pourquoi un test s'arrête quand il y a une exception
- la différence entre public et private
- utiliser Git et GitHub (branches, push)
- quand j'ai ajouté le créateur dans le constructeur de Ticket, tous mes anciens tests ont cassé et il a fallu les modifier
- quand Utilisateur est devenue abstraite il a fallu remplacer tous les new Utilisateur par Client ou Technician
- la migration vers les namespaces et l'autoloading a nécessité de modifier tous les fichiers
