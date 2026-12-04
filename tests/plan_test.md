Plan de tests

 

1 Les  cas à tester

| ID     | Page                    |       Situation à vérifier                                |
| -------| ----------------------- | ----------------------------------------------------------|
| USR-01 | Gestion des comptes     | Création d'un compte avec un seul rôle valide             |
| USR-02 | Gestion des comptes     | Création d'un compte avec deux rôles                      |
| USR-03 | Gestion des comptes     | Création d'un compte avec un rôle inconnu                 |
| USR-04 | Gestion des comptes     | Création d'un compte sans email                           |
| USR-05 | Gestion des comptes     | Création d'un compte avec un email mal formé              |
| USR-06 | Gestion des comptes     | Création d'un compte avec un email déjà utilisé           |
| USR-07 | Gestion des comptes     | Le mot de passe est enregistré haché                      |
| USR-08 | Gestion des comptes     | Le mot de passe n'est jamais renvoyé par l'API            |
| USR-09 | Gestion des comptes     | Un salarié tente de créer un compte                       |
| USR-10 | Gestion des comptes     | Un manager tente de changer le rôle d'un compte           |
| USR-11 | Gestion des comptes     | Un RH tente de désactiver un compte                       |
| USR-12 | Gestion des comptes     | L'admin change le rôle d'un compte                        |
| USR-13 | Gestion des comptes     | L'admin désactive un compte                               |
| USR-14 | Gestion des comptes     | Désigner comme manager un compte qui n'est pas manager    |
| USR-15 | Gestion des comptes     | Un utilisateur désigné comme son propre manager           |
| USR-16 | Demandes de tous les salariés | Les RH consultent les données d'un compte désactivé |
| USR-17 | Gestion des comptes     | L'admin tente de se désactiver lui-même                   |
| USR-18 | Gestion des comptes     | L'admin tente de retirer son propre rôle                  |
| AUTH-01| Connexion               | Connexion avec des identifiants valides                   |
| AUTH-02| Connexion               | Connexion d'un compte désactivé                           |
| AUTH-03| Connexion               | Connexion avec un mauvais mot de passe                    |
| AUTH-04| Connexion               | Connexion avec un email inconnu                           |
| AUTH-05| Mes demandes            | Accès à une page protégée sans jeton                      |
| AUTH-06| Mon profil              | Appel avec un jeton expiré                                |
| AUTH-07| Mon profil              | Appel avec un jeton dont la signature est invalide        |
| AUTH-08| Gestion des comptes     | Appel avec un jeton valide sans droit                     |
| DRT-02 | Mes demandes            | Un salarié ne voit que ses propres demandes               |
| DRT-04 | Demandes de l'équipe    | Un manager ne voit que les demandes de son équipe         |
| DRT-05 | Traitement d'une demande| Un manager tente de valider la demande d'une autre équipe |
| DRT-06 | Traitement d'une demande| Un manager tente de valider sa propre demande             |
| DRT-07 | Traitement d'une demande| Un RH tente de valider sa propre demande                  |
| DEM-01 | Dépôt d'une demande     | Demande valide avec commentaire                           |
| DEM-02 | Dépôt d'une demande     | Demande valide sans commentaire                           |
| DEM-03 | Dépôt d'une demande     | Demande avec un champ obligatoire vide                    |
| DEM-04 | Dépôt d'une demande     | Demande d'un seul jour (début = fin)                      |
| DEM-05 | Dépôt d'une demande     | Date de début < la date de fin                            |
| DEM-06 | Dépôt d'une demande     | Date de début déja  passé                                 |
| DEM-08 | Dépôt d'une demande     | Période sans aucun jour ouvré                             |
| DEM-11 | Dépôt d'une demande     | Chevauchement avec une demande PENDING                    |
| DEM-12 | Dépôt d'une demande     | Chevauchement avec une demande APPROVED                   |
| DEM-13 | Dépôt d'une demande     | Même période qu'une demande REJECTED ou CANCELLED         |
| DEM-14 | Dépôt d'une demande     | Demande qui commence le lendemain d'une autre             |
| DEM-16 | Dépôt d'une demande     | Statut et date de création imposés par le serveur         |
| DEM-17 | Modification d'une demande | Le propriétaire modifie sa demande                     |
| DEM-18 | Modification d'une demande | Le manager tente de modifier la demande d'un subordonné|
| STA-03 | Traitement d'une demande | Refuser une demande déjà approuvée                       |
| STA-01 | Traitement d'une demande | Les transitions autorisées                               |
| STA-02 | Traitement d'une demande | Les transitions non prévues                              |
| STA-06 | Traitement d'une demande | Valider deux fois la même demande                        |
| STA-07 | Annulation d'une demande | Le propriétaire annule une demande PENDING               |
| STA-08 | Annulation d'une demande | Le manager tente d'annuler une demande PENDING           |
| STA-11 | Annulation d'une demande | Annuler une demande APPROVED déjà commencée              |
| VAL-01 | Traitement d'une demande | Le manager valide une demande                            |
| VAL-05 | Traitement d'une demande | Solde devenu insuffisant au moment de valider            |
| VAL-08 | Traitement d'une demande | Validation d'une demande dont la date de début est passée|
| HIS-01 | Historique d'une demande | Une décision crée une ligne d'historique complète        |
| HIS-02 | Historique d'une demande | Tentative de modifier ou supprimer l'historique          |
| HIS-03 | Historique d'une demande | Le propriétaire consulte l'historique de sa demande      |
| HIS-04 | Historique d'une demande | Le manager et les RH consultent l'historique             |
| HIS-05 | Historique d'une demande | Un collègue ou un autre manager consulte l'historique    |
| SOL-04 | Soldes de congés         | Un salarié tente de modifier son solde                   |
| SOL-05 | Soldes de congés         | Calcul du solde gérer cotr serveur et non par un acteur  |
| SOL-06 | Soldes de congés         | Les demandes refusées et annulées ne comptent pas        |
| SOL-07 | Dépôt d'une demande      | Demande plus longue que le solde disponible              |
| SOL-08 | Dépôt d'une demande      | Demande égale au solde disponible                        |
| SOL-10 | Annulation d'une demande | Annuler une demande APPROVED recrédite les jours         |
| CAL-03 | Calendrier               | Les RH voient toutes les équipes                         |

Synthèse de l'exécution (3 passages le 2026-12-04, PHP 8.5.12, PHPUnit 13.4.8, commande : php bin/phpunit --testdox ; résultats identiques aux trois passages : 56 tests, 10 réussis, 44 erreurs, 2 échecs)

- Tests PHPUnit exécutés : 56 — réussis : 10 — en erreur : 44 — en échec : 2.
- Réussis (sans base de données) : WorkingDaysCalculatorTest (3), AbsenceServiceTest (4), StringTest (2), StupidTest (1).
- Cause principale des erreurs : la base de test (.env.test : MySQL 127.0.0.1:3306, base absences_tp_test) est inaccessible. Au 1er passage le serveur MySQL était éteint (connexion refusée). Aux 2e et 3e passages un MySQL XAMPP tourne sur le port 3306, mais il refuse le compte de .env.test (« Access denied for user 'root' ») : les identifiants ne correspondent pas à ce serveur. La base attendue est probablement celle de compose.yaml (Docker, non démarré). Rien n'a été modifié dans le projet.
- Effet en cascade : dès qu'un test fonctionnel échoue dans setUp, les suivants de la même classe échouent avec « Booting the kernel before calling createClient() is not supported ».
- 2 échecs réels dans RouteSecurityTest (indépendants de la base) : HTTP 415 au lieu de 401 pour une écriture sans jeton ; HTTP 500 car le template security/login.html.twig est introuvable.
- Les cas du plan sans test automatisé dans tests/ restent « non exécuté ». Les cas couverts par un test fonctionnel sont « Bloqué » tant que la base de test n'est pas disponible.
- Statuts : Réussi 0 — Échoué 1 (AUTH-05) — Bloqué 13 — Non exécuté (aucun test automatisé) : tous les autres cas.

