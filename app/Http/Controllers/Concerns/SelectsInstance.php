<?php

namespace App\Http\Controllers\Concerns;

use App\Data\Instance;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

trait SelectsInstance
{
    /** @param Collection<int, Instance> $instances */
    protected function selectedInstance(Request $request, Collection $instances): ?Instance
    {
        $key = $request->string('instance')->toString();

        if ($key === '') {
            return null;
        }

        return $instances->firstWhere('key', $key) ?? abort(404);
    }
}
