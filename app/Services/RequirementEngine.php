<?php

namespace App\Services;

use App\Models\CoupleProfile;
use App\Models\MarriageApplication;
use App\Models\MarriageRequirement;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class RequirementEngine
{
    /**
     * Get list of applicable requirements based on couple profile and application settings.
     */
    public function getApplicableRequirements(CoupleProfile $profile, ?MarriageApplication $application = null): Collection
    {
        $allRequirements = MarriageRequirement::orderBy('sort_order')->get();

        return $allRequirements->filter(function (MarriageRequirement $req) use ($profile, $application) {
            return $this->matchesCondition($req->condition_key, $profile, $application);
        })->values();
    }

    /**
     * Check if a requirement condition key matches the current profile / application.
     */
    protected function matchesCondition(string $conditionKey, CoupleProfile $profile, ?MarriageApplication $application): bool
    {
        switch ($conditionKey) {
            case 'always':
                return true;

            case 'groom_divorced':
                return $profile->groom_marital_status === 'duda_cerai';

            case 'groom_widowed':
                return $profile->groom_marital_status === 'duda_mati';

            case 'bride_divorced':
                return $profile->bride_marital_status === 'janda_cerai';

            case 'bride_widowed':
                return $profile->bride_marital_status === 'janda_mati';

            case 'under_19':
                $groomAge = $profile->groom_birth_date ? Carbon::parse($profile->groom_birth_date)->age : 25;
                $brideAge = $profile->bride_birth_date ? Carbon::parse($profile->bride_birth_date)->age : 25;
                return $groomAge < 19 || $brideAge < 19;

            case 'non_kua':
                return $application && $application->venue_type === 'luar_kua';

            case 'wali_hakim':
                return $profile->guardian_type === 'hakim';

            default:
                return false;
        }
    }
}
