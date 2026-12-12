# Revue de securite - Jour 5

## Checklist de securite

| # | Controle | Statut | Remarque |
|---|---|---|---|
| 1 | Requetes PDO preparees pour les donnees saisies | OK | Toutes les requetes dans TicketRepository et UserRepository utilisent prepare() + execute() avec des parametres nommes |
| 2 | Donnees echappees avec htmlspecialchars dans les vues | OK | Toutes les vues utilisent htmlspecialchars($var, ENT_QUOTES, 'UTF-8') |
| 3 | Champs obligatoires controles cote serveur | OK | Le Ticket refuse un titre vide, le Service refuse une description < 10 caracteres |
| 4 | Statut et priorite valides contre une liste autorisee | OK | Constantes ALLOWED_STATUSES et ALLOWED_PRIORITIES dans Ticket.php, verifiees aussi dans TicketService |
| 5 | Erreurs techniques non affichees a l'utilisateur | OK | Les exceptions sont attrapees dans les controllers, les pages d'erreur affichent un message generique |
| 6 | Identifiants MySQL absents du depot | OK | Le fichier .env est dans .gitignore, seul .env.example est commite (sans mot de passe) |
| 7 | Mots de passe haches | OK | password_hash(PASSWORD_DEFAULT) dans seed.php, password_verify() dans AuthService |
| 8 | Pages protegees par authentification | OK | requireLogin() appelee dans chaque page sauf login.php et logout.php |
| 9 | Protection CSRF sur les formulaires POST | OK | Token genere avec bin2hex(random_bytes(32)), verifie avec hash_equals() dans checkCsrf() |
| 10 | Session securisee | OK | cookie_httponly, cookie_samesite=Lax, session_regenerate_id(true) au login |

## Tests effectues

- Saisi `l'imprimante n'imprime plus` (avec apostrophes) dans le titre : fonctionne, pas d'erreur SQL
- Saisi `<script>alert('xss')</script>` dans la description : affiche le texte brut, pas execute
- Envoye une priorite `inexistante` via modification du HTML : refuse par le Service
- Tente d'acceder a `ticket.php?id=999999` : page d'erreur 404 propre
- Tente d'acceder a `index.php` sans session : redirection vers login.php

## Corrections effectuees

Aucune correction de securite necessaire, les protections etaient deja en place depuis le jour 4.

## Limites connues

- Pas de rate limiting sur le formulaire de login (tentatives de brute force possibles)
- Pas de HTTPS (projet local seulement)
- Pas de Content-Security-Policy header
