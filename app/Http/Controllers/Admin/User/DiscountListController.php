<?php

namespace App\Http\Controllers\Admin\User;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\DiscountList;
use Illuminate\Http\Request;

class DiscountListController extends Controller
{
    public $search = 'discount_list';
    public $resource = ' الخصم';
    public $route = 'discount_lists';
    public $permission = 'add_discount_list';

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
        $discount_lists = DiscountList::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.discount-list._table',compact('discount_lists'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.crud.discount-list._create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'english_name'=>'required',
            'discount'=>'required',
            'percentage'=>'required',
        ] , [
            'name.required'=>'هذا الحقل مطلوب ادخاله',
            'english_name.required'=>'هذا الحقل مطلوب ادخاله',
            'discount.required'=>'هذا الحقل مطلوب ادخاله',
            'percentage.required'=>'هذا الحقل مطلوب ادخاله',
        ]);
        DiscountList::query()->create([
            'name'=>$request->name,
            'english_name'=>$request->english_name,
            'discount'=>$request->discount,
            'percentage'=>$request->percentage
        ]);
        return redirect()->route('dashboard.discount_lists.index')->with('success', 'تم إضافة قائمة الخصم بنجاح');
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
        $discount_list = DiscountList::query()->find($id);
        return view('admin.crud.discount-list._edit',compact('discount_list'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'=>'required',
            'english_name'=>'required',
            'discount'=>'required',
            'percentage'=>'required',
        ] , [
            'name.required'=>'هذا الحقل مطلوب ادخاله',
            'english_name.required'=>'هذا الحقل مطلوب ادخاله',
            'discount.required'=>'هذا الحقل مطلوب ادخاله',
            'percentage.required'=>'هذا الحقل مطلوب ادخاله',
        ]);
        $discount_list = DiscountList::query()->find($id);
        $discount_list->update($request->all());
        return redirect()->route('dashboard.discount_lists.index')->with('success', 'تم تعديل قائمة الخصم بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DiscountList::query()->find($id)->delete();
        return redirect()->route('dashboard.discount_lists.index')->with('success', 'تم حذف قائمة الخصم بنجاح');
    }

    public function search(Request $request)
    {
        $query = DiscountList::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $discount_lists = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.discount-list._table', compact('discount_lists'));
    }
}