2 Décrire chaque cas
Copiez la fiche ci-dessous neuf fois, une fois par cas. Reprenez son identifiant dans le titre du test Cypress correspondant.

[ID] [Titre du cas]
Objectif : [Ce que vous voulez vérifier]
Préparation : [Compte connecté ou non, données nécessaires, page de départ]
Données utilisées : [Valeurs saisies ou méthode pour les générer]
Actions :
[Première action]
[Action suivante]
Résultat attendu : [Ce qui doit se produire]
Résultat obtenu : [À compléter après le test]
Statut : non exécuté
Choisissez ensuite l’un des statuts suivants :

Réussi : le résultat obtenu correspond au résultat attendu.
Échoué : le résultat obtenu ne correspond pas au résultat attendu.
Bloqué : un problème empêche d’effectuer la vérification.
Non exécuté : le test n’a pas été lancé.

USR-01 Création d'un compte avec un seul rôle valide  
[Objectif] : Vérifier que l'admin peut créer un compte avec un seul rôle valide.  
[Préparation] : Compte admin connecté. L'email du nouveau compte n'existe pas encore. Départ : page Gestion des comptes.  
[Données-utilisées] : Email : usr01.<horodatage>@example.test ; mot de passe : Test!Conges2026 ; rôle : salarié.  
[Actions] :  
Ouvrir le formulaire de création d'un compte.  
Saisir l'email et le mot de passe, puis sélectionner le rôle salarié.  
Valider le formulaire.  
[Résultat-attendu] : Le compte est créé (code 201), un message de confirmation s'affiche et le compte apparaît dans la liste avec le seul rôle salarié.  
[Résultat-obtenu] : Test lié : UserAccountCreationTest::testAdminCanCreateAccount. Test fonctionnel non exécutable : connexion à la base de test impossible (MySQL 127.0.0.1:3306 injoignable au 1er passage, puis « Access denied for user 'root' » après démarrage du MySQL XAMPP local). Aucune assertion n'a pu être évaluée. Les tests suivants de la même classe ont aussi échoué en cascade (LogicException : kernel déjà démarré).  
[Statut] : Bloqué

USR-02 Création d'un compte avec deux rôles  
[Objectif] : Vérifier qu'un compte ne peut pas être créé avec deux rôles.  
[Préparation] : Compte admin connecté. Départ : page Gestion des comptes.  
[Données-utilisées] : Email : usr02.<horodatage>@example.test ; mot de passe : Test!Conges2026 ; rôles : salarié et manager.  
[Actions] :  
Envoyer à l'API une demande de création de compte contenant les deux rôles.  
Recharger la liste des comptes.  
[Résultat-attendu] : La création est refusée (code 422) avec un message indiquant qu'un seul rôle est autorisé. Aucun compte n'est créé.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

USR-03 Création d'un compte avec un rôle inconnu  
[Objectif] : Vérifier qu'un rôle inexistant est refusé.  
[Préparation] : Compte admin connecté. Départ : page Gestion des comptes.  
[Données-utilisées] : Email : usr03.<horodatage>@example.test ; mot de passe : Test!Conges2026 ; rôle : ROLE_INCONNU.  
[Actions] :  
Envoyer à l'API une demande de création de compte avec le rôle inconnu.  
Recharger la liste des comptes.  
[Résultat-attendu] : La création est refusée (code 422) avec un message signalant un rôle invalide. Aucun compte n'est créé.  
[Résultat-obtenu] : Test lié : UserAccountCreationTest::testUnknownRoleReturns422. Test fonctionnel non exécutable : connexion à la base de test impossible (MySQL 127.0.0.1:3306 injoignable au 1er passage, puis « Access denied for user 'root' » après démarrage du MySQL XAMPP local). Aucune assertion n'a pu être évaluée. Les tests suivants de la même classe ont aussi échoué en cascade (LogicException : kernel déjà démarré).  
[Statut] : Bloqué

USR-04 Création d'un compte sans email  
[Objectif] : Vérifier que l'email est obligatoire.  
[Préparation] : Compte admin connecté. Départ : page Gestion des comptes.  
[Données-utilisées] : Email : vide ; mot de passe : Test!Conges2026 ; rôle : salarié.  
[Actions] :  
Ouvrir le formulaire de création d'un compte.  
Laisser le champ email vide et remplir les autres champs.  
Valider le formulaire.  
[Résultat-attendu] : La création est refusée et un message indique que l'email est obligatoire. Aucun compte n'est créé.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

USR-05 Création d'un compte avec un email mal formé  
[Objectif] : Vérifier que le format de l'email est contrôlé.  
[Préparation] : Compte admin connecté. Départ : page Gestion des comptes.  
[Données-utilisées] : Email : jean.dupont.example.test (sans @) ; mot de passe : Test!Conges2026 ; rôle : salarié.  
[Actions] :  
Ouvrir le formulaire de création d'un compte.  
Saisir l'email mal formé et remplir les autres champs.  
Valider le formulaire.  
[Résultat-attendu] : La création est refusée et un message indique que l'email est invalide. Aucun compte n'est créé.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

USR-06 Création d'un compte avec un email déjà utilisé  
[Objectif] : Vérifier que deux comptes ne peuvent pas avoir le même email.  
[Préparation] : Compte admin connecté. Le compte salarie.a@example.test existe déjà. Départ : page Gestion des comptes.  
[Données-utilisées] : Email : salarie.a@example.test ; mot de passe : Test!Conges2026 ; rôle : salarié.  
[Actions] :  
Ouvrir le formulaire de création d'un compte.  
Saisir l'email déjà utilisé et remplir les autres champs.  
Valider le formulaire.  
[Résultat-attendu] : La création est refusée (code 422) avec un message indiquant que l'email est déjà utilisé. Un seul compte porte cet email.  
[Résultat-obtenu] : Test lié : UserAccountCreationTest::testDuplicateEmailReturns422. Test fonctionnel non exécutable : connexion à la base de test impossible (MySQL 127.0.0.1:3306 injoignable au 1er passage, puis « Access denied for user 'root' » après démarrage du MySQL XAMPP local). Aucune assertion n'a pu être évaluée. Les tests suivants de la même classe ont aussi échoué en cascade (LogicException : kernel déjà démarré).  
[Statut] : Bloqué

USR-07 Le mot de passe est enregistré haché  
[Objectif] : Vérifier que le mot de passe n'est jamais stocké en clair.  
[Préparation] : Compte admin connecté, accès en lecture à la base de test. Départ : page Gestion des comptes.  
[Données-utilisées] : Email : usr07.<horodatage>@example.test ; mot de passe : Test!Conges2026 ; rôle : salarié.  
[Actions] :  
Créer le compte avec ces valeurs.  
Lire la ligne correspondante dans la table des utilisateurs.  
Se connecter avec le nouveau compte.  
[Résultat-attendu] : La valeur enregistrée est un hachage différent de Test!Conges2026, et la connexion avec ce mot de passe réussit.  
[Résultat-obtenu] : Test lié : UserAccountCreationTest::testPasswordIsHashedInDatabase. Test fonctionnel non exécutable : connexion à la base de test impossible (MySQL 127.0.0.1:3306 injoignable au 1er passage, puis « Access denied for user 'root' » après démarrage du MySQL XAMPP local). Aucune assertion n'a pu être évaluée. Les tests suivants de la même classe ont aussi échoué en cascade (LogicException : kernel déjà démarré).  
[Statut] : Bloqué

