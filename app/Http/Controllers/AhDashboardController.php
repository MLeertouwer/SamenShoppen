<?php

namespace App\Http\Controllers;

use App\Models\StoreDiscount;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AhDashboardController extends Controller
{
    public function index()
    {
        StoreDiscount::cleanupExpired();

        $discount = StoreDiscount::where('store_name', 'Albert Heijn')->first();

        return view('admin.admindashboardah', compact('discount'));
    }

    public function storeDiscount(Request $request)
    {
        StoreDiscount::cleanupExpired();

        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:100'],
            'promo_text' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        $startsAt = ! empty($validated['starts_at'])
            ? Carbon::parse($validated['starts_at'], 'Europe/Amsterdam')
            : null;

        $endsAt = ! empty($validated['ends_at'])
            ? Carbon::parse($validated['ends_at'], 'Europe/Amsterdam')
            : null;

        StoreDiscount::updateOrCreate(
            ['store_name' => trim($validated['store_name'])],
            [
                'user_id' => Auth::id(),
                'code' => strtoupper(trim($validated['code'])),
                'promo_text' => $validated['promo_text'] ?? null,
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
            ]
        );

        return back()->with('status', 'Kortingscode & actieperiode opgeslagen!');
    }
}
