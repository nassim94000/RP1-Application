<?php

use App\Http\Controllers\AuthentificationController;
use App\Http\Controllers\GroupeController;
use App\Http\Controllers\TacheController;
use App\Http\Controllers\UtilisateurController;
use Illuminate\Support\Facades\Route;

// ==================================================================
// ======================= General
// ==================================================================

// Racine
Route::get('/', function () {
    return redirect('/getVueConnexion');
});

Route::get('/testConnexion', [AuthentificationController::class, 'testConnexion']);

// Saisir connexion
Route::get('/getVueConnexion', [AuthentificationController::class, 'getVueConnexion']);

// Se connecter
Route::post('/seConnecter', [UtilisateurController::class, 'seConnecter']);

// Se deconnecter
Route::post('/seDeconnecter', [AuthentificationController::class, 'seDeconnecter']);

// Saisir le nouveau MDP
Route::get('/getVueMdp', [AuthentificationController::class, 'getVueMdp']);

// Changement MDP
Route::post('/nouveauMDP', [AuthentificationController::class, 'nouveauMDP']); // formulaire

// Test template Vue Connexions
Route::get('/connexion', function () {
    return view('Connexion');
});

// ==================================================================
// ======================= Operationel
// ==================================================================

// ====== operations sur les groupes ======

// Rejoindre un groupe
Route::get('/groupe/rejoindre/{idGroupe}', [GroupeController::class, 'rejoindreGroupe']);

// Quitter un groupe
Route::get('/groupe/quitter/{idGroupe}', [GroupeController::class, 'quitterGroupe']);

// Consulter la listes des groupes
Route::get('/groupe/listerGroupe', [GroupeController::class, 'listerLesGroupes']);

// Consulter un groupe
Route::get('/groupe/consulter/{idGroupe}', [GroupeController::class, 'consulterGroupe']);

// Consulter les membres d un groupe
Route::get('/groupe/consulterMembres/{idGroupe}', [GroupeController::class, 'consulterMembres']);

// ====== operation sur les planning ======

// Consulter l emploi du temps
Route::get('/utilisateur/planning', [UtilisateurController::class, 'consulterPlanning']);

// ====== operations sur les profils ======

// Consulter le profil
Route::get('/utilisateur/profil/consulter', [UtilisateurController::class, 'consulterProfil']);

// Modifier le profil
Route::post('/utilisateur/profil/modifier', [UtilisateurController::class, 'modifierProfil']); // formulaire

// ====== operations sur les taches ======

// Consulter une tache
Route::get('/tache/consulter/{idTache}', [TacheController::class, 'consulterTache']);

// Saisir une tache
Route::get('/tache/saisir', [TacheController::class, 'saisirTache']);

// Ajouter une tache
Route::post('/tache/ajouter', [TacheController::class, 'ajouterTache']); // formulaire

// Modifier une tache
Route::post('/tache/modifier/{idTache}', [TacheController::class, 'modifierTache']); // formulaire

// Supprimer une tache
Route::get('/tache/supprimer/{idTache}', [TacheController::class, 'supprimerTache']);

// ==================================================================
// ======================= Profil chef de projets
// ==================================================================

// ====== Operation sur les groupes ======

// Creer un groupe
Route::post('/groupe/creer', [GroupeController::class, 'creerGroupe']); // formulaire

// ==================================================================
// ======================= Profil ressources humaines
// ==================================================================

// ====== Gerer les invitations aux groupes ======

// Lister les invitations
Route::get('/groupe/listerInvitations', [GroupeController::class, 'listerInvitations']);

// Accepter l invitation a un groupe :
Route::get('/groupe/accepterInvitation', [GroupeController::class, 'accepterInvitation']);

// Refuser l invitation a un groupe :
Route::get('/groupe/refuserInvitation', [GroupeController::class, 'refuserInvitation']);

// ====== Gerer les utilisateurs ======

// Entrer un utilisateur
Route::get('/utilisateur/saisir', [UtilisateurController::class, 'saisirUtilisateur']);

// Ajouter un utilisateur
Route::post('/utilisateur/ajouter', [UtilisateurController::class, 'ajouterUtilisateur']); // formulaire

// Supprimer un utilisateur
Route::get('/utilisateur/supprimer/{idUtilisateur}', [UtilisateurController::class, 'supprimerUtilisateur']);

// Lister les utilisateurs
Route::get('/utilisateur/listerUtilisateurs', [UtilisateurController::class, 'listerUtilisateurs']);

// Consulter le profil d'un utlisateur
Route::get('/utilisateur/unProfil/{idUtilisateur}', [UtilisateurController::class, 'consulterUnProfil']);

// Consulter le planning d'un utlisateur
Route::get('/utilisateur/unPlanning/{idUtilisateur}', [UtilisateurController::class, 'consulterUnPlanning']);

// Modifier la fonction d'un utilisateur
Route::post('/utilisateur/modifierFonction/{idUtilisateur}', [UtilisateurController::class, 'modifierFonction']); // formulaire

// ==================================================================
// ======================= Administrateur de groupe
// ==================================================================

// ====== Gerer les membres du groupe ======

// Ajouter un membre
Route::get('/groupe/membre/ajouter', [GroupeController::class, 'ajouterMembre']);

// Supprimer un membre
Route::get('/groupe/membre/supprimer/{idUtilisateur}', [GroupeController::class, 'supprimerMembre']);

// Donner les droits administrateur a un membre
Route::get('/groupe/membre/droit/attribuer/{idUtilisateur}', [GroupeController::class, 'attribuerDroit']);

// Revoquer les droits administrateur a un membre
Route::get('/groupe/membre/droit/revoquer/{idUtilisateur}', [GroupeController::class, 'revoquerDroit']);

// Consulter les disponibilite d un membre
Route::get('/groupe/membre/disponibilites/{idUtilisateur}', [GroupeController::class, 'consulterDisponibilitesMembre']);

// Saisir une tache de groupe
Route::get('/tache/groupe/saisir', [TacheController::class, 'saisirTacheGroupe']);

// Ajouter une tache de groupe
Route::post('/tache/groupe/ajouter', [TacheController::class, 'ajouterTacheGroupe']); // formulaire

// Modifier une tache de groupe
Route::post('/tache/groupe/modifier/{idTache}', [TacheController::class, 'modifierTacheGroupe']); // formulaire