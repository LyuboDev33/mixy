<?php

namespace App\Services;

use App\Models\Admin\Promocode;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

class OrdersService
{
    /**
     * Check whether the authenticated user has the B2B role.
     *
     * A user may have multiple roles. Having the B2B role
     * is sufficient to receive B2B pricing.
     */
    private function isB2BClient(): bool
    {
        if (!Auth::check()) {
            return false;
        }

        return DB::table('role_user')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->where('role_user.user_id', Auth::id())
            ->where('roles.role_name', Role::CLIENT_TYPE_B2B)
            ->exists();
    }

    /**
     * Calculate product pricing based on the user's role.
     *
     * B2B: retailer_price without discount.
     * B2C: regular price with applicable discount.
     */
    private function getProductPricing(Product $product, bool $isB2BClient): array {
        $originalPrice = $isB2BClient
            ? (float) $product->retailer_price
            : (float) $product->price;

        $discount = $isB2BClient ? 0.0 : (float) ($product->discount ?? 0);

        if (
            !is_finite($originalPrice) ||
            $originalPrice < 0 ||
            !is_finite($discount) ||
            $discount < 0 ||
            $discount > 100
        ) {
            throw new InvalidArgumentException(
                'Невалидна цена или отстъпка за продукт: '
                    . $product->name
            );
        }

        $originalPriceCents = (int) round(
            $originalPrice * 100
        );

        $unitPriceCents = (int) round(
            $originalPriceCents * (1 - $discount / 100)
        );

        return [
            'price' => $originalPriceCents / 100,
            'discount' => $discount,
            'final_price' => $unitPriceCents / 100,
            'original_price_cents' => $originalPriceCents,
            'unit_price_cents' => $unitPriceCents,
        ];
    }

    /**
     * Add a product to the session cart.
     *
     * @param Product $product
     * @param int $quantity
     * @return void
     */
    public function addProduct(Product $product, int $quantity): void {
        $stock = (int) $product->stock;

        // Check whether the product is available.
        if ($stock <= 0) {
            throw new InvalidArgumentException(
                'Този продукт няма наличност.'
            );
        }

        // Check the requested quantity against stock.
        if ($quantity > $stock) {
            throw new InvalidArgumentException(
                'Няма повече количество от това, което сте поискали.'
            );
        }

        $products = Session::get('products', []);

        $productKey = (string) $product->id;

        $existingQuantity = isset($products[$productKey])
            ? (int) $products[$productKey]['quantity']
            : 0;

        $newQuantity = $existingQuantity + $quantity;

        // Check the combined quantity against stock.
        if ($newQuantity > $stock) {
            throw new InvalidArgumentException(
                'Няма повече количество от това, което сте поискали.'
            );
        }

        // Calculate the product price.
        $pricing = $this->getProductPricing(
            $product,
            $this->isB2BClient()
        );

        $originalPrice = $pricing['price'];
        $discount = $pricing['discount'];
        $finalPrice = $pricing['final_price'];

        $totalPrice = round(
            $finalPrice * $newQuantity,
            2
        );

        // Store the product in the session cart.
        $products[$productKey] = [
            'product_id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'price' => $originalPrice,
            'discount' => $discount,
            'final_price' => $finalPrice,
            'total_price' => $totalPrice,
            'quantity' => $newQuantity,
            'image' => $product->main_image,
        ];

        Session::put('products', $products);
    }

    /**
     * Remove a product from the cart.
     */
    public function removeProduct(int $productId): void
    {
        $products = Session::get('products', []);

        if (isset($products[$productId])) {

            if (!empty($products[$productId]['prescription_image'])) {

                Storage::disk('public')->delete(
                    $products[$productId]['prescription_image']
                );
            }

            unset($products[$productId]);

            Session::put('products', $products);
        }
    }

    /**
     * Decrease the quantity of a product in the cart.
     */
    public function decreaseProduct(Product $product): void
    {
        $products = Session::get('products', []);

        $productKey = (string) $product->id;

        if (!isset($products[$productKey])) {
            throw new InvalidArgumentException(
                'Продуктът не е намерен в количката.'
            );
        }

        $quantity = (int) $products[$productKey]['quantity'];

        if ($quantity <= 1) {
            unset($products[$productKey]);
        } else {
            $newQuantity = $quantity - 1;

            // Recalculate pricing based on the current user role.
            $pricing = $this->getProductPricing(
                $product,
                $this->isB2BClient()
            );

            $products[$productKey]['price'] = $pricing['price'];
            $products[$productKey]['discount'] = $pricing['discount'];
            $products[$productKey]['final_price'] = $pricing['final_price'];
            $products[$productKey]['quantity'] = $newQuantity;

            $products[$productKey]['total_price'] = round(
                $pricing['final_price'] * $newQuantity,
                2
            );
        }

        Session::put('products', $products);
    }

