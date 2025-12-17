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

    /**
     * Determine whether the user can create a campaign.
     */
    public function create(User $user)
    {
        return !$user->is_admin;
    }

    /**
     * Determine whether the user can contribute to the campaign.
     */
    public function contribute(User $user, Campaign $campaign)
    {
        return !$user->is_admin && !$campaign->hasManager($user->id);
    }

    /**
     * Determine whether the user can follow the campaign.
     */
    public function follow(User $user, Campaign $campaign)
    {
        return !$user->is_admin && !$campaign->hasManager($user->id);
    }

    /**
     * Determine whether the user can bookmark the campaign.
     */
    public function bookmark(User $user, Campaign $campaign)
    {
        return !$user->is_admin && !$campaign->hasManager($user->id);
    }
}
