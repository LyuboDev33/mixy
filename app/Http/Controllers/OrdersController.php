<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateOrderRequest;
use App\Mail\OrderCreated;
use App\Models\Product;
use App\Services\OrdersService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use InvalidArgumentException;
use Throwable;

class OrdersController extends Controller
{
    public function __construct(
        private readonly OrdersService $ordersService
    ) {}

    /**
     * Add a product to the session cart.
     *
     * @param Request $request
     * @param Product $product
     * @return RedirectResponse
     */
    public function addProduct(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ], [
            'quantity.required' => 'Моля, изберете количество.',
            'quantity.integer' => 'Количеството трябва да бъде цяло число.',
            'quantity.min' => 'Количеството трябва да бъде поне 1.',
        ]);

        try {
            $this->ordersService->addProduct($product, (int) $validated['quantity']);

            return back()->with(
                'success',
                'Продуктът беше добавен успешно в количката!'
            );

        } catch (InvalidArgumentException $exception) {
            return back()
                ->withErrors([
                    'quantity' => $exception->getMessage(),
                ])
                ->withInput();
        }
    }

    /**
     * Remove a product from the cart.
     *
     * @param int $productId
     * @return RedirectResponse
     */
    public function removeProduct($productId): RedirectResponse
    {
        $this->ordersService->removeProduct((int) $productId);

        return back()->with(
            'success',
            'Продуктът беше премахнат успешно от количката.'
        );
    }

    /**
     * Create a new order.
     *
     * @param CreateOrderRequest $request
     * @return RedirectResponse
     */
    public function create(CreateOrderRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        if (empty(Session::get('products', []))) {
            return back()
                ->withErrors([
                    'cart' => 'Количката е празна.',
                ])
                ->withInput();
        }

        try {
            $transactionResult = $this->ordersService->createOrder($validated);
        } catch (InvalidArgumentException $exception) {
            return back()
                ->withErrors([
                    'order' => $exception->getMessage(),
                ])
                ->withInput();
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withErrors([
                    'order' => 'Възникна грешка при създаването на поръчката. Моля, опитайте отново.',
                ])
                ->withInput();
        }

        $newOrder = $transactionResult['order'];
        $orderProducts = $transactionResult['orderProducts'];
        $promoCode = $transactionResult['promoCode'];

        // Clear the cart after successful order creation.
        Session::forget([
            'products',
            'promo_code',
        ]);

        // Send order confirmation email.
        // try {
        //     Mail::to($newOrder->email)->send( new OrderCreated($newOrder, $orderProducts, $promoCode));
        // } catch (Throwable $exception) {
        //     report($exception);
        // }
                    Mail::to($newOrder->email)->send( new OrderCreated($newOrder, $orderProducts, $promoCode));


        return redirect()->route('checkout.succes');
    }

    /**
     * Decrease the quantity of a product in the cart.
     *
     * @param Product $product
     * @return RedirectResponse
     */
    public function decreaseProduct(Product $product): RedirectResponse
    {
        try {
            $this->ordersService->decreaseProduct($product);
        } catch (InvalidArgumentException $exception) {
            return back()->withErrors([
                'cart' => $exception->getMessage(),
            ]);
        }

        return back()->with(
            'success',
            'Количеството беше актуализирано успешно.'
        );
    }
}