    /**
     * Create a new order.
     *
     * Validates products, recalculates prices from the database,
     * applies the promotional code, creates the order and
     * its products, and updates stock in a transaction.
     */
    public function createOrder(array $validated): array
    {
        $cartProducts = Session::get('products', []);

        if (empty($cartProducts)) {
            throw new InvalidArgumentException(
                'Количката е празна.'
            );
        }

        $sessionPromoCode = Session::get('promo_code');

        // Determine the customer type from the authenticated user's roles.
        $userId = Auth::id();

        $isB2BClient = $this->isB2BClient();

        $clientType = $isB2BClient
            ? Role::CLIENT_TYPE_B2B
            : Role::CLIENT_TYPE_B2C;

        return DB::transaction(function () use (
            $validated,
            $cartProducts,
            $sessionPromoCode,
            $userId,
            $clientType,
            $isB2BClient
        ) {
            $verifiedProducts = [];
            $subtotalCents = 0;

            $cartProducts = collect($cartProducts)
                ->sortBy(fn($item) => (int) ($item['product_id'] ?? 0));

            foreach ($cartProducts as $cartProduct) {

                $productId = filter_var(
                    $cartProduct['product_id'] ?? null,
                    FILTER_VALIDATE_INT
                );

                $quantity = filter_var(
                    $cartProduct['quantity'] ?? null,
                    FILTER_VALIDATE_INT
                );

                if (
                    $productId === false ||
                    $productId === null ||
                    $quantity === false ||
                    $quantity === null ||
                    $quantity < 1
                ) {
                    throw new InvalidArgumentException(
                        'Невалиден продукт или количество в количката.'
                    );
                }

                $databaseProduct = Product::query()
                    ->whereKey($productId)
                    ->lockForUpdate()
                    ->first();

                if (!$databaseProduct) {
                    throw new InvalidArgumentException(
                        'Един от продуктите в количката вече не е наличен.'
                    );
                }

                if ((int) $databaseProduct->stock < $quantity) {
                    throw new InvalidArgumentException(
                        'Няма достатъчна наличност за продукт: '
                            . $databaseProduct->name
                    );
                }

                // Always calculate prices using current database values.
                $pricing = $this->getProductPricing(
                    $databaseProduct,
                    $isB2BClient
                );

                $originalPriceCents = $pricing['original_price_cents'];
                $unitPriceCents = $pricing['unit_price_cents'];
                $discount = $pricing['discount'];

                $lineTotalCents = $unitPriceCents * $quantity;

                $subtotalCents += $lineTotalCents;

                $verifiedProducts[] = [
                    'model' => $databaseProduct,
                    'quantity' => $quantity,
                    'original_price_cents' => $originalPriceCents,
                    'unit_price_cents' => $unitPriceCents,
                    'line_total_cents' => $lineTotalCents,
                    'discount' => $discount,
                ];
            }

            // Validate and calculate the promotional code discount.
            $promoCode = null;
            $promoCodeName = null;
            $promoDiscountCents = 0;

            if (!empty($sessionPromoCode['promo_code_name'])) {

                $promoCode = Promocode::query()
                    ->where(
                        'promo_code_name',
                        $sessionPromoCode['promo_code_name']
                    )
                    ->first();

                if (!$promoCode) {
                    throw new InvalidArgumentException(
                        'Промокодът вече не е валиден.'
                    );
                }

                $percentage = (float) $promoCode->percentage_promo_code;

                if (
                    !is_finite($percentage) ||
                    $percentage < 0 ||
                    $percentage > 100
                ) {
                    throw new InvalidArgumentException(
                        'Промокодът има невалидна отстъпка.'
                    );
                }

                $promoDiscountCents = (int) round(
                    $subtotalCents * $percentage / 100
                );

                $promoCodeName = $promoCode->promo_code_name;
            }

            $totalCents = max(
                0,
                $subtotalCents - $promoDiscountCents
            );

            // Create the order.
            $order = Order::create([
                'order_number' => 'ORD-' . date('dmy') . '-' . random_int(1000, 9999),

                'user_id' => $userId,
                'client_type' => $clientType,

                'first_name' => $validated['fname'],
                'last_name' => $validated['lname'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],

                'delivery_method' => $validated['delivery_method'],

                'city' => $validated['delivery_method'] === 'personal'
                    ? $validated['city']
                    : null,

                'personal_address' => $validated['delivery_method'] === 'personal'
                    ? $validated['billing_address']
                    : null,

                'courier' => match ($validated['delivery_method']) {
                    'office' => 'econt',
                    'speedy' => 'speedy',
                    default => null,
                },

                'office_list' => $validated['delivery_method'] !== 'personal'
                    ? $validated['office_list']
                    : null,

                'request_invoice' => (bool) (
                    $validated['request_invoice'] ?? false
                ),

                'company_name' => !empty($validated['request_invoice'])
                    ? ($validated['company_name'] ?? null)
                    : null,

                'company_mol' => !empty($validated['request_invoice'])
                    ? ($validated['company_mol'] ?? null)
                    : null,

                'company_bulstat' => !empty($validated['request_invoice'])
                    ? ($validated['company_bulstat'] ?? null)
                    : null,

                'company_address' => !empty($validated['request_invoice'])
                    ? ($validated['company_address'] ?? null)
                    : null,

                'subtotal' => $subtotalCents / 100,
                'promo_code' => $promoCodeName,
                'delivery_price' => 0,
                'total' => $totalCents / 100,

                'payment_option' => $validated['payment_method'],
                'status' => Order::STATUS_PENDING,
            ]);

            // Create order products and update stock.
            $orderProducts = [];

            foreach ($verifiedProducts as $item) {

                $databaseProduct = $item['model'];
                $quantity = $item['quantity'];

                $orderProduct = OrderProduct::create([
                    'order_id' => $order->id,
                    'product_id' => $databaseProduct->id,
                    'product_name' => $databaseProduct->name,
                    'product_slug' => $databaseProduct->slug,
                    'product_image' => $databaseProduct->main_image,

                    'price' => $item['original_price_cents'] / 100,
                    'discount' => $item['discount'],

                    'base_price' => $item['original_price_cents'] / 100,
                    'final_price' => $item['unit_price_cents'] / 100,

                    'quantity' => $quantity,
                ]);

                // $databaseProduct->decrement('stock', $quantity);

                $orderProducts[] = $orderProduct;
            }

            return [
                'order' => $order,
                'orderProducts' => collect($orderProducts),
                'promoCode' => $promoCode,
            ];
        }, 3);
    }
}
