<?php

namespace App\Models\Concerns;

trait UsesPortalConnection
{
    public function getConnectionName()
    {
        return 'portal';
    }
}
