<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth('organization')->user();

        $organization = $user->organizations()
            ->where('organizations.status', 'approved')
            ->wherePivot('is_active', true)
            ->firstOrFail();

        $productCount = $organization->products()->count();
        $orderCount = $organization->orders()->count();
        $conversationCount = $organization->conversations()->count();

        return view('organization.dashboard', compact(
            'organization',
            'user',
            'productCount',
            'orderCount',
            'conversationCount'
        ));
    }
}