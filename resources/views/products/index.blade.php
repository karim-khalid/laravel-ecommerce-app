<x-app-layout>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
        <div class="lg:grid lg:grid-cols-4 lg:gap-x-8">
            <aside>
                <h2 class="text-lg font-bold text-gray-900">Categories</h2>
                <ul class="mt-4 space-y-2">
                    <li>
                        <a href="{{ route('products.index') }}" class="text-sm text-gray-600 hover:text-gray-900 {{ !request('category') ? 'font-semibold text-indigo-600' : '' }}">
                            All
                        </a>
                    </li>
                    @foreach($categories as $category)
                        <li>
                            <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                               class="text-sm text-gray-600 hover:text-gray-900 {{ request('category') === $category->slug ? 'font-semibold text-indigo-600' : '' }}">
                                {{ $category->name }} ({{ $category->products_count }})
                            </a>
                        </li>
                    @endforeach
                </ul>
            </aside>

            <div class="mt-8 lg:mt-0 lg:col-span-3">
                <div class="flex items-center justify-between mb-6">
                    <h1 class="text-2xl font-bold text-gray-900">
                        @if ($category = request('category'))
                            {{ ucfirst($category) }}
                        @else
                            All Products
                        @endif
                    </h1>

                    <form method="GET" action="{{ route('products.index') }}">
                        @if (request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}" />
                        @endif
                        <input type="text" name="search" placeholder="Search products..." value="{{ request('search') }}"
                               class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm" />
                    </form>
                </div>

                @if ($products->count())
                    <div class="grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($products as $product)
                            <div class="group relative">
                                <a href="{{ route('products.show', $product) }}">
                                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full rounded-lg bg-white object-cover group-hover:opacity-75 aspect-square" />
                                    <h3 class="mt-4 text-sm text-gray-700">{{ $product->name }}</h3>
                                    <p class="mt-1 text-sm text-gray-500">{{ $product->category->name }}</p>
                                    <p class="mt-1 text-sm font-medium text-gray-900">${{ number_format($product->price, 2) }}</p>
                                </a>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $products->appends(request()->query())->links() }}
                    </div>
                @else
                    <p class="text-gray-500">No products found.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
