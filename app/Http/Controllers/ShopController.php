<?php

namespace App\Http\Controllers;

use App\Models\Admin\EkontOffice;
use App\Models\Admin\PigeonExpressOffice;
use App\Models\Admin\SpeedyOffice;
use App\Models\API\City;
use App\Models\Category;
use App\Models\Courier;
use App\Models\Product;
use App\Services\Admin\AdminProductService;
use App\Services\ShopService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class ShopController extends Controller
{
    /** Show all products */
    public function index(Request $request)
    {
        if ($redirect = ShopService::filterLinks($request)) {
            return $redirect;
        }

        $query = Product::with([
            'categories',
            'attributeValues.type',
        ]);

        $filteredProducts = AdminProductService::filteredProducts($query, $request);

        $products = $filteredProducts
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        foreach ($products as $product) {
            $brand = $product->attributeValues->first(
                fn($attribute) => $attribute->type?->name === 'Марка'
            );

            $product->brand = $brand?->value;
        }

        return view('Frontend.shop.Shop', [
            'products' => $products,
            'category' => null,
            'categoriesTree' => AdminProductService::buildCategoriesTree(),
            'filters' => ShopService::filters(),
        ]);
    }

    /**
     * Show products from a specific category, including descendants.
     *
     * @param Request $request
     * @param string $category_slug
     * @return View
     */
    public function category(Request $request, string $category_slug)
    {
        if ($redirect = ShopService::filterLinks($request)) {
            return $redirect;
        }

        $category = Category::where('slug', $category_slug)->firstOrFail();

        $categoryIds = AdminProductService::getCategoryIds($category);

        $query = Product::with([
            'categories',
            'attributeValues.type',
        ])->whereHas('categories', function ($query) use ($categoryIds) {
            $query->whereIn('category_id', $categoryIds);
        });

        $filteredProducts = AdminProductService::filteredProducts($query, $request);

        $products = $filteredProducts
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        foreach ($products as $product) {
            $brand = $product->attributeValues->first(
                fn($attribute) => $attribute->type?->name === 'Марка'
            );

            $product->brand = $brand?->value;
        }

        $categoriesTree = AdminProductService::buildCategoriesTree();

        $breadcrumbs = AdminProductService::getCategoryBreadcrumbs(
            $categoriesTree,
            $category->slug
        );

        return view('Frontend.shop.Shop', [
            'products' => $products,
            'category' => $category,
            'categoriesTree' => $categoriesTree,
            'breadcrumbs' => $breadcrumbs,
            'filters' => ShopService::filters(),
        ]);
    }

    /** Show the checkout */
    public function checkout(): View|RedirectResponse
    {
        $products = Session::get('products', []);

        /** If there are no products, redirect to the shop */
        if (empty($products)) {
            Session::forget('promo_code');

            return redirect()->route('shop.index');
        }

        $subtotal = ShopService::calculateSubtotal($products);

        $promoCode = Session::get('promo_code');

        $promoPercentage = 0;
        $promoDiscount = 0;

        if ($promoCode !== null) {
            $promoPercentage = (int) (
                $promoCode['percentage_promo_code'] ?? 0
            );

            if ($promoPercentage > 0 && $promoPercentage <= 100) {
                $promoDiscount = round(($subtotal * $promoPercentage) / 100, 2);
                $subtotal = round($subtotal - $promoDiscount, 2);
            }
        }

        $couriers = Courier::query()
            ->where('is_active', true)
            ->with([
                'offices' => function ($query) {
                    $query->where('is_active', true)
                            ->orderBy('name');
                }
            ])
            ->get();

        return view('Frontend.shop.Checkout', [
            'couriers'          => $couriers,
            'cities'            => City::get(),
            'products'          => $products,
            'subtotal'          => $subtotal,
            'promoCode'         => $promoCode,
            'promoPercentage'   => $promoPercentage,
            'promoDiscount'     => $promoDiscount,
        ]);
    }

    /** Show the cart */
    public function cart()
    {
        $sessionProducts = Session::get('products', []);

        $productIds = [];

        foreach ($sessionProducts as $sessionProduct) {
            $productIds[] = $sessionProduct['product_id'];
        }

        $databaseProducts = Product::whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $products = [];
        $subtotal = 0;

        foreach ($sessionProducts as $key => $cartProduct) {
            $product = $databaseProducts->get($cartProduct['product_id']);

            if (! $product) {
                continue;
            }

            $quantity = (int) ($cartProduct['quantity'] ?? 1);
            $finalPrice = (float) ($cartProduct['final_price'] ?? 0);

            $lineTotal = ShopService::calculateProductTotal($cartProduct);

            $products[$key] = array_merge($cartProduct, [
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => (float) $product->price,
                'discount' => (int) $product->discount,
                'image' => $product->main_image,
                'quantity' => $quantity,
                'final_price' => $finalPrice,
                'line_total' => $lineTotal,
            ]);

            $subtotal += $lineTotal;
        }

        // Calculate subtotal in cents to avoid floating-point issues.
        $subtotalCents = (int) round($subtotal * 100);

        // Retrieve applied promo code from session.
        $promoCode = Session::get('promo_code', []);

        $promoCodeName = $promoCode['promo_code_name'] ?? null;

        $promoPercentage = $promoCodeName
            ? min(100, max(0, (float) ($promoCode['percentage_promo_code'] ?? 0)))
            : 0;

        // Calculate promo code discount.
        $discountCents = (int) round(
            $subtotalCents * $promoPercentage / 100
        );

        $discountAmount = $discountCents / 100;

        // Calculate final total after promo code.
        $grandTotal = ($subtotalCents - $discountCents) / 100;

        return view('Frontend.shop.Cart', [
            'products' => $products,
            'subtotal' => $subtotalCents / 100,
            'promoCodeName' => $promoCodeName,
            'promoPercentage' => $promoPercentage,
            'discountAmount' => $discountAmount,
            'grandTotal' => $grandTotal,
        ]);
    }


    /**
     * Show a specific product.
     *
     * @param string $slug
     * @return View
     */
    public function show(string $slug)
    {
        $product = Product::with([
            'categories.parent',
            'categories.children',
            'attributeValues.type',
            'variants',
            'variantParent',
        ])
            ->where('slug', $slug)
            ->first();

        if (! $product) {
            return view('errors.ProductNotFound');
        }

        ShopService::lastViewedProducts($product);

        $similarProducts = ShopService::similarProducts($product);

        $category = $product->categories->first();

        while ($category && $category->parent) {
            $category = $category->parent;
        }

        // Calculate the product's price and discount.
        $originalPrice = (float) $product->price;
        $discount = (float) ($product->discount ?? 0);

        $finalPrice = round(
            $originalPrice * (1 - $discount / 100),
            2
        );

        // Build product gallery.
        $galleryImages = collect();

        if ($product->main_image) {
            $galleryImages->push(
                asset('assets/images/products/' . $product->main_image)
            );
        }

        foreach ($product->gallery ?? [] as $image) {
            $galleryImages->push(
                asset('assets/images/product_gallery/' . $image)
            );
        }

        return view('Frontend.shop.Show', [
            'product' => $product,
            'similarProducts' => $similarProducts,
            'originalPrice' => number_format($originalPrice, 2, '.', ''),
            'finalPrice' => number_format($finalPrice, 2, '.', ''),
            'galleryImages' => $galleryImages,
        ]);
    }


    /** Redirect after succesfull order */
    public function success()
    {
        return view('Frontend.shop.success');
    }

    /** Show the wishlist
     *
     * @return View
     */
    public function wishlist(): View
    {
        return view('Frontend.wishlist', [
            'wishlist' => Session::get('wishlist', []),
        ]);
    }

    /**
     * Add a product to wishlist
     *
     * @param Product $product
     * @return JsonResponse
     */
    public function addToWishlist(Product $product): JsonResponse
    {
        return ShopService::addToWishlist($product);
    }

    /**
     * Validate and apply a promo code to the current cart.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function applyPromoCode(Request $request)
    {
        return ShopService::applyPromoCode($request);
    }
}
