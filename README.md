# Helpdesk PHP - Jour 4

Appli de gestion de tickets en PHP oriente objet, connecte a MySQL.

## Prerequis

- PHP 8.4
- Composer
- MySQL
- un navigateur

## Installation

```
composer dump-autoload
```

Creer la base :
```
mysql -u root < database/schema.sql
```

Copier le .env et mettre vos identifiants :
```
cp .env.example .env
```

Lancer le seed :
```
php database/seed.php
```

## Lancement

```
php -S localhost:8000 -t public
```

## Comptes de test

| Email | Mot de passe | Role |
|---|---|---|
| lucas.martin@entreprise.fr | Password123! | user |
| sophie.durand@entreprise.fr | Password123! | user |
| pierre.lefevre@entreprise.fr | Password123! | technician |
| admin@entreprise.fr | Admin123! | admin |

## Ce qui a ete ajoute au jour 4

- connexion MySQL avec PDO (singleton)
- schema SQL (tables users et tickets)
- fichier .env pour la config
- repositories PDO
- authentification (login/logout, sessions)
- templates Bootstrap 5
- CSRF et XSS
- controle d'acces par role

## Tests

```
php tests/database.php
php tests/ticket-crud.php
php tests/ticket-service.php
php tests/authentication.php
```