USR-08 Le mot de passe n'est jamais renvoyé par l'API  
[Objectif] : Vérifier qu'aucune réponse de l'API n'expose le mot de passe ou son hachage.  
[Préparation] : Compte admin connecté. Départ : page Gestion des comptes.  
[Données-utilisées] : Email : usr08.<horodatage>@example.test ; mot de passe : Test!Conges2026 ; rôle : salarié.  
[Actions] :  
Créer le compte et intercepter la réponse de l'API.  
Consulter la liste des comptes puis le détail du compte créé, en interceptant les réponses.  
Modifier le compte et intercepter la réponse.  
[Résultat-attendu] : Aucune réponse ne contient de champ mot de passe, ni le mot de passe en clair, ni son hachage.  
[Résultat-obtenu] : Test lié : UserAccountCreationTest::testResponseNeverExposesThePassword. Test fonctionnel non exécutable : connexion à la base de test impossible (MySQL 127.0.0.1:3306 injoignable au 1er passage, puis « Access denied for user 'root' » après démarrage du MySQL XAMPP local). Aucune assertion n'a pu être évaluée. Les tests suivants de la même classe ont aussi échoué en cascade (LogicException : kernel déjà démarré).  
[Statut] : Bloqué

USR-09 Un salarié tente de créer un compte  
[Objectif] : Vérifier qu'un salarié n'a pas le droit de créer un compte.  
[Préparation] : Compte salarié connecté. Départ : page d'accueil de l'application.  
[Données-utilisées] : Email : usr09.<horodatage>@example.test ; mot de passe : Test!Conges2026 ; rôle : salarié.  
[Actions] :  
Tenter d'accéder à la page Gestion des comptes par son adresse.  
Envoyer à l'API une demande de création de compte avec le jeton du salarié.  
[Résultat-attendu] : L'accès à la page est refusé, l'API répond avec le code 403 et aucun compte n'est créé.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

USR-10 Un manager tente de changer le rôle d'un compte  
[Objectif] : Vérifier qu'un manager n'a pas le droit de modifier un rôle.  
[Préparation] : Compte manager connecté. Le compte cible a le rôle salarié. Départ : page d'accueil de l'application.  
[Données-utilisées] : Compte cible : salarie.a@example.test ; nouveau rôle demandé : RH.  
[Actions] :  
Tenter d'accéder à la page Gestion des comptes par son adresse.  
Envoyer à l'API une demande de changement de rôle avec le jeton du manager.  
Vérifier le rôle du compte cible.  
[Résultat-attendu] : L'accès est refusé (code 403) et le compte cible conserve le rôle salarié.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

USR-11 Un RH tente de désactiver un compte  
[Objectif] : Vérifier qu'un RH n'a pas le droit de désactiver un compte.  
[Préparation] : Compte RH connecté. Le compte cible est actif. Départ : page d'accueil de l'application.  
[Données-utilisées] : Compte cible : salarie.a@example.test.  
[Actions] :  
Tenter d'accéder à la page Gestion des comptes par son adresse.  
Envoyer à l'API une demande de désactivation avec le jeton du RH.  
Se connecter avec le compte cible.  
[Résultat-attendu] : L'API répond avec le code 403, le compte reste actif et peut toujours se connecter.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

USR-12 L'admin change le rôle d'un compte  
[Objectif] : Vérifier que l'admin peut modifier le rôle d'un compte.  
[Préparation] : Compte admin connecté. Un compte actif avec le rôle salarié a été créé pour ce test. Départ : page Gestion des comptes.  
[Données-utilisées] : Compte cible : usr12.<horodatage>@example.test ; nouveau rôle : manager.  
[Actions] :  
Rechercher le compte cible dans la liste.  
Remplacer son rôle par manager et enregistrer.  
Recharger la page.  
[Résultat-attendu] : La modification est confirmée et le compte a uniquement le rôle manager après rechargement.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

USR-13 L'admin désactive un compte  
[Objectif] : Vérifier que l'admin peut désactiver un compte et que celui-ci ne peut plus se connecter.  
[Préparation] : Compte admin connecté. Un compte actif a été créé pour ce test. Départ : page Gestion des comptes.  
[Données-utilisées] : Compte cible : usr13.<horodatage>@example.test ; mot de passe : Test!Conges2026.  
[Actions] :  
Désactiver le compte cible et confirmer.  
Vérifier son état dans la liste.  
Se déconnecter, puis tenter de se connecter avec le compte cible.  
[Résultat-attendu] : Le compte apparaît comme désactivé, sa connexion est refusée et ses données sont conservées.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

USR-14 Désigner comme manager un compte qui n'est pas manager  
[Objectif] : Vérifier que seul un compte avec le rôle manager peut être désigné comme manager.  
[Préparation] : Compte admin connecté. Deux comptes salariés existent. Départ : page Gestion des comptes.  
[Données-utilisées] : Compte à rattacher : salarie.a@example.test ; manager désigné : salarie.b@example.test.  
[Actions] :  
Ouvrir le compte à rattacher.  
Envoyer le rattachement au compte salarié comme manager.  
Recharger le compte.  
[Résultat-attendu] : Le rattachement est refusé (code 422) avec un message explicite. L'ancien manager est conservé.  
[Résultat-obtenu] : Test lié : UserAccountCreationTest::testManagerMustHaveManagerRole. Test fonctionnel non exécutable : connexion à la base de test impossible (MySQL 127.0.0.1:3306 injoignable au 1er passage, puis « Access denied for user 'root' » après démarrage du MySQL XAMPP local). Aucune assertion n'a pu être évaluée. Les tests suivants de la même classe ont aussi échoué en cascade (LogicException : kernel déjà démarré).  
[Statut] : Bloqué

USR-15 Un utilisateur désigné comme son propre manager  
[Objectif] : Vérifier qu'un utilisateur ne peut pas être son propre manager.  
[Préparation] : Compte admin connecté. Un compte avec le rôle manager existe. Départ : page Gestion des comptes.  
[Données-utilisées] : Compte à rattacher et manager désigné : manager.a@example.test.  
[Actions] :  
Ouvrir le compte du manager.  
Envoyer son propre compte comme manager.  
Recharger le compte.  
[Résultat-attendu] : Le rattachement est refusé (code 422) avec un message explicite. Le rattachement précédent est inchangé.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

USR-16 Les RH consultent les données d'un compte désactivé  
[Objectif] : Vérifier que l'historique d'un compte désactivé reste consultable par les RH.  
[Préparation] : Compte RH connecté. Un compte désactivé possède au moins une demande de congé. Départ : page Demandes de tous les salariés.  
[Données-utilisées] : Compte désactivé : ancien.salarie@example.test, avec une demande APPROVED.  
[Actions] :  
Rechercher les demandes du compte désactivé.  
Ouvrir le détail d'une demande.  
[Résultat-attendu] : Les données et les demandes du compte désactivé sont visibles et complètes.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

USR-17 L'admin tente de se désactiver lui-même  
[Objectif] : Vérifier que l'admin ne peut pas désactiver son propre compte.  
[Préparation] : Compte admin connecté. Départ : page Gestion des comptes.  
[Données-utilisées] : Compte cible : admin@example.test (compte connecté).  
[Actions] :  
Tenter de désactiver son propre compte depuis la liste.  
Envoyer la même demande directement à l'API.  
Se déconnecter puis se reconnecter.  
[Résultat-attendu] : L'action est refusée (code 403 ou 422), le compte admin reste actif et peut se reconnecter.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

