<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function showCategories()
    {
        if(Auth::check()){
            $categories = Category::query()->paginate('10');
            if(count($categories)>0)
            {
                return CategoryResource::collection($categories);
            }
            else{
                return 'no categories to show';
            }
        }
        else{
            return 'Unauthorized';
        }

    }
}
