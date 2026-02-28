<?php

namespace App\Models;

// Utilisation de Authenticatable pour gérer la connexion
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Utilisateur extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * La table associée au modèle.
     *
     * @var string
     */
    protected $table = 'utilisateurs';

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom_prenom',
        'login_utilisateur',
        'telephone',
        'mot_passe',
        'role',
        'etat',
    ];

    /**
     * Les attributs qui doivent être cachés pour les tableaux (ex: API).
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'mot_passe',
    ];

    /**
     * Définit le champ à utiliser pour le mot de passe dans l'authentification.
     */
    public function getAuthPassword()
    {
        return $this->mot_passe;
    }
}