<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public $search = 'setting';
    public $resource = ('setting.setting');
    public $route = 'settings';

    public function __construct()
    {
        view()->share('item', $this->resource);
        view()->share('search', $this->search);
        view()->share('route', $this->route);
    }

    public function edit()
    {
        $setting = Setting::query()->where('id','=','1')->first();
        return view('admin.crud.settings._edit',compact('setting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $setting = Setting::query()->where('id','=','1')->first();
        $setting->update($request->all());
        return redirect()->route('dashboard.settings.edit')->with('success',__('setting.update_message'));
    }
}
