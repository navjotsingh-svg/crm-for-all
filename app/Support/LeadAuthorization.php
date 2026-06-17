<?php

namespace App\Support;

use App\Models\Lead;
use App\Models\User;

class LeadAuthorization
{
    public static function ensureCanAccess(User $user, Lead $lead): void
    {
        if (! static::canAccess($user, $lead)) {
            abort(403, 'Unauthorized');
        }
    }

    public static function canAccess(User $user, Lead $lead): bool
    {
        if ($user->canManageAllLeads()) {
            if ($lead->company_id && $user->company_id && (int) $lead->company_id !== (int) $user->company_id) {
                return false;
            }

            return true;
        }

        if ((int) $lead->user_id === (int) $user->id) {
            return true;
        }

        return (int) $lead->created_by === (int) $user->id;
    }
}