USR-18 L'admin tente de retirer son propre rôle  
[Objectif] : Vérifier que l'admin ne peut pas perdre son rôle par sa propre action.  
[Préparation] : Compte admin connecté. Départ : page Gestion des comptes.  
[Données-utilisées] : Compte cible : admin@example.test ; nouveau rôle demandé : salarié.  
[Actions] :  
Tenter de remplacer son propre rôle par salarié.  
Envoyer la même demande directement à l'API.  
Recharger la page.  
[Résultat-attendu] : La modification est refusée (code 403 ou 422) et le compte conserve le rôle admin.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

AUTH-01 Connexion avec des identifiants valides  
[Objectif] : Vérifier qu'un utilisateur actif peut se connecter.  
[Préparation] : Aucun compte connecté. Le compte salarie.a@example.test est actif. Départ : page Connexion.  
[Données-utilisées] : Email : salarie.a@example.test ; mot de passe : Test!Conges2026.  
[Actions] :  
Saisir l'email et le mot de passe.  
Cliquer sur le bouton de connexion.  
[Résultat-attendu] : La connexion réussit (code 200), un jeton est délivré et l'utilisateur arrive sur son espace.  
[Résultat-obtenu] : Test lié : UserAccountCreationTest::testCreatedAccountCanLogIn (connexion d'un compte venant d'être créé). Test fonctionnel non exécutable : connexion à la base de test impossible (MySQL 127.0.0.1:3306 injoignable au 1er passage, puis « Access denied for user 'root' » après démarrage du MySQL XAMPP local). Aucune assertion n'a pu être évaluée. Les tests suivants de la même classe ont aussi échoué en cascade (LogicException : kernel déjà démarré).  
[Statut] : Bloqué

AUTH-02 Connexion d'un compte désactivé  
[Objectif] : Vérifier qu'un compte désactivé ne peut pas se connecter.  
[Préparation] : Aucun compte connecté. Un compte désactivé existe. Départ : page Connexion.  
[Données-utilisées] : Email : ancien.salarie@example.test ; mot de passe correct : Test!Conges2026.  
[Actions] :  
Saisir l'email et le mot de passe.  
Cliquer sur le bouton de connexion.  
[Résultat-attendu] : La connexion est refusée (code 401), aucun jeton n'est délivré et un message d'erreur s'affiche.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

AUTH-03 Connexion avec un mauvais mot de passe  
[Objectif] : Vérifier qu'un mot de passe erroné est refusé.  
[Préparation] : Aucun compte connecté. Le compte salarie.a@example.test est actif. Départ : page Connexion.  
[Données-utilisées] : Email : salarie.a@example.test ; mot de passe : MauvaisMotDePasse!1.  
[Actions] :  
Saisir l'email et le mauvais mot de passe.  
Cliquer sur le bouton de connexion.  
[Résultat-attendu] : La connexion est refusée (code 401) avec un message générique, sans jeton délivré.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

AUTH-04 Connexion avec un email inconnu  
[Objectif] : Vérifier qu'un email inconnu est refusé sans révéler si le compte existe.  
[Préparation] : Aucun compte connecté. L'email utilisé n'existe pas en base. Départ : page Connexion.  
[Données-utilisées] : Email : inconnu.<horodatage>@example.test ; mot de passe : Test!Conges2026.  
[Actions] :  
Saisir l'email inconnu et le mot de passe.  
Cliquer sur le bouton de connexion.  
[Résultat-attendu] : La connexion est refusée (code 401) avec le même message que pour un mauvais mot de passe.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

AUTH-05 Accès à une page protégée sans jeton  
[Objectif] : Vérifier qu'une page protégée est inaccessible sans authentification.  
[Préparation] : Aucun compte connecté, aucun jeton enregistré dans le navigateur. Départ : adresse de la page Mes demandes.  
[Données-utilisées] : Aucune.  
[Actions] :  
Ouvrir directement la page Mes demandes.  
Appeler l'API des demandes sans en-tête Authorization.  
[Résultat-attendu] : L'utilisateur est redirigé vers la page Connexion, l'API répond avec le code 401 et aucune donnée n'est affichée.  
[Résultat-obtenu] : Tests liés : RouteSecurityTest::testApiMutationRequiresAuthentication (exécuté) et AbsenceControllerTest::testAnonymousUserGets401 / AbsenceTypeApiTest::testAnonymousGets401 (bloqués : base de test injoignable). Résultat observé pour RouteSecurityTest : une requête d'écriture sans jeton renvoie HTTP 415 (« content-type application/x-www-form-urlencoded is not supported ») au lieu du 401 attendu — le contrôle du type de contenu passe avant l'authentification, ou le test envoie un mauvais Content-Type. RouteSecurityTest::testLoginPageIsPublicAndLogoutRequiresAnAuthenticatedSession échoue aussi : HTTP 500, template security/login.html.twig introuvable (aucun fichier dans templates/). La redirection vers la page Connexion n'est pas vérifiable (pas de front dans ce dépôt).  
[Statut] : Échoué

AUTH-06 Appel avec un jeton expiré  
[Objectif] : Vérifier qu'un jeton expiré n'est plus accepté.  
[Préparation] : Compte salarié existant. Un jeton expiré est disponible. Départ : page Mon profil.  
[Données-utilisées] : Jeton généré pour salarie.a@example.test avec une durée de vie d'une seconde, utilisé après deux secondes.  
[Actions] :  
Placer le jeton expiré dans le navigateur.  
Ouvrir la page Mon profil.  
[Résultat-attendu] : L'API répond avec le code 401, aucune donnée du profil n'est affichée et l'utilisateur est renvoyé vers la page Connexion.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

AUTH-07 Appel avec un jeton dont la signature est invalide  
[Objectif] : Vérifier qu'un jeton falsifié est rejeté.  
[Préparation] : Compte salarié existant avec un jeton valide récupéré par connexion. Départ : page Mon profil.  
[Données-utilisées] : Jeton valide dont plusieurs caractères au milieu de la signature (troisième partie) sont remplacés.  
[Actions] :  
Se connecter et récupérer le jeton.  
Modifier la signature et remplacer le jeton dans le navigateur.  
Ouvrir la page Mon profil.  
[Résultat-attendu] : L'API répond avec le code 401 et aucune donnée du profil n'est affichée.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

AUTH-08 Appel avec un jeton valide sans droit  
[Objectif] : Vérifier qu'être authentifié ne suffit pas pour accéder à une ressource réservée.  
[Préparation] : Compte salarié connecté. Départ : page d'accueil de l'application.  
[Données-utilisées] : Jeton valide de salarie.a@example.test.  
[Actions] :  
Appeler l'API de gestion des comptes avec ce jeton.  
Tenter d'ouvrir la page Gestion des comptes.  
[Résultat-attendu] : L'API répond avec le code 403, aucune donnée de compte n'est affichée et la session reste ouverte.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

