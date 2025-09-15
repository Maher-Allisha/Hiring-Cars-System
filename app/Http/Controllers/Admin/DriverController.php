<?php

namespace App\Http\Controllers\Admin;

use App\Exports\DriversExport;
use App\Helper\ImageHelper;
use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\DriverRequest;
use App\Http\Requests\UpdateDriverRequest;
use App\Imports\DriverImport;
use App\Models\Driver;
use App\Models\Identity;
use App\Models\IdentityClass;
use App\Models\IdentityType;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class DriverController extends Controller
{
    public $search = 'driver';
    public $resource = ('driver.driver');
    public $route = 'drivers';
    public $import = 'import';
    public $permission = 'add_driver';

    public function __construct()
    {
        view()->share('item', $this->resource);
        view()->share('route', $this->route);
        view()->share('search', $this->search);
        view()->share('import', $this->import);
        view()->share('permission', $this->permission);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $drivers = Driver::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.driver._table', compact('drivers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $identities = Identity::all();
        $identity_classes = IdentityClass::all();
        $identity_types = IdentityType::all();
        return view('admin.crud.driver._create', compact('identities', 'identity_classes',
            'identity_types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DriverRequest $request)
    {
        $input = $request->except(['identity_photo', 'identity_copy' ]);

        if ($request->hasFile('identity_photo')) {
            $identity_photo = ImageHelper::add($request->identity_photo, null, 'driver_identity_photo');
            $input['identity_photo'] = $identity_photo;
        } else {
            $input['identity_photo'] = 'null';
        }

        if ($request->hasFile('identity_copy')) {
            $identity_copy = ImageHelper::add($request->identity_copy, null, 'driver_identity_copy');
            $input['identity_copy'] = $identity_copy;
        } else {
            $input['identity_copy'] = 'null';
        }

        Driver::query()->create($input);


//        if($request->hasFile('identity_photo') || $request->hasFile('identity_copy') ) {
//
//            $input = $request->except('identity_photo');
//            $identity_photo = ImageHelper::add($request->identity_photo, null, 'driver_identity_photo');
//            $input['identity_photo'] = $identity_photo;
//
//            $input = $request->except('identity_copy');
//            $identity_copy = ImageHelper::add($request->identity_copy, null, 'driver_identity_copy');
//            $input['identity_copy'] = $identity_copy;
//
//            Driver::query()->create($input);
//        }
//        else{
//            $input = $request->except('identity_photo');
//            $input['identity_photo']='null';
//            Driver::query()->create($input);
//        }

        return redirect()->route('dashboard.drivers.index')->with('success', 'تم اضافة السائق بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $driver = Driver::query()->find($id);
        if(!$driver)
        {
            return redirect()->back()->with('success', 'السائق الذي تحاول الوصول له غير موجود');
        }
        return view('admin.crud.driver._show', compact('driver'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $identities = Identity::all();
        $identity_classes = IdentityClass::all();
        $identity_types = IdentityType::all();
        $driver = Driver::query()->where('id', $id)->first();
        return view('admin.crud.driver._edit', compact('driver', 'identities',
            'identity_classes', 'identity_types'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDriverRequest $request, string $id)
    {

        $input = $request->except(['identity_photo', 'identity_copy']);

        $driver = Driver::query()->find($id);

        if ($request->hasFile('identity_photo')) {
            $identity_photo = ImageHelper::add($request->identity_photo, null, 'driver_identity_photo');
            $input['identity_photo'] = $identity_photo;
        }

        if ($request->hasFile('identity_copy')) {
            $identity_copy = ImageHelper::add($request->identity_copy, null, 'driver_identity_copy');
            $input['identity_copy'] = $identity_copy;
        }

        $driver->update($input);

        return redirect()->route('dashboard.drivers.index')->with('success', 'تم تعديل السائق بنجاح');

//        $input = $request->all();
//        $driver = Driver::query()->find($id);
//        if ($request->hasFile('identity_photo')) {
//            $identity_photo = ImageHelper::add($request->identity_photo, null, 'driver_identity_photo');
//            $input['identity_photo'] = $identity_photo;
//            $driver->update($input);
//            return redirect()->route('dashboard.drivers.index')->with('success', 'تم تعديل السائق بنجاح');
//        } elseif (!$request->hasFile('identity_photo')) {
//            $input['identity_photo'] = $driver->identity_photo;
//            $driver->update($input);
//            return redirect()->route('dashboard.drivers.index')->with('success', 'تم تعديل السائق بنجاح');
//        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Driver::query()->where('id', $id)->first()->delete();
        return redirect()->route('dashboard.drivers.index')->with('success', 'تم حذف السائق بنجاح');
    }

    public function search(Request $request)
    {
        $query = Driver::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $drivers = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.driver._table', compact('drivers'));
    }

    public function export()
    {
//        return Excel::download(new DriversExport, 'drivers.xlsx');
        $file = Excel::raw(new DriversExport(), \Maatwebsite\Excel\Excel::XLSX);
        return response($file, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="drivers.xlsx"',
        ])->withCookie(cookie('example', 'value', 60));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        try {
            Excel::import(new DriverImport, $request->file('file'));

            return redirect()->route('dashboard.drivers.index')->with('success', 'تم استيراد ملف الاكسل بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', 'خطأ في الاستيراد قد حدث' . $e->getMessage());
        }
    }

    public function deleteImage(Request $request)
    {
        $driver = Driver::query()->findOrFail($request->driver_id);

        // Delete the existing identity photo
        if ($driver->identity_photo) {
            ImageHelper::delete($driver->identity_photo);
            $driver->identity_photo = 0;
            $driver->save();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 400);
    }

    public function deleteImageIdentityCopy(Request $request)
    {
        $driver = Driver::query()->findOrFail($request->driver_id);

        // Delete the existing identity photo
        if ($driver->identity_copy) {
            ImageHelper::delete($driver->identity_copy);
            $driver->identity_copy = 0;
            $driver->save();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 400);
    }

}
