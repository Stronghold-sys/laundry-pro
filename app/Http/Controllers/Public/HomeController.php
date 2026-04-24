<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Promotion;
use App\Models\Gallery;
use App\Models\DurationOption;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $banners = \App\Models\Banner::where('is_active', true)->get();
        $services = Service::where('is_active', true)->get();
        $durations = DurationOption::where('is_active', true)->get();
        
        $settings = Setting::pluck('value', 'key');

        return view('public.home', compact('banners', 'services', 'durations', 'settings'));
    }

    public function about()
    {
        return view('public.about');
    }

    public function services()
    {
        $services = Service::where('is_active', true)->get();
        return view('public.services', compact('services'));
    }

    public function contact()
    {
        $settings = Setting::pluck('value', 'key');
        return view('public.contact', compact('settings'));
    }
}
