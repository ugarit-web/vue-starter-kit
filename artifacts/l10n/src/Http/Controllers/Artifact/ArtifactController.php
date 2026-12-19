<?php

namespace Ugarit\Artifacts\L10n\Http\Controllers\Artifact;

use Heritage\Routing\Controller;
use Ugarit\Artifacts\L10n\Capabilities\Artifact\ShowArtifactCapability;

/**
 * Handles the HTTP endpoint of the L10N artifact summary.
 *
 * It answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class ArtifactController extends Controller
{
    /**
     * Show the summary of the artifact.
     *
     * @return mixed
     */
    public function show()
    {
        return $this->page(ShowArtifactCapability::class, null, 'l10n::artifact/Show');
    }
}