DRT-02 Un salarié ne voit que ses propres demandes  
[Objectif] : Vérifier qu'un salarié n'accède pas aux demandes des autres.
[Préparation] : Salarié A connecté. Les salariés A et B ont chacun au moins une demande. Départ : page Mes demandes.
[Données-utilisées] : Demandes de test de salarie.a@example.test et salarie.b@example.test.
[Actions] :
Consulter la liste des demandes.
Appeler directement l'API avec l'identifiant d'une demande du salarié B.  
[Résultat-attendu] : La liste ne contient que les demandes du salarié A. L'accès à la demande du salarié B est refusé (code 403 ou 404).
[Résultat-obtenu] : Tests liés : AbsenceControllerTest::testEmployeeListsOnlyOwnAbsences et testEmployeeCannotViewAnotherEmployeesAbsence. Test fonctionnel non exécutable : connexion à la base de test impossible (MySQL 127.0.0.1:3306 injoignable au 1er passage, puis « Access denied for user 'root' » après démarrage du MySQL XAMPP local). Aucune assertion n'a pu être évaluée. Les tests suivants de la même classe ont aussi échoué en cascade (LogicException : kernel déjà démarré).
[Statut] : Bloqué

DRT-04 Un manager ne voit que les demandes de son équipe  
[Objectif] : Vérifier que le manager est limité aux demandes de son équipe.  
[Préparation] : Manager A connecté. Les équipes A et B ont chacune au moins une demande. Départ : page Demandes de l'équipe.  
[Données-utilisées] : Salarié A rattaché au manager A ; salarié B rattaché au manager B.  
[Actions] :  
Consulter la liste des demandes de l'équipe.  
Appeler directement l'API avec l'identifiant d'une demande de l'équipe B.  
[Résultat-attendu] : Seules les demandes de l'équipe A sont listées. L'accès à la demande de l'équipe B est refusé (code 403 ou 404).  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

DRT-05 Un manager tente de valider la demande d'une autre équipe  
[Objectif] : Vérifier qu'un manager ne peut pas décider pour une autre équipe.  
[Préparation] : Manager A connecté. Une demande PENDING existe dans l'équipe B. Départ : page Traitement d'une demande.  
[Données-utilisées] : Identifiant de la demande PENDING du salarié B.  
[Actions] :  
Envoyer à l'API la validation de cette demande avec le jeton du manager A.  
Vérifier le statut et l'historique de la demande.  
[Résultat-attendu] : La validation est refusée (code 403 ou 404). La demande reste PENDING, sans ligne d'historique de décision ni changement de solde.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

DRT-06 Un manager tente de valider sa propre demande  
[Objectif] : Vérifier qu'un manager ne peut pas s'auto-valider.  
[Préparation] : Manager A connecté avec une demande PENDING à son nom. Départ : page Traitement d'une demande.  
[Données-utilisées] : Identifiant de la demande du manager A.  
[Actions] :  
Ouvrir sa propre demande.  
Envoyer la validation directement à l'API.  
Vérifier le statut et le solde.  
[Résultat-attendu] : La validation est refusée (code 403). La demande reste PENDING et le solde ne change pas.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

DRT-07 Un RH tente de valider sa propre demande  
[Objectif] : Vérifier qu'un RH ne peut pas s'auto-valider.  
[Préparation] : Compte RH connecté avec une demande PENDING à son nom. Départ : page Traitement d'une demande.  
[Données-utilisées] : Identifiant de la demande du RH.  
[Actions] :  
Ouvrir sa propre demande.  
Envoyer la validation directement à l'API.  
Vérifier le statut et le solde.  
[Résultat-attendu] : La validation est refusée (code 403). La demande reste PENDING et le solde ne change pas.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

DEM-01 Demande valide avec commentaire  
[Objectif] : Vérifier le dépôt d'une demande valide accompagnée d'un commentaire.  
[Préparation] : Salarié connecté, solde d'au moins 5 jours, aucune demande sur la période. Départ : page Dépôt d'une demande.  
[Données-utilisées] : Début : un lundi au moins 14 jours après le test ; fin : le vendredi suivant ; semaine sans jour férié ; commentaire : « Vacances en famille ».  
[Actions] :  
Saisir la date de début et la date de fin.  
Saisir le commentaire.  
Envoyer la demande.  
[Résultat-attendu] : La demande est créée (code 201) avec le statut PENDING, les bonnes dates et le commentaire. Elle apparaît dans Mes demandes.  
[Résultat-obtenu] : Tests liés : AbsenceControllerTest::testEmployeeCreatesValidAbsence (bloqué : base injoignable) ; AbsenceServiceTest::testCreateValidRequestReturnsPendingAbsence (service isolé, réussi : demande valide → statut PENDING). Le comportement HTTP (code 201, apparition dans Mes demandes) n'a pas pu être vérifié.  
[Statut] : Bloqué

DEM-02 Demande valide sans commentaire  
[Objectif] : Vérifier que le commentaire est facultatif.  
[Préparation] : Salarié connecté, solde suffisant, aucune demande sur la période. Départ : page Dépôt d'une demande.  
[Données-utilisées] : Début : un lundi au moins 14 jours après le test ; fin : le mardi suivant ; semaine sans jour férié ; commentaire : vide.  
[Actions] :  
Saisir la date de début et la date de fin.  
Laisser le commentaire vide.  
Envoyer la demande.  
[Résultat-attendu] : La demande est créée (code 201) avec le statut PENDING et sans commentaire.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

DEM-03 Demande avec un champ obligatoire vide  
[Objectif] : Vérifier que les champs obligatoires sont contrôlés.  
[Préparation] : Salarié connecté. Départ : page Dépôt d'une demande.  
[Données-utilisées] : Deux essais : date de début vide, puis date de fin vide ; l'autre date est un jour ouvré futur.  
[Actions] :  
Remplir le formulaire sans date de début et l'envoyer.  
Remplir le formulaire sans date de fin et l'envoyer.  
Consulter Mes demandes.  
[Résultat-attendu] : Chaque envoi est refusé avec un message sur le champ manquant. Aucune demande n'est créée.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

DEM-04 Demande d'un seul jour (début = fin)  
[Objectif] : Vérifier qu'une demande d'une seule journée est acceptée.  
[Préparation] : Salarié connecté, solde d'au moins 1 jour, aucune demande à cette date. Départ : page Dépôt d'une demande.  
[Données-utilisées] : Début et fin : un même mardi non férié, au moins 14 jours après le test.  
[Actions] :  
Saisir la même date en début et en fin.  
Envoyer la demande.  
Consulter le détail de la demande.  
[Résultat-attendu] : La demande est créée avec le statut PENDING et compte 1 jour ouvré.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

DEM-05 Date de début < la date de fin  
[Objectif] : Vérifier qu'une demande dont la date de début précède la date de fin est acceptée.  
[Préparation] : Salarié connecté, solde d'au moins 3 jours, aucune demande sur la période. Départ : page Dépôt d'une demande.  
[Données-utilisées] : Début : un lundi au moins 14 jours après le test ; fin : le mercredi de la même semaine, sans jour férié.  
[Actions] :  
Saisir la date de début puis une date de fin postérieure.  
Envoyer la demande.  
Consulter le détail de la demande.  
[Résultat-attendu] : La demande est créée avec le statut PENDING et compte 3 jours ouvrés.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

DEM-06 Date de début déjà passée  
[Objectif] : Vérifier qu'une demande ne peut pas commencer dans le passé.  
[Préparation] : Salarié connecté, solde suffisant. Départ : page Dépôt d'une demande.  
[Données-utilisées] : Début : sept jours avant la date du test ; fin : sept jours après la date du test.  
[Actions] :  
Saisir ces deux dates.  
Envoyer la demande.  
Consulter Mes demandes.  
[Résultat-attendu] : La demande est refusée (code 422) avec un message sur la date de début. Aucune demande n'est créée.  
[Résultat-obtenu] : Tests liés : AbsenceControllerTest::testPastStartDateReturns422 (bloqué : base injoignable) ; AbsenceServiceTest::testCreateWithPastStartDateThrowsException (service isolé, réussi : exception levée pour une date de début passée). Le code HTTP 422 n'a pas pu être vérifié.  
[Statut] : Bloqué

