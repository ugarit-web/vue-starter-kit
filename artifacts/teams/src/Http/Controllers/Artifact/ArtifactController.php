<?php

namespace Ugarit\Artifacts\Teams\Http\Controllers\Artifact;

use Heritage\Routing\Controller;
use Ugarit\Artifacts\Teams\Capabilities\Artifact\ShowArtifactCapability;

/**
 * Handles the HTTP endpoint of the Teams artifact summary.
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
        return $this->page(ShowArtifactCapability::class, null, 'teams::artifact/Show');
    }
}
