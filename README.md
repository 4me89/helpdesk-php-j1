# Helpdesk PHP - Jour 4

Projet de gestion de tickets informatiques fait en PHP oriente objet, maintenant connecte a une base de donnees MySQL.

## Prerequis

- PHP 8.4
- Composer
- MySQL / MariaDB
- un navigateur

## Installation

```
composer dump-autoload
```

Creer la base de donnees :

```
mysql -u root < database/schema.sql
```

Copier le fichier d'environnement et adapter :

```
cp .env.example .env
```

Lancer le seed :

```
php database/seed.php
```

## Lancer le projet

```
php -S localhost:8000 -t public
```

Puis ouvrir http://localhost:8000 dans le navigateur.

## Comptes de test

| Email | Mot de passe | Role |
|---|---|---|
| lucas.martin@entreprise.fr | Password123! | user |
| sophie.durand@entreprise.fr | Password123! | user |
| pierre.lefevre@entreprise.fr | Password123! | technician |
| admin@entreprise.fr | Admin123! | admin |

## Architecture

```
config/
├── bootstrap.php
├── database.php
└── tickets.php
database/
├── schema.sql
└── seed.php
public/
├── index.php
├── login.php
├── logout.php
├── create.php
├── ticket.php
├── status.php
└── delete.php
src/
├── Controllers/
│   ├── AuthController.php
│   └── TicketController.php
├── Database/
│   └── Database.php
├── Entities/
│   ├── Administrator.php
│   ├── Client.php
│   ├── Comment.php
│   ├── Technician.php
│   ├── Ticket.php
│   └── Utilisateur.php
├── Exceptions/
│   ├── AccessDeniedException.php
│   └── TicketNotFoundException.php
├── Repositories/
│   ├── TicketRepository.php
│   ├── TicketRepositoryInterface.php
│   └── UserRepository.php
└── Services/
    ├── AuthService.php
    └── TicketService.php
templates/
├── auth/
│   └── login.php
├── tickets/
│   ├── create.php
│   ├── list.php
│   └── show.php
├── error.php
├── footer.php
└── header.php
```

## Ce qui a ete ajoute au jour 4

- connexion MySQL avec PDO (singleton, prepared statements)
- schema SQL avec tables users et tickets, FK et index
- fichier .env pour la configuration de la base
- TicketRepository et UserRepository en PDO
- AuthService pour l'authentification (password_verify)
- AuthController pour le login/logout
- TicketController reecrit pour le web (HTTP au lieu de CLI)
- templates Bootstrap 5 (login, liste, creation, detail)
- protection CSRF sur tous les formulaires
- protection XSS avec htmlspecialchars
- controle d'acces (un user voit que ses tickets, un technicien/admin voit tout)
- seul un admin peut supprimer un ticket
- sessions securisees (httponly, samesite, regenerate_id)
- les anciens tests ont ete adaptes aux nouvelles valeurs anglaises
- 4 nouveaux tests : connexion BDD, CRUD, service, authentification

## Tests

```
php tests/database.php
php tests/ticket-crud.php
php tests/ticket-service.php
php tests/authentication.php
```
