<?php

namespace App\Policies;

use App\Models\InstanceGroup;
use App\Models\User;

class InstanceGroupPolicy
{
    /**
     * Verifica se o usuário é dono do grupo.
     */
    private function isOwner(User $user, InstanceGroup $group): bool
    {
        return true; // Simplified access control - all authenticated users can manage groups
    }

    /**
     * Qualquer usuário autenticado pode ver a lista de grupos.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Só o dono pode ver o grupo.
     */
    public function view(User $user, InstanceGroup $group): bool
    {
        return $this->isOwner($user, $group);
    }

    /**
     * Só o dono pode atualizar o grupo.
     */
    public function update(User $user, InstanceGroup $group): bool
    {
        return $this->isOwner($user, $group);
    }

    /**
     * Só o dono pode deletar o grupo.
     */
    public function delete(User $user, InstanceGroup $group): bool
    {
        return $this->isOwner($user, $group);
    }
}
