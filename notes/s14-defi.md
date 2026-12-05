# Session 14 - Défi

Connexion enregistre le jeton toute seule : oui
Créer un article répond 201 sans copier le jeton : oui
Le fichier exporté ne contient aucun jeton : oui

Le dépôt est public. Que risquez-vous si le fichier exporté contient un jeton, et comment l’annuler ?

Un jeton publié permettrait à d’autres personnes d’utiliser les routes protégées avec les droits du compte jusqu’à sa révocation. Je peux le révoquer en appelant `/api/logout` avec ce jeton, ou en supprimant son enregistrement dans `personal_access_tokens`.

Pourquoi les écritures de l’API passent-elles par les Form Requests et PostPolicy plutôt que par des règles écrites dans `Api\PostController` ?

Les Form Requests centralisent validation et autorisation d’entrée, tandis que `PostPolicy` garde les décisions d’accès cohérentes entre l’interface web et l’API. Le contrôleur reste concentré sur le traitement de la requête au lieu de dupliquer ces règles.
