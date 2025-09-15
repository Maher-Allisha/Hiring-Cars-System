<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SubCategoryResource;
use App\Models\Category;
use App\Models\SubCategory;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;

class SubCategoryController extends Controller
{
    public function showAllSub()
    {
        if(Auth::check()){
            $subcategories = SubCategory::query()->paginate(10);
            if(count($subcategories)>0)
            {
                return SubCategoryResource::collection($subcategories);
            }
            else{
                return 'no sub categories to show';
            }
        }
        else{
            return 'Unauthorized';
        }

    }

    public function showSubCategory($id)
    {
        if(Auth::check()){
            $category = Category::query()->find($id);
            $subCategories = $category->subcategories()->paginate(10);
                if(count($subCategories)>0)
                {
                    return SubCategoryResource::collection($subCategories);
                }
                else
                {
                    return 'no subCategories to be show';
                }
        }
        else
        {
            return 'Unauthorized';
        }
    }


}