DEM-08 Période sans aucun jour ouvré  
[Objectif] : Vérifier qu'une demande ne couvrant aucun jour ouvré est refusée.  
[Préparation] : Salarié connecté. Départ : page Dépôt d'une demande.  
[Données-utilisées] : Début : un samedi au moins 14 jours après le test ; fin : le dimanche suivant.  
[Actions] :  
Saisir le samedi en début et le dimanche en fin.  
Envoyer la demande.  
Consulter Mes demandes.  
[Résultat-attendu] : La demande est refusée (code 422) avec un message indiquant qu'aucun jour ouvré n'est couvert. Aucune demande n'est créée.  
[Résultat-obtenu] : Test lié : AbsenceControllerTest::testWeekendOnlyReturns422. Test fonctionnel non exécutable : connexion à la base de test impossible (MySQL 127.0.0.1:3306 injoignable au 1er passage, puis « Access denied for user 'root' » après démarrage du MySQL XAMPP local). Aucune assertion n'a pu être évaluée. Les tests suivants de la même classe ont aussi échoué en cascade (LogicException : kernel déjà démarré). Le calcul des jours ouvrés (WorkingDaysCalculatorTest::testWeekendOnlyreturnsZero) est réussi : un week-end donne 0 jour ouvré.  
[Statut] : Bloqué

DEM-11 Chevauchement avec une demande PENDING  
[Objectif] : Vérifier qu'une demande ne peut pas chevaucher une demande en attente.  
[Préparation] : Salarié connecté avec une demande PENDING du lundi au mercredi d'une semaine future. Départ : page Dépôt d'une demande.  
[Données-utilisées] : Nouvelle demande du mercredi au vendredi de la même semaine.  
[Actions] :  
Saisir la période qui chevauche la demande existante.  
Envoyer la demande.  
Consulter Mes demandes.  
[Résultat-attendu] : La nouvelle demande est refusée (code 422) avec un message de chevauchement. La demande existante est inchangée.  
[Résultat-obtenu] : Tests liés : AbsenceControllerTest::testOverlapWithPendingAbsenceReturns409 (bloqué : base injoignable) ; AbsenceServiceTest::testCreateWithOverlapThrowsException (service isolé, réussi : exception levée en cas de chevauchement). Attention : le test fonctionnel attend le code 409 alors que la fiche prévoit 422 — écart à trancher.  
[Statut] : Bloqué

DEM-12 Chevauchement avec une demande APPROVED  
[Objectif] : Vérifier qu'une demande ne peut pas chevaucher une demande approuvée.  
[Préparation] : Salarié connecté avec une demande APPROVED du lundi au mercredi d'une semaine future. Départ : page Dépôt d'une demande.  
[Données-utilisées] : Nouvelle demande du mercredi au vendredi de la même semaine.  
[Actions] :  
Saisir la période qui chevauche la demande approuvée.  
Envoyer la demande.  
Vérifier Mes demandes et le solde.  
[Résultat-attendu] : La nouvelle demande est refusée (code 422) avec un message de chevauchement. La demande approuvée et le solde sont inchangés.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

DEM-13 Même période qu'une demande REJECTED ou CANCELLED  
[Objectif] : Vérifier qu'une demande refusée ou annulée ne bloque pas la période.  
[Préparation] : Salarié connecté, solde suffisant, avec une demande REJECTED et une demande CANCELLED sur deux semaines futures différentes. Départ : page Dépôt d'une demande.  
[Données-utilisées] : Deux nouvelles demandes reprenant exactement les dates de chacune des demandes existantes.  
[Actions] :  
Déposer une demande sur la période de la demande REJECTED.  
Déposer une demande sur la période de la demande CANCELLED.  
Consulter Mes demandes.  
[Résultat-attendu] : Les deux nouvelles demandes sont créées avec le statut PENDING. Les anciennes conservent leur statut.  
[Résultat-obtenu] : Test lié : AbsenceControllerTest::testSamePeriodAsRejectedAbsenceIsAllowed (couvre uniquement REJECTED, pas CANCELLED). Test fonctionnel non exécutable : connexion à la base de test impossible (MySQL 127.0.0.1:3306 injoignable au 1er passage, puis « Access denied for user 'root' » après démarrage du MySQL XAMPP local). Aucune assertion n'a pu être évaluée. Les tests suivants de la même classe ont aussi échoué en cascade (LogicException : kernel déjà démarré).  
[Statut] : Bloqué

DEM-14 Demande qui commence le lendemain d'une autre  
[Objectif] : Vérifier que deux demandes consécutives ne sont pas considérées comme un chevauchement.  
[Préparation] : Salarié connecté, solde suffisant, avec une demande APPROVED du lundi au mardi d'une semaine future. Départ : page Dépôt d'une demande.  
[Données-utilisées] : Nouvelle demande du mercredi au jeudi de la même semaine, sans jour férié.  
[Actions] :  
Saisir la période commençant le lendemain de la fin de la demande existante.  
Envoyer la demande.  
Consulter Mes demandes.  
[Résultat-attendu] : La nouvelle demande est créée avec le statut PENDING.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

DEM-16 Statut et date de création imposés par le serveur  
[Objectif] : Vérifier que le client ne peut choisir ni le statut ni la date de création.  
[Préparation] : Salarié connecté, solde suffisant. Départ : page Dépôt d'une demande.  
[Données-utilisées] : Période future valide, avec en plus dans la requête : statut APPROVED et date de création 2000-01-01.  
[Actions] :  
Envoyer à l'API une demande contenant ces deux valeurs forcées.  
Lire la demande enregistrée.  
[Résultat-attendu] : La demande enregistrée a le statut PENDING et la date de création du serveur (ou la requête est refusée sans rien créer).  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

DEM-17 Le propriétaire modifie sa demande  
[Objectif] : Vérifier que le propriétaire peut modifier sa demande en attente.  
[Préparation] : Salarié connecté avec une demande PENDING future et un solde suffisant. Départ : page Modification d'une demande.  
[Données-utilisées] : Nouvelle date de fin : le jour ouvré suivant ; nouveau commentaire : « Dates mises à jour ».  
[Actions] :  
Ouvrir la demande en modification.  
Changer la date de fin et le commentaire.  
Enregistrer puis recharger la page.  
[Résultat-attendu] : Les nouvelles valeurs sont enregistrées, la durée est recalculée et le statut reste PENDING.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

DEM-18 Le manager tente de modifier la demande d'un subordonné  
[Objectif] : Vérifier que seul le propriétaire peut modifier une demande.  
[Préparation] : Manager A connecté. Un salarié de son équipe a une demande PENDING. Départ : page Modification d'une demande.  
[Données-utilisées] : Identifiant de la demande ; nouveau commentaire : « Modifié par le manager ».  
[Actions] :  
Envoyer à l'API la modification avec le jeton du manager.  
Relire la demande.  
[Résultat-attendu] : La modification est refusée (code 403) et la demande est inchangée.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

STA-03 Refuser une demande déjà approuvée  
[Objectif] : Vérifier qu'une demande approuvée ne peut plus être refusée.  
[Préparation] : Manager connecté. Une demande APPROVED existe dans son équipe. Départ : page Traitement d'une demande.  
[Données-utilisées] : Identifiant de la demande APPROVED.  
[Actions] :  
Ouvrir la demande approuvée.  
Envoyer le refus directement à l'API.  
Vérifier le statut, le solde et l'historique.  
[Résultat-attendu] : Le refus est rejeté (code 422). La demande reste APPROVED, sans changement de solde ni nouvelle ligne d'historique.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

