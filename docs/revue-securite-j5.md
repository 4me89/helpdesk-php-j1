# Revue securite jour 5

## Checklist

1. requetes preparees PDO -> ok
2. htmlspecialchars dans les vues -> ok
3. validation serveur -> ok
4. statut/priorite dans une liste -> ok
5. erreurs techniques cachees -> ok
6. pas de mdp dans le depot -> ok (.env dans gitignore)
7. mdp hashes -> ok (password_hash)
8. pages protegees par login -> ok
9. token CSRF -> ok
10. session securisee -> ok sauf flag secure (localhost)

## Tests

- apostrophes dans le titre -> ok
- `<script>alert('test')</script>` dans description -> affiche en texte
- priorite bidon -> refusee
- id inexistant -> 404
- sans login -> redirige

## Limites

- pas de rate limiting
- pas de HTTPS
