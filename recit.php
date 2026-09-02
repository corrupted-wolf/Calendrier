<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Critères d'acceptation</title>
</head>
<body>
  <h1>Critères d'acceptation des récits utilisateurs</h1>

  <h2>1. En tant que client, je veux pouvoir consulter les dates</h2>
  <ul>
    <li>Les dates des événements doivent être affichées clairement dans un format lisible (ex : JJ/MM/AAAA).</li>
    <li>Le client peut consulter les dates pour tous les événements à venir.</li>
    <li>Les dates affichées correspondent aux événements réels enregistrés dans la base de données.</li>
  </ul>

  <h2>2. En tant que client, je veux pouvoir consulter les événements</h2>
  <ul>
    <li>La liste des événements doit être accessible et affichée avec leur titre et date.</li>
    <li>Chaque événement affiché doit contenir des dates/heures.</li>
  </ul>

  <h2>3. En tant que client, je veux pouvoir consulter les participants aux événements</h2>
  <ul>
    <li>Le client peut voir la liste des participants pour chaque événement.</li>
    <li>Les informations affichées pour chaque participant respectent la confidentialité (ex : prénom uniquement ou nom complet selon la politique).</li>
  </ul>

  <h2>4. En tant que client, je veux pouvoir consulter les informations sur les événements</h2>
  <ul>
    <li>Les informations détaillées (description, lieu, horaires) sont visibles pour chaque événement.</li>
    <li>Les informations sont complètes et correspondent aux données enregistrées par l’employé.</li>
    <li>Le client peut accéder aux informations sans erreur ni délai excessif.</li>
  </ul>

  <h2>5. En tant qu'employé, je veux pouvoir gérer des événements</h2>
  <ul>
    <li>L’employé peut créer, modifier et supprimer des événements via une interface dédiée.</li>
    <li>Toute modification est sauvegardée et visible immédiatement par les clients.</li>
    <li>Les erreurs de saisie sont détectées et un message d’erreur clair est affiché.</li>
  </ul>

  <h2>6. En tant qu'employé, je veux pouvoir ajouter des participants aux événements</h2>
  <ul>
    <li>L’employé peut ajouter un ou plusieurs participants à un événement via un formulaire.</li>
    <li>Les participants ajoutés apparaissent immédiatement dans la liste des participants.</li>
    <li>Le système vérifie que les participants ne sont pas déjà inscrits à l’événement.</li>
  </ul>

  <h2>7. En tant qu'employé, je veux pouvoir modifier les participants aux événements</h2>
  <ul>
    <li>L’employé peut modifier les informations des participants (ex : nom, contact).</li>
    <li>Les modifications sont sauvegardées et reflétées dans la liste des participants.</li>
    <li>L’employé peut retirer un participant de l’événement si nécessaire.</li>
  </ul>

  <h2>8. En tant qu'administrateur, je veux pouvoir gérer les utilisateurs</h2>
  <ul>
    <li>L’administrateur peut créer, modifier et supprimer des comptes utilisateurs.</li>
    <li>Les rôles des utilisateurs (client, employé, administrateur) peuvent être attribués ou modifiés.</li>
  </ul>

  <h2>9. En tant qu'administrateur, je veux pouvoir gérer les employés</h2>
  <ul>
    <li>L’administrateur peut ajouter, modifier ou supprimer des comptes employés.</li>
    <li>Les informations des employés (nom, rôle, contact) sont modifiables.</li>
    <li>Les changements sont sauvegardés et visibles dans la liste des employés.</li>
  </ul>
</body>
</html>