STA-01 Les transitions autorisées  
[Objectif] : Vérifier que chaque transition prévue fonctionne.  
[Préparation] : Quatre demandes futures dans l'équipe : trois PENDING et une APPROVED. Comptes manager et salarié disponibles. Départ : page Traitement d'une demande.  
[Données-utilisées] : PENDING vers APPROVED et PENDING vers REJECTED par le manager ; PENDING vers CANCELLED et APPROVED vers CANCELLED par le propriétaire.  
[Actions] :  
Avec le manager, valider la première demande et refuser la deuxième.  
Avec le propriétaire, annuler la troisième demande (PENDING).  
Avec le propriétaire, annuler la quatrième demande (APPROVED, non commencée).  
[Résultat-attendu] : Les quatre transitions réussissent, chaque demande a le statut attendu et une ligne d'historique est ajoutée à chaque changement.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

STA-02 Les transitions non prévues  
[Objectif] : Vérifier que les transitions non prévues sont refusées.  
[Préparation] : Une demande REJECTED, une CANCELLED et une APPROVED existent. Comptes manager et propriétaire disponibles. Départ : page Traitement d'une demande.  
[Données-utilisées] : REJECTED vers APPROVED ou CANCELLED ; CANCELLED vers APPROVED ou REJECTED ; APPROVED vers REJECTED ou PENDING.  
[Actions] :  
Pour chaque transition, envoyer la demande à l'API avec le compte concerné.  
Après chaque essai, relire le statut et l'historique.  
[Résultat-attendu] : Chaque transition est refusée (code 4xx), les statuts, les soldes et l'historique restent inchangés.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

STA-06 Valider deux fois la même demande  
[Objectif] : Vérifier qu'une double validation n'a pas de double effet.  
[Préparation] : Manager connecté, une demande PENDING dans son équipe, solde initial noté. Départ : page Traitement d'une demande.  
[Données-utilisées] : Identifiant de la demande ; deux requêtes de validation identiques.  
[Actions] :  
Valider la demande.  
Envoyer une seconde fois la même validation à l'API.  
Vérifier le solde et l'historique.  
[Résultat-attendu] : La première validation réussit, la seconde est refusée. Le solde n'est débité qu'une fois et une seule ligne d'historique de validation existe.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

STA-07 Le propriétaire annule une demande PENDING  
[Objectif] : Vérifier que le propriétaire peut annuler sa demande en attente.  
[Préparation] : Salarié connecté avec une demande PENDING future. Départ : page Annulation d'une demande.  
[Données-utilisées] : Identifiant de la demande PENDING.  
[Actions] :  
Ouvrir la demande.  
Cliquer sur annuler et confirmer.  
Consulter Mes demandes et l'historique.  
[Résultat-attendu] : La demande passe à CANCELLED et une ligne d'historique est ajoutée.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

STA-08 Le manager tente d'annuler une demande PENDING  
[Objectif] : Vérifier qu'un manager ne peut pas annuler la demande d'un salarié.  
[Préparation] : Manager connecté. Un salarié de son équipe a une demande PENDING. Départ : page Annulation d'une demande.  
[Données-utilisées] : Identifiant de la demande PENDING.  
[Actions] :  
Envoyer l'annulation à l'API avec le jeton du manager.  
Relire la demande et son historique.  
[Résultat-attendu] : L'annulation est refusée (code 403). La demande reste PENDING sans nouvelle ligne d'historique.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

STA-11 Annuler une demande APPROVED déjà commencée  
[Objectif] : Vérifier qu'un congé approuvé déjà commencé ne peut plus être annulé.  
[Préparation] : Salarié connecté avec une demande APPROVED dont la date de début est passée (créée par les données de test). Départ : page Annulation d'une demande.  
[Données-utilisées] : Début : deux jours avant le test ; fin : cinq jours après.  
[Actions] :  
Ouvrir la demande.  
Envoyer l'annulation directement à l'API.  
Vérifier le statut et le solde.  
[Résultat-attendu] : L'annulation est refusée (code 422). La demande reste APPROVED et aucun jour n'est recrédité.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

VAL-01 Le manager valide une demande  
[Objectif] : Vérifier la validation d'une demande par le manager de l'équipe.  
[Préparation] : Manager connecté. Un salarié de son équipe a une demande PENDING future et un solde suffisant, noté avant le test. Départ : page Traitement d'une demande.  
[Données-utilisées] : Demande de 3 jours ouvrés ; solde initial : 25 jours.  
[Actions] :  
Ouvrir la demande.  
Cliquer sur valider et confirmer.  
Vérifier le statut, le solde et l'historique.  
[Résultat-attendu] : La demande passe à APPROVED, le solde disponible tient compte des 3 jours (22 jours) et une ligne d'historique est créée.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

VAL-05 Solde devenu insuffisant au moment de valider  
[Objectif] : Vérifier que le solde est recontrôlé au moment de la validation.  
[Préparation] : Manager connecté. Une demande PENDING de 5 jours existe ; le solde du salarié est ensuite ramené à 2 jours par les données de test. Départ : page Traitement d'une demande.  
[Données-utilisées] : Demande : 5 jours ouvrés ; solde disponible au moment de valider : 2 jours.  
[Actions] :  
Ouvrir la demande.  
Tenter de la valider.  
Vérifier le statut et le solde.  
[Résultat-attendu] : La validation est refusée (code 422) avec un message sur le solde insuffisant. La demande reste PENDING et le solde ne devient pas négatif.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

VAL-08 Validation d'une demande dont la date de début est passée  
[Objectif] : Vérifier qu'une demande en attente déjà commencée ne peut pas être validée.  
[Préparation] : Manager connecté. Une demande PENDING de son équipe a une date de début passée (créée par les données de test). Départ : page Traitement d'une demande.  
[Données-utilisées] : Début : deux jours avant le test ; fin : deux jours après.  
[Actions] :  
Ouvrir la demande.  
Tenter de la valider.  
Vérifier le statut, le solde et l'historique.  
[Résultat-attendu] : La validation est refusée (code 422). La demande reste PENDING, sans changement de solde ni ligne d'historique de validation.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

HIS-01 Une décision crée une ligne d'historique complète  
[Objectif] : Vérifier que chaque décision est tracée avec toutes ses informations.  
[Préparation] : Manager connecté. Une demande PENDING existe dans son équipe. Départ : page Historique d'une demande.  
[Données-utilisées] : Décision : refus ; commentaire : « Effectif insuffisant cette semaine ».  
[Actions] :  
Refuser la demande avec le commentaire.  
Ouvrir l'historique de la demande.  
[Résultat-attendu] : Une nouvelle ligne indique l'auteur, la date et l'heure, l'ancien statut PENDING, le nouveau statut REJECTED et le commentaire.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

HIS-02 Tentative de modifier ou supprimer l'historique  
[Objectif] : Vérifier que l'historique est impossible à altérer.  
[Préparation] : Compte admin connecté. Une demande possède au moins une ligne d'historique. Départ : page Historique d'une demande.  
[Données-utilisées] : Identifiant d'une ligne d'historique ; commentaire falsifié : « Modifié ».  
[Actions] :  
Envoyer à l'API une modification de la ligne.  
Envoyer à l'API une suppression de la ligne.  
Recharger l'historique.  
[Résultat-attendu] : Les deux opérations sont refusées (code 403, 404 ou 405) et la ligne reste identique.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

