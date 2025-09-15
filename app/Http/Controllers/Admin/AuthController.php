<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accessory;
use App\Models\Admin;
use App\Models\Car;
use App\Models\Category;
use App\Models\Driver;
use App\Models\Item;
use App\Models\SubCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin', ['except' => ['login','loginView']]);
    }
    public function loginView()
    {
        return view('admin.signin');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (auth('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            // Set the default language to Arabic if not already set
            if (!$request->session()->has('lang')) {
                $request->session()->put('lang', 'ar'); // Default to Arabic
            }
            return redirect(route('dashboard.analyses'));
        }

        return back()->withErrors([
            'email' => __('auth.failed'),
        ])->onlyInput('email');
    }

    public function logout()
    {
        auth('admin')->logout();
        return redirect(route('admin_login'));
    }

    public function analyses()
    {
        $users = User::all()->count();
        $cars = Car::all()->count();
        $drivers = Driver::all()->count();
        $accessories = Accessory::all()->count();

        $available = Car::query()->where('status', '=', '1')
                                 ->whereDoesntHave('rents')
                                 ->get()->count();
        $rented = Car::query()->where('status','=','2')->get()->count();
        $maintenance_service = Car::query()->where('status','=','3')->get()->count();
        $accident = Car::query()->where('status','=','4')->get()->count();
        $not_active = Car::query()->where('status','=','5')->get()->count();
        $stolen = Car::query()->where('status','=','6')->get()->count();
        $suspendedCars = Car::query()->where('status','=',Car::STATUS_RENTED)
            ->whereHas('rents.contract', function ($query) {
                $query->where('status', 'suspension');})
            ->get()->count();

        return view('admin.analyses',compact('users','cars','drivers','accessories',
            'available', 'rented', 'maintenance_service', 'accident' ,'not_active' ,'stolen',
            'suspendedCars'));
    }

}
