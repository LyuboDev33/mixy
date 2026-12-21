<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Admin\Promocode;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardOrdersController extends Controller
{
    /**
     * Display all orders belonging to the authenticated user.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('Backend.Orders.Index', [
            'orders' => $orders,
        ]);
    }

    /**
     * Display a specific order belonging to the authenticated user.
     *
     * @param Request $request
     * @param string $order_number
     * @return View
     */
    public function show(Request $request, string $order_number): View
    {
        $order = $request->user()
            ->orders()
            ->with('products')
            ->where('order_number', $order_number)
            ->firstOrFail();

        $promoCode = null;

        if ($order->promo_code) {
            $promoCode = Promocode::where(
                'promo_code_name',
                $order->promo_code
            )->first();
        }

        return view('Backend.Orders.Show', [
            'order' => $order,
            'promoCode' => $promoCode,
            'orderStatuses' => Order::ORDER_STATUSES,
        ]);
    }
}
