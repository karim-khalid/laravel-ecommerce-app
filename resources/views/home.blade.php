<x-app-layout>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="mx-auto max-w-2xl py-16 sm:py-12 lg:max-w-none lg:py-12">
        <h2 class="text-2xl font-bold text-gray-900">Categories</h2>

        <div class="mt-6 space-y-12 lg:grid lg:grid-cols-3 lg:space-y-6 lg:gap-x-6">
          @foreach($categories as $category)
            <div class="group relative">
              <a href="{{ route('products.index') }}?category={{ $category->slug }}">
                <img src="{{ $category->image }}" alt="{{ $category->name }}" class="w-full rounded-lg bg-white object-cover group-hover:opacity-75 max-sm:h-80 sm:aspect-2/1 lg:aspect-square" />
                <h3 class="mt-6 text-sm text-gray-500">{{ $category->name }}</h3>
                <p class="text-base font-semibold text-gray-900">{{ $category->products_count }} products</p>
              </a>
            </div>
          @endforeach
        </div>
      </div>

      <div class="mx-auto max-w-2xl py-16 sm:py-12 lg:max-w-none lg:py-12">
        <h2 class="text-2xl font-bold text-gray-900">Products</h2>

        <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
          @foreach($products as $product)
            <div class="group relative">
                <a href="/products/{{ $product->slug }}">
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full rounded-lg bg-white object-cover group-hover:opacity-75 aspect-square" />
                    <h3 class="mt-4 text-sm text-gray-700">
                      {{ $product->name }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">{{ $product->category->name }}</p>
                    <p class="mt-1 text-sm font-medium text-gray-900">${{ number_format($product->price, 2) }}</p>
                </a>
            </div>
          @endforeach
        </div>
      </div>
    </div>
</x-app-layout>
