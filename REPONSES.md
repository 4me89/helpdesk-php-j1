# Reponses aux questions - Jour 4

## 1. Pourquoi utiliser PDO plutot que mysqli ?

PDO supporte plusieurs bases de donnees (MySQL, PostgreSQL, SQLite...) donc si on change de SGBD on a moins de code a modifier. mysqli ne marche qu'avec MySQL. PDO a aussi une meilleure gestion des erreurs avec les exceptions et les prepared statements sont plus simples a utiliser.

## 2. Qu'est-ce qu'une injection SQL et comment PDO aide a s'en proteger ?

Une injection SQL c'est quand un utilisateur met du code SQL dans un champ de formulaire pour modifier la requete. Par exemple dans un champ email il met `' OR 1=1 --` pour contourner le login. PDO protege avec les prepared statements : la requete et les donnees sont envoyees separement au serveur, donc le SQL de l'utilisateur n'est jamais execute.

## 3. Qu'est-ce que le pattern Singleton et pourquoi l'utiliser pour la connexion BDD ?

Le Singleton empeche de creer plusieurs instances d'une classe. Pour la connexion BDD c'est utile parce qu'on veut une seule connexion partagee, pas une nouvelle a chaque requete. Ca economise des ressources et ca evite d'avoir trop de connexions ouvertes sur le serveur MySQL.

## 4. Pourquoi separer la configuration de la base dans un fichier .env ?

Pour ne pas mettre les mots de passe dans le code source. Le fichier .env est dans le .gitignore donc il n'est pas commite sur GitHub. Chaque developpeur a son propre .env avec ses identifiants locaux. En production on met les vrais identifiants sans toucher au code.

## 5. Expliquer le role du Repository dans l'architecture.

Le Repository isole l'acces aux donnees du reste du code. Le Service ne sait pas si les donnees viennent de MySQL, d'un fichier ou d'un tableau en memoire. Ca permet de changer de source de donnees sans modifier la logique metier. C'est aussi plus facile a tester.

## 6. Quelle est la difference entre findAll() et findByUserId() ?

findAll() retourne tous les tickets de la base sans filtre. findByUserId() retourne uniquement les tickets crees par un utilisateur specifique, avec une clause WHERE user_id = :user_id. On utilise findByUserId() pour qu'un utilisateur normal ne voie que ses propres tickets.

## 7. Pourquoi utiliser password_hash() et password_verify() ?

password_hash() cree un hash securise du mot de passe avec bcrypt et un sel aleatoire. Comme ca, meme si la base est piratee, les mots de passe sont illisibles. password_verify() compare un mot de passe en clair avec le hash stocke. On ne stocke jamais le mot de passe en clair.

## 8. Comment fonctionne la protection CSRF ?

A chaque session on genere un token aleatoire avec bin2hex(random_bytes(32)). Ce token est mis dans un champ cache de chaque formulaire. Quand le formulaire est soumis, on verifie que le token recu correspond a celui de la session avec hash_equals(). Un site externe ne peut pas deviner le token donc il ne peut pas soumettre le formulaire a la place de l'utilisateur.

## 9. Pourquoi utiliser htmlspecialchars() pour l'affichage ?

Pour empecher les attaques XSS (Cross-Site Scripting). Si un utilisateur met du JavaScript dans le titre d'un ticket (par exemple `<script>alert('hack')</script>`), htmlspecialchars() transforme les caracteres speciaux en entites HTML. Le navigateur affiche le texte au lieu d'executer le script.

## 10. Comment le controle d'acces est-il gere ?

La fonction requireLogin() verifie qu'il y a un utilisateur en session, sinon elle redirige vers le login. Dans le service, canAccess() verifie les droits : un user ne voit que ses tickets, un technicien et un admin voient tout. deleteTicket() verifie que seul un admin peut supprimer. changeStatus() verifie que l'utilisateur a le droit de modifier le ticket.

## 11. Pourquoi session_regenerate_id(true) apres le login ?

Pour empecher le session fixation : si un attaquant connait l'id de session avant le login, il pourrait l'utiliser apres. En regenerant l'id, l'ancien id devient invalide et l'attaquant ne peut plus l'exploiter.

## 12. Quelle est la difference entre les validations cote client et cote serveur ?

La validation cote client (attributs HTML required, maxlength, type="email") est la pour le confort : l'utilisateur voit tout de suite s'il a oublie un champ. Mais elle peut etre contournee en modifiant le HTML. La validation cote serveur (dans le Service et les Entities) est obligatoire car c'est la seule qu'on controle vraiment. Il faut toujours valider des deux cotes.
