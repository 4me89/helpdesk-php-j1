# Recette jour 5

Environnement : PHP 8.4, MySQL, Chrome, `php -S localhost:8000 -t public`

| ID | Scenario | Statut | Observation |
|---|---|---|---|
| REC-01 | Ouverture appli | PASS | redirige vers login |
| REC-02 | Liste tickets | PASS | |
| REC-03 | Creation valide | PASS | redirige vers la liste |
| REC-04 | Creation invalide | PASS | titre vide refuse, description courte aussi |
| REC-05 | Detail ticket | PASS | |
| REC-06 | ID inexistant | FAIL -> PASS | affichait erreur PHP, corrige |
| REC-07 | Changement statut | PASS | |
| REC-08 | Acces non autorise | PASS | redirige login |

## Anomalies

- badges pas distincts visuellement -> corrige (badges bootstrap)
- pas de message apres suppression -> corrige (flash)
- erreur PHP sur ticket inexistant -> corrige (check dans controller)

## Limites

pas de recherche, pas de pagination, pas d'assignation technicien
