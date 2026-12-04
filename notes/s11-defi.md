# Session 11 - Défi

/mes-articles ne montre que mes articles, brouillons compris : oui
Un visiteur qui ouvre /mes-articles arrive sur /connexion : oui
Le cookie remember_web_ apparaît quand la case est cochée : oui
Les deux nouveaux tests passent et php artisan test est vert : oui

Pourquoi partir de $request->user()->posts() plutôt que de Post::where('user_id', $request->user()->id) ?

La relation posts() est déjà liée à l'utilisateur authentifié : elle applique la bonne condition user_id et empêche qu'une donnée envoyée par le client choisisse les articles d'un autre utilisateur.

Pourquoi la case remember ne doit-elle pas être dans le tableau passé à Auth::attempt() ?

Auth::attempt() traite les clés du tableau comme des colonnes à rechercher, sauf le mot de passe. La colonne remember n'existe pas dans users : l'ajouter provoquerait une erreur SQL au lieu de connecter l'utilisateur.
