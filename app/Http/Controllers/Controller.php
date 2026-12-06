<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    protected function listingPageSize(Request $request): int
    {
        $perPage = $request->query('perPage', 17);

        if (! is_numeric($perPage)) {
            return 17;
        }

        return min(30, max(1, (int) $perPage));
    }
}