HIS-03 Le propriétaire consulte l'historique de sa demande  
[Objectif] : Vérifier que le propriétaire peut suivre sa demande.  
[Préparation] : Salarié connecté avec une demande possédant un historique. Départ : page Mes demandes.  
[Données-utilisées] : Demande du salarié connecté ayant reçu une décision.  
[Actions] :  
Ouvrir la demande.  
Afficher son historique.  
[Résultat-attendu] : L'historique complet s'affiche dans l'ordre chronologique, sans possibilité de le modifier.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

HIS-04 Le manager et les RH consultent l'historique  
[Objectif] : Vérifier que le manager de l'équipe et les RH ont accès à l'historique.  
[Préparation] : Une demande avec historique existe. Comptes du manager de l'équipe et RH disponibles. Départ : page Historique d'une demande.  
[Données-utilisées] : Identifiant de la demande d'un salarié de l'équipe A.  
[Actions] :  
Se connecter avec le manager A et ouvrir l'historique.  
Se déconnecter, se connecter avec le RH et ouvrir le même historique.  
[Résultat-attendu] : Les deux comptes voient le même historique complet.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

HIS-05 Un collègue ou un autre manager consulte l'historique  
[Objectif] : Vérifier que l'historique est protégé contre les personnes non autorisées.  
[Préparation] : Une demande avec historique existe pour le salarié A. Comptes du salarié B et du manager B disponibles. Départ : page Historique d'une demande.  
[Données-utilisées] : Identifiant de la demande du salarié A.  
[Actions] :  
Se connecter avec le salarié B et appeler l'historique de la demande.  
Se connecter avec le manager B et faire le même appel.  
[Résultat-attendu] : Les deux accès sont refusés (code 403 ou 404) et aucune ligne d'historique n'est affichée.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

SOL-04 Un salarié tente de modifier son solde  
[Objectif] : Vérifier qu'un salarié ne peut pas modifier son solde.  
[Préparation] : Salarié connecté, solde initial noté. Départ : page Soldes de congés.  
[Données-utilisées] : Nouveau solde demandé : 999 jours.  
[Actions] :  
Vérifier qu'aucun champ ne permet de modifier le solde.  
Envoyer à l'API une modification du solde avec le jeton du salarié.  
Recharger la page.  
[Résultat-attendu] : La modification est refusée (code 403, 404 ou 405) et le solde est inchangé.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

SOL-05 Calcul du solde géré côté serveur et non par un acteur  
[Objectif] : Vérifier que le solde est calculé uniquement par le serveur.  
[Préparation] : Salarié connecté avec un solde connu. Départ : page Dépôt d'une demande.  
[Données-utilisées] : Solde initial : 25 jours ; période de 2 jours ouvrés ; valeurs falsifiées ajoutées à la requête : nombre de jours 0 et solde 999.  
[Actions] :  
Envoyer à l'API la demande avec les valeurs falsifiées.  
Faire valider la demande par le manager.  
Consulter la page Soldes de congés.  
[Résultat-attendu] : Les valeurs envoyées sont ignorées (ou la requête est refusée). Si la demande est créée, elle compte 2 jours et le solde final est de 23 jours.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

SOL-06 Les demandes refusées et annulées ne comptent pas  
[Objectif] : Vérifier que les demandes REJECTED et CANCELLED ne consomment pas de jours.  
[Préparation] : Salarié connecté, solde noté avant la création des demandes. Départ : page Soldes de congés.  
[Données-utilisées] : Solde initial : 25 jours ; une demande de 3 jours à refuser et une de 2 jours à annuler.  
[Actions] :  
Déposer les deux demandes.  
Faire refuser la première par le manager et annuler la seconde par le salarié.  
Recharger la page Soldes de congés.  
[Résultat-attendu] : Le solde disponible est de 25 jours.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

SOL-07 Demande plus longue que le solde disponible  
[Objectif] : Vérifier qu'une demande dépassant le solde est refusée.  
[Préparation] : Salarié connecté avec un solde disponible de 2 jours. Départ : page Dépôt d'une demande.  
[Données-utilisées] : Période future de 3 jours ouvrés (lundi au mercredi, sans jour férié).  
[Actions] :  
Saisir la période.  
Envoyer la demande.  
Consulter Mes demandes et le solde.  
[Résultat-attendu] : La demande est refusée (code 422) avec un message sur le solde insuffisant. Aucune demande n'est créée et le solde reste de 2 jours.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

SOL-08 Demande égale au solde disponible  
[Objectif] : Vérifier qu'une demande utilisant exactement tout le solde est acceptée.  
[Préparation] : Salarié connecté avec un solde disponible de 3 jours. Départ : page Dépôt d'une demande.  
[Données-utilisées] : Période future de 3 jours ouvrés (lundi au mercredi, sans jour férié).  
[Actions] :  
Saisir la période.  
Envoyer la demande.  
Consulter Mes demandes.  
[Résultat-attendu] : La demande est créée avec le statut PENDING.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

SOL-10 Annuler une demande APPROVED recrédite les jours  
[Objectif] : Vérifier que les jours sont rendus après l'annulation d'un congé approuvé non commencé.  
[Préparation] : Salarié connecté avec une demande APPROVED future de 3 jours, solde noté avant l'annulation. Départ : page Annulation d'une demande.  
[Données-utilisées] : Solde avant annulation : 22 jours ; durée de la demande : 3 jours.  
[Actions] :  
Ouvrir la demande approuvée.  
L'annuler et confirmer.  
Consulter la page Soldes de congés.  
[Résultat-attendu] : La demande passe à CANCELLED et le solde disponible revient à 25 jours, avec un seul recrédit.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté

CAL-03 Les RH voient toutes les équipes  
[Objectif] : Vérifier que le calendrier des RH couvre l'ensemble des équipes.  
[Préparation] : Compte RH connecté. Les équipes A et B ont chacune un congé APPROVED sur le même mois. Départ : page Calendrier.  
[Données-utilisées] : Un congé du salarié A et un congé du salarié B à des dates connues.  
[Actions] :  
Ouvrir le calendrier.  
Se placer sur le mois des deux congés.  
[Résultat-attendu] : Les congés des équipes A et B sont affichés aux bonnes dates.  
[Résultat-obtenu] : Aucun test automatisé dans le dossier tests/ pour ce cas : vérification non effectuée.  
[Statut] : non exécuté


3 Expliquer vos priorités
Quels cas sont les plus importants à vérifier en premier et pourquoi ?

[Répondez en quelques lignes en expliquant les conséquences possibles pour l’utilisateur.]

4 Noter les résultats de la relance
Relancez les tests avec des données adaptées, puis complétez :

Les résultats sont-ils identiques à ceux du premier passage ? Oui, identiques : 56 tests, 10 réussis, 44 erreurs, 2 échecs, avec exactement les mêmes tests en erreur. Seule la nature de l'erreur de connexion diffère (1er passage : connexion refusée car MySQL éteint ; 2e passage : « Access denied for user 'root' » car MySQL tourne mais les identifiants de .env.test sont refusés). Les données n'ont pas pu être adaptées car la base de test reste inaccessible.
Si un résultat change, quel cas est concerné et pourquoi ? Aucun : aucun cas ne change de statut entre les deux passages (13 Bloqué, 1 Échoué, le reste non exécuté faute de test automatisé).
Preuves des deux passages : Aucun fichier conservé dans resultats/ (le dossier n'a pas été créé pour ne rien modifier dans le projet) ; la sortie complète de chaque passage n'est que dans le terminal.
