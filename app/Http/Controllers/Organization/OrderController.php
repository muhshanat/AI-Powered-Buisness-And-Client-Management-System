<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    private function currentOrganization()
    {
        return auth('organization')->user()
            ->organizations()
            ->where('organizations.status', 'approved')
            ->wherePivot('is_active', true)
            ->firstOrFail();
    }

    public function index()
    {
        $organization = $this->currentOrganization();

        $orders = $organization->orders()
            ->latest()
            ->paginate(10);

        return view('organization.orders.index', compact(
            'organization',
            'orders'
        ));
    }

    public function show(Order $order)
    {
        $organization = $this->currentOrganization();

        abort_unless(
            $order->organization_id === $organization->id,
            404
        );

        $order->load('items');

        return view('organization.orders.show', compact(
            'organization',
            'order'
        ));
    }

    public function update(Request $request, Order $order)
    {
        $organization = $this->currentOrganization();

        abort_unless(
            $order->organization_id === $organization->id,
            404
        );

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'confirmed',
                    'processing',
                    'shipped',
                    'delivered',
                    'cancelled',
                ]),
            ],
            'payment_status' => [
                'required',
                Rule::in([
                    'unpaid',
                    'paid',
                    'failed',
                    'refunded',
                ]),
            ],
            'delivery_charge' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ]);

        $deliveryCharge = array_key_exists('delivery_charge', $validated)
            && $validated['delivery_charge'] !== null
                ? (float) $validated['delivery_charge']
                : (float) $order->delivery_charge;

        $subtotal = (float) $order->subtotal;

        $order->update([
            'status' => $validated['status'],
            'payment_status' => $validated['payment_status'],
            'delivery_charge' => $deliveryCharge,
            'total_amount' => $subtotal + $deliveryCharge,
        ]);

        return redirect()
            ->route('organization.orders.show', $order->id)
            ->with('success', 'Order request review saved.');
    }
}