<x-app-layout>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
        <div class="lg:grid lg:grid-cols-2 lg:gap-x-12">
            <div>
                <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full rounded-lg object-cover aspect-square" />
            </div>

            <div class="mt-10 lg:mt-0">
                <h1 class="text-3xl font-bold text-gray-900">{{ $product->name }}</h1>

                <p class="mt-2 text-sm text-gray-500">
                    <a href="{{ route('products.index') }}?category={{ $product->category->slug }}" class="hover:text-gray-700">
                        {{ $product->category->name }}
                    </a>
                </p>

                <p class="mt-4 text-2xl font-semibold text-gray-900">${{ number_format($product->price, 2) }}</p>

                <div class="mt-6">
                    <p class="text-base text-gray-700 leading-relaxed">{{ $product->description }}</p>
                </div>

                <div class="mt-8">
                    @if ($product->stock > 0)
                        <p class="text-sm text-green-600 font-medium">In Stock ({{ $product->stock }} available)</p>
                    @else
                        <p class="text-sm text-red-600 font-medium">Out of Stock</p>
                    @endif
                </div>

                <div class="mt-8 flex gap-x-4">
                    <input type="number" value="1" min="1" max="{{ $product->stock }}" class="w-20 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-center" />
                    <button type="button" class="flex-1 rounded-md bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        Add to Cart
                    </button>
                </div>

                <div class="mt-8">
                    <a href="{{ url('/') }}" class="text-sm text-indigo-600 hover:text-indigo-500">&larr; Back to Home</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
