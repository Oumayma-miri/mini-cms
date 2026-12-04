# Session 13 - Défi

/api/posts/3 affiche tags avec des noms : oui
/api/posts ne contient aucun body, /api/posts/3 en contient un : oui
Aucune LazyLoadingViolationException : oui

Pourquoi ne pas envoyer body dans la liste, et qui en profite ?

Ne pas envoyer `body` dans la liste réduit la taille de la réponse et accélère son transfert, notamment sur un téléphone. Les clients de l'API et leurs utilisateurs en profitent : ils ne reçoivent le contenu complet que lorsqu'ils ouvrent un article.

Un brouillon renvoie 403. Quel avantage aurait un 404 pour un brouillon ?

Un 404 ne révèle pas qu'un brouillon existe à cet identifiant, alors qu'un 403 confirme son existence. L'application conserve le 403 afin que la même `PostPolicy` applique la même règle à la page web et à l'API.
