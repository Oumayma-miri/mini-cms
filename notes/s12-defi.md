# Session 12 - Défi

1. Pourquoi role n'est-il pas dans #[Fillable], et comment votre contrôleur le modifie-t-il quand même ?

`role` est exclu de `#[Fillable]` pour empêcher qu'une donnée fournie par une requête soit affectée par mass assignment : c'est une donnée sensible qui ne doit pas être définie par l'inscription ni par un tableau de requête libre. Pour changer le rôle, le contrôleur valide qu'il vaut `author` ou `admin`, autorise l'action avec la policy, puis affecte explicitement `$user->role` et appelle `$user->save()`.

2. Pourquoi le callback de Gate::before doit-il renvoyer null, et non false, pour un auteur ?

`false` refuserait définitivement l'autorisation et empêcherait Laravel de consulter le Gate ou la policy concernés, y compris pour des permissions qu'un auteur peut légitimement avoir. `null` signifie que le callback ne tranche pas : Laravel poursuit la vérification normale, ce qui permet notamment à la policy d'interdire à un administrateur de modifier son propre rôle.
