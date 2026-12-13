<?php

namespace App\Services\CheckIn\Rules;

use App\Contracts\CheckInRule;
use App\Exceptions\CheckInValidationException;
use App\Services\CheckIn\CheckInContext;
use App\Services\CheckIn\CheckInValidationMessages;

/**
 * Blocks check-in before the arrival date unless the hotel enables
 * `allow_early_check_in` in its `pms_config`.
 */
class EarlyCheckInMustBeAllowed implements CheckInRule
{
    public function validate(CheckInContext $context): void
    {
        $isAllowed = (bool) ($context->hotel->pms_config['allow_early_check_in'] ?? false);

        if ($isAllowed) {
            return;
        }

        if ($context->reservation->arrivalDate->toDateString() > now()->toDateString()) {
            throw new CheckInValidationException(
                CheckInValidationMessages::EarlyCheckInNotAllowed,
                'early_check_in_not_allowed',
            );
        }
    }
}
