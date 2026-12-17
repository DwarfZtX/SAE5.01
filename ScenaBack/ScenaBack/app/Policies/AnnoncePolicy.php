<?php

namespace App\Policies;

use App\Models\Annonce;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AnnoncePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Annonce $annonce): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        if ($user->role === "banni") { 
            return false; 
        } 
        return true;
        
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Annonce $annonce): bool
    {
        if ($user->role === "banni") { 
            return false; 
        } 
        if ($user->role === "moderateur") { 
            return true; 
        } 
    
        return $annonce->user_id && $annonce->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Annonce $annonce): bool
    {
        if ($user->role === "banni") { 
            return false; 
        } 
        if ($user->role === "moderateur") { 
            return true; 
        } 
    
        return $annonce->user_id && $annonce->user_id === $user->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Annonce $annonce): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Annonce $annonce): bool
    {
        return false;
    }
}
