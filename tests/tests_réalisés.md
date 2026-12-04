DRT-02 Un salarié ne voit que ses propres demandes  
[Objectif] : Vérifier qu'un salarié n'accède pas aux demandes des autres.
[Préparation] : Salarié A (salarie1@test.fr) connecté via token JWT. Les salariés A et B (salarie2@test.fr) ont chacun au moins une demande en base (fixtures chargées via doctrine:fixtures:load --env=test). Départ : endpoint GET /api/absences/me.
[Données-utilisées] : Demandes de test de salarie1@test.fr (2 absences) et salarie2@test.fr (au moins 1 absence), token JWT généré pour salarie1@test.fr.
[Actions] :
1 - GET /api/absences/me avec Authorization: Bearer <token salarie1> et Accept: application/ld+json → consulter la liste de ses propres demandes.

2 - GET /api/absences/{id} où {id} est l'identifiant d'une absence de salarie2@test.fr, avec le même token salarie1 → tenter d'accéder à la demande d'un autre salarié.  
[Résultat-attendu] : 
- Action 1 : HTTP 200, la clé member contient uniquement les demandes de salarié A (nombre = 2), chaque élément a user.email == "salarie1@test.fr".

- Action 2 : accès refusé, code 403 (ou 404 selon la convention retenue — ici 403, ressource existante mais non autorisée).
[Résultat-obtenu] : 
- Action 1 : HTTP 200, member contient 2 éléments, tous avec user.email == "salarie1@test.fr" → conforme.

- Action 2 : HTTP 403, aucun contenu de l'absence de salarié B retourné → conforme.
[Statut] : exécuté, OK (couvert par testEmployeeListsOnlyOwnAbsences et testEmployeeCannotViewAnotherEmployeesAbsence).