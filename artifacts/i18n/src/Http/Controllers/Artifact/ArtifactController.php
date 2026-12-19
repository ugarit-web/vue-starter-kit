<?php

namespace Ugarit\Artifacts\I18n\Http\Controllers\Artifact;

use Heritage\Routing\Controller;
use Ugarit\Artifacts\I18n\Capabilities\Artifact\ShowArtifactCapability;

/**
 * Handles the HTTP endpoint of the I18N artifact summary.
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
        return $this->page(ShowArtifactCapability::class, null, 'i18n::artifact/Show');
    }
}
