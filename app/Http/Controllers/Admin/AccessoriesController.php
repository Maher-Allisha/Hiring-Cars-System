<?php

namespace App\Http\Controllers\Admin;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\Accessory;
use Illuminate\Http\Request;

class AccessoriesController extends Controller
{
    public $search = 'accessory';
    public $resource = ('accessory.accessory');
    public $route = 'accessories';
    public $permission = 'add_accessory';

    public function __construct()
    {
        view()->share('item', $this->resource);
        view()->share('search', $this->search);
        view()->share('route', $this->route);
        view()->share('permission', $this->permission);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $accessories = Accessory::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.accessory._table',compact('accessories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.crud.accessory._create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'english_name'=>'required',
            'description'=>'required',
            'price'=>'required',
        ] , [
            'name.required'=>'مطلوب ادخال حقل الاسم',
            'english_name.required'=>'مطلوب ادخال حقل الاسم بالانكليزي ',
            'description.required'=>'مطلوب ادخال حقل التوصيف',
            'price.required'=>'مطلوب ادخال حقل السعر',
        ]);
        Accessory::query()->create([
            'name'=>$request->name,
            'english_name'=>$request->english_name,
            'description'=>$request->description,
            'price'=>$request->price,
        ]);
        return redirect()->route('dashboard.accessories.index')->with('success', __('accessory.add_message'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $accessory = Accessory::query()->find($id);
        return view('admin.crud.accessory._edit',compact('accessory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'=>'required',
            'english_name'=>'required',
            'description'=>'required',
            'price'=>'required',
        ] , [
            'name.required'=>'مطلوب ادخال حقل الاسم',
            'english_name.required'=>'مطلوب ادخال حقل الاسم بالانكليزي ',
            'description.required'=>'مطلوب ادخال حقل التوصيف',
            'price.required'=>'مطلوب ادخال حقل السعر',
        ]);
        $accessory = Accessory::query()->find($id);
        $accessory->update($request->all());
        return redirect()->route('dashboard.accessories.index')->with('success', __('accessory.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Accessory::query()->find($id)->delete();
        return redirect()->route('dashboard.accessories.index')->with('success', __('accessory.delete_message'));
    }

    public function search(Request $request)
    {
        $query = Accessory::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $accessories = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.accessory._table', compact('accessories'));
    }
}
