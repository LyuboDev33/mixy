{{-- Recursive category tree partial: resources/views/Frontend/shop/partials/category-tree.blade.php --}}
<li class="shop-category__item {{ ($activeSlug ?? null) === $node['slug'] ? 'active' : '' }}">
    <div class="shop-category__row">
        <a href="{{ route('shop.category', $node['slug']) }}" class="shop-category__link">{{ $node['name'] }}</a>
        @if (!empty($node['children']))
            <button type="button" class="category-toggle" aria-expanded="false"
                aria-label="Покажи подкатегориите на {{ $node['name'] }}">
                <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
            </button>
        @endif
    </div>
    @if (!empty($node['children']))
        <ul class="shop-category__sublist">
            @foreach ($node['children'] as $child)
                @include('Frontend.shop.partials.category-tree', [
                    'node' => $child,
                    'activeSlug' => $activeSlug ?? null,
                ])
            @endforeach
        </ul>
    @endif
</li>
