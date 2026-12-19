<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\L10n\Enums\Settings\Capabilities;

use Heritage\Contracts\Result\ResultContract;
use Heritage\Enums\Concerns\ResolvesResultFeedback;

/**
 * Enum SetLocaleResult
 *
 * The results of an action. Feedback is read from `responses.*` by convention, within the
 * group of FEEDBACK (e.g. "translation.saved" reads under `responses.translation.`):
 * SUCCESS reads the FEEDBACK key, SUCCESS_X "{action}_x", FAILED "failed_{action}" and
 * FAILED_X "failed_x". Success cases answer 200, failures 400; override feedbackKey(),
 * feedbackContext(), variant() or statusCode() per case.
 */
enum SetLocaleResult: int implements ResultContract
{
    use ResolvesResultFeedback;

    /**
     * The base translation key of this result's feedback.
     */
    const FEEDBACK = 'set_locale';

    /**
     * Set locale succeeded; its feedback reads `responses.set_locale`.
     */
    case SUCCESS = 1;

    /**
     * Set locale failed; its feedback reads `responses.failed_set_locale`.
     */
    case FAILED = 2;
}
