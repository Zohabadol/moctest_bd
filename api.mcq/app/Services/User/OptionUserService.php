<?php

namespace App\Services\User;

use App\Helpers\HttpResponseHelper;
use App\Models\Option;
use Illuminate\Support\Facades\DB;

class OptionUserService
{
    // all option show
    public static function getAllOption()
    {
        try {
            // Fetch all categories from the database and return them
            $query = Option::query();
            $categories = $query->get();
            return $categories;
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }

    // single option show 
    public static function showQuestion($id)
    {
        try {
            return Option::findOrFail($id);
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
}
