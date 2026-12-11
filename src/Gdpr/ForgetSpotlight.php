<?php

namespace ErnestDefoe\Kudos\Gdpr;

use ErnestDefoe\Kudos\Spotlights;

/** After a GDPR erasure the cached spotlight may still name the member: drop it. */
class ForgetSpotlight
{
    public function __construct(private readonly Spotlights $spotlights)
    {
    }

    public function __invoke(): void
    {
        $this->spotlights->forget();
    }
}
