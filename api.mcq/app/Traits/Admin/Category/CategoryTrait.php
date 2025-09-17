<?php

namespace App\Traits\Admin\Category;

use App\Helpers\HttpResponseHelper;
use App\Models\Category;

trait CategoryTrait
{
    /** Check email and password */
    public function CheckCategoryExist($id)
    {
        $is_Exist =  Category::where('parent_id', $id)->first();
        if ($is_Exist) {
            return HttpResponseHelper::errorResponse(['Already Exist subCategory'], 500);
        }
    }
}
