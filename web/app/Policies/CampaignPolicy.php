<?php

namespace App\Policies;

use App\Models\Campaign;
use App\Models\User;

class CampaignPolicy
{
    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Campaign $campaign)
    {
        return $campaign->managers()
            ->where('user_id', $user->id)
            ->exists();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Campaign $campaign)
    {
        return $user->id === $campaign->creator_id;
    }

    /**
     * Determine whether the user can manage the campaign team.
     */
    public function manageTeam(User $user, Campaign $campaign)
    {
        return $user->id === $campaign->creator_id;

    }
}
