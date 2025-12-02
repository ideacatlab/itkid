<?php

namespace App\Http\Controllers;

use App\Models\TrackingCode;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the homepage.
     */
    public function index(): View
    {
        // Fetch active tracking codes for head and body positions
        $trackingHeadCodes = TrackingCode::query()
            ->where('status', 'active')
            ->where('position', 'head')
            ->pluck('content')
            ->toArray();

        $trackingBodyCodes = TrackingCode::query()
            ->where('status', 'active')
            ->where('position', 'body')
            ->pluck('content')
            ->toArray();

        return view('pages.home', [
            'trackingHeadCodes' => $trackingHeadCodes,
            'trackingBodyCodes' => $trackingBodyCodes,
        ]);
    }
}
