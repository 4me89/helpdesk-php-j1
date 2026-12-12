# Recette fonctionnelle - Jour 5

## Environnement de test

- PHP 8.4.28
- MySQL 8.0
- Navigateur : Chrome
- Serveur : `php -S localhost:8000 -t public`

## Scenarios de recette

| ID | Scenario | Resultat attendu | Statut | Observation |
|---|---|---|---|---|
| REC-01 | Ouverture de l'application | La page d'accueil s'affiche sans erreur | PASS | Redirige vers login.php si pas connecte |
| REC-02 | Affichage de la liste | Les tickets existants sont affiches | PASS | Liste triee par date de creation desc |
| REC-03 | Creation valide | Le ticket est enregistre et identifiable | PASS | Redirection vers la liste avec message de succes |
| REC-04 | Creation invalide | Les champs obligatoires sont signales | PASS | Description < 10 caracteres refusee, titre vide refuse |
| REC-05 | Detail d'un ticket | Les donnees du ticket selectionne sont affichees | PASS | Statut, priorite, description et date affiches |
| REC-06 | Identifiant inexistant | Une reponse controlee est presentee | PASS | Page d'erreur 404 avec message "Ticket introuvable" |
| REC-07 | Changement de statut | Le statut est modifie selon les regles prevues | PASS | Technicien et admin peuvent changer, user ne peut pas |
| REC-08 | Acces non autorise | Une page protegee n'est pas accessible sans autorisation | PASS | Redirection vers login.php, un user ne voit pas les tickets des autres |

## Anomalies detectees

| # | Description | Severite | Couche | Statut |
|---|---|---|---|---|
| A-01 | Les badges de statut et priorite ne sont pas visuellement distincts | Mineure | Vue | A corriger |
| A-02 | Pas de message flash apres suppression d'un ticket | Mineure | Controller | A corriger |

## Limites connues

- Pas de fonction de recherche ou de filtre sur la liste des tickets
- Pas de pagination
- Pas d'assignation de ticket a un technicien
- Pas de commentaires sur les tickets
- Les mots de passe de demo sont simples (projet pedagogique)
