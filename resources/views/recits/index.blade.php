@extends('layouts.app')

@section('title', 'Récits utilisateurs')

@section('content')
    <h1>Récits utilisateurs</h1>

    <h2>1. Consulter les dates</h2>
    <p>Fait</p>
    <ul>
        <li>Les dates des événements sont affichées clairement dans un format lisible.</li>
        <li>Les clients peuvent consulter les dates de tous les événements à venir.</li>
        <li>Les dates affichées correspondent aux événements enregistrés dans la base de données.</li>
    </ul>

    <h2>2. Consulter les événements</h2>
    <p>Fait</p>
    <ul>
        <li>La liste des événements est accessible et affiche leur titre et leur date.</li>
        <li>Chaque événement affiche ses dates et heures.</li>
    </ul>

    <h2>3. Consulter les participants aux événements</h2>
    <ul>
        <li>Les clients peuvent voir les participants à chaque événement.</li>
        <li>Les informations affichées respectent la politique de confidentialité.</li>
    </ul>

    <h2>4. Consulter les informations sur les événements</h2>
    <ul>
        <li>La description, le lieu et les horaires sont visibles pour chaque événement.</li>
        <li>Les informations correspondent aux données enregistrées par l’employé.</li>
        <li>Les clients peuvent accéder aux détails sans erreur.</li>
    </ul>

    <h2>5. Gérer les événements</h2>
    <ul>
        <li>Les employés peuvent créer, modifier et supprimer des événements.</li>
        <li>Les modifications sont sauvegardées et visibles par les clients.</li>
        <li>Les erreurs de saisie sont signalées clairement.</li>
    </ul>

    <h2>6. Ajouter des participants aux événements</h2>
    <ul>
        <li>Les employés peuvent ajouter des participants aux événements.</li>
        <li>Les participants ajoutés apparaissent dans la liste de l’événement.</li>
        <li>Le système vérifie les inscriptions en double.</li>
    </ul>

    <h2>7. Modifier les participants aux événements</h2>
    <ul>
        <li>Les employés peuvent modifier les coordonnées des participants.</li>
        <li>Les changements sont sauvegardés et visibles dans la liste.</li>
        <li>Les employés peuvent retirer un participant d’un événement.</li>
    </ul>

    <h2>8. Gérer les utilisateurs</h2>
    <p>Fait</p>
    <ul>
        <li>La page « Gestion des comptes » est réservée aux administrateurs.</li>
        <li>Les administrateurs peuvent créer, modifier et supprimer les autres comptes.</li>
        <li>Les mots de passe sont hachés et peuvent être conservés lors d’une modification.</li>
        <li>Un administrateur ne peut pas modifier ou supprimer son propre compte.</li>
        <li>Les rôles client, employé et administrateur sont pris en charge.</li>
    </ul>

    <h2>9. Gérer les employés</h2>
    <ul>
        <li>Les administrateurs peuvent ajouter et supprimer des comptes employés.</li>
        <li>Les informations de contact et les rôles sont modifiables.</li>
        <li>Les changements sont sauvegardés.</li>
    </ul>
@endsection
