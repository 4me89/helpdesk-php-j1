# Helpdesk

## Presentation

Appli de gestion de tickets informatiques en PHP oriente objet.

## Fonctionnalites disponibles

- login / logout
- creer un ticket (titre, description, priorite)
- voir la liste des tickets
- voir le detail
- changer le statut (technicien ou admin)
- supprimer un ticket (admin)

## Technologies

- PHP 8.4
- MySQL / PDO
- Bootstrap 5

## Prerequis

- PHP 8.4 avec PDO
- MySQL
- Composer

## Installation

```
composer dump-autoload
```

## Configuration de la base de donnees

Creer la base :
```
mysql -u root -p
CREATE DATABASE helpdesk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Importer le schema :
```
mysql -u root -p helpdesk < database/schema.sql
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

## Comptes de demonstration

| Email | Mot de passe | Role |
|---|---|---|
| lucas.martin@entreprise.fr | Password123! | user |
| sophie.durand@entreprise.fr | Password123! | user |
| pierre.lefevre@entreprise.fr | Password123! | technician |
| admin@entreprise.fr | Admin123! | admin |

## Tests et recette

```
php tests/database.php
php tests/ticket-crud.php
php tests/ticket-service.php
php tests/authentication.php
```

## Limites connues

- pas de recherche
- pas de pagination
- pas d'assignation technicien
- pas de commentaires

## Auteur et contexte pedagogique

Projet IPSSI - PHP oriente objet
