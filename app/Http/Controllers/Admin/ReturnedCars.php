<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Contract;
use Illuminate\Http\Request;

class ReturnedCars extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $returnCars = Car::query()->whereHas('rents.contract', function ($query) {
            $query->where('status', 'closure of the contract');
        })->with('carType')->paginate(10);

        return view('admin.crud.return-car._table',compact('returnCars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $car = Car::find($id);
        if (!$car) {
            return redirect()->back()->with('success', 'السيارة التي تحاول الوصول لها غير موجودة');
        }
        $carImages = $car->images;
        return view('admin.crud.car._show', compact('car', 'carImages'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Car::query()->where('id',$id)->first()->delete();
        return redirect()->route('dashboard.returns.index');
    }
}
