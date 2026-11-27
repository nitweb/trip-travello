<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;

class CacheController extends Controller
{
    public function index()
    {
        $title = 'Clear Cache';
        $caches = [
            ['Application cache', 'Stored data such as settings, menus and package lists.'],
            ['Config cache', 'Cached configuration and .env values.'],
            ['Route cache', 'Cached list of website addresses.'],
            ['View cache', 'Compiled page templates.'],
            ['Event cache', 'Cached event listeners.'],
            ['Compiled files', 'Compiled framework class files.'],
            ['Optimize cache', 'Bootstrap files created by optimize.'],
        ];

        return view('backend.cache.index', compact('title', 'caches'));
    }

    public function clear()
    {
        try {
            Artisan::call('optimize:clear');
            Artisan::call('cache:clear');

            return back()->with('success', 'All cache cleared successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['cache' => 'Failed to clear cache: ' . $e->getMessage()]);
        }
    }
}
