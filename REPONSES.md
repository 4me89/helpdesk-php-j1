# Reponses aux questions

## Jour 4

1. **Pourquoi utiliser PDO plutot que mysqli ?**
PDO est compatible avec plusieur SGBD pas que MySQL

2. **Qu'est-ce qu'une injection SQL et comment PDO aide a s'en proteger ?**
c quand un utilisateur met du SQL dans un formulaire genre `' OR 1=1 --` pour bypass le login. PDO avec les prepared statements separe la requete des donnees donc ca marche pas

3. **Qu'est-ce que le pattern Singleton et pourquoi l'utiliser pour la connexion BDD ?**
ca empeche de creer plusieur instances, pour la bdd on veut qu'une seule connexion

4. **Pourquoi separer la configuration de la base dans un fichier .env ?**
pour pas commit les mdp sur github

5. **Expliquer le role du Repository dans l'architecture.**
il fait les requetes SQL, le service l'appelle sans savoir comment ca marche derriere

6. **Quelle est la difference entre findAll() et findByUserId() ?**
findAll retourne tout, findByUserId filtre avec WHERE user_id

7. **Pourquoi utiliser password_hash() et password_verify() ?**
pour hasher les mdp en base, comme ca meme si la base se fait hack les mdp sont pas en clair

8. **Comment fonctionne la protection CSRF ?**
on met un token random dans la session et dans le formulaire, quand le form est soumis on compare les deux

9. **Pourquoi utiliser htmlspecialchars() pour l'affichage ?**
contre le XSS, ca empeche d'executer du js dans la page

10. **Comment le controle d'acces est-il gere ?**
requireLogin() check la session, canAccess() dans le service verifie les droits

11. **Pourquoi session_regenerate_id(true) apres le login ?**
contre le session fixation

12. **Quelle est la difference entre les validations cote client et cote serveur ?**
client = confort (required etc), serveur = securite. le client peut se contourner

## Jour 5

1. **Quel scenario de recette a permis de detecter le defaut le plus important ?**
REC-06, id inexistant ca affichait une erreur PHP

2. **Quelle couche etait responsable et pourquoi ?**
le controller, il checkait pas si le ticket existait

3. **Difference validation navigateur / serveur ?**
meme reponse que jour 4, navigateur = confort, serveur = securite

4. **Pourquoi une requete preparee remplace pas une validation metier ?**
prepare empeche le SQL injection mais accepte quand meme des donnees invalides genre titre vide

5. **Pourquoi echapper au moment de l'affichage ?**
parce que le contexte change (HTML, JSON etc), si on echappe a l'enregistrement ca casse les donnees

6. **Quelles infos dans le README ?**
prerequis, installation, lancement, comptes de test, limites

7. **Fonctionnalites terminees / partielles / non realisees ?**
terminees : login, tickets crud, statut. non realisees : recherche, pagination, assignation

8. **Amelioration prioritaire ?**
recherche et filtres
