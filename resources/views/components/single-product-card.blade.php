<a class="flex flex-col h-full p-4 transition-all duration-300 bg-white border border-gray-100 shadow-xs group rounded-xl dark:bg-neutral-900 dark:border-neutral-700 dark:shadow-neutral-700/70 hover:shadow-md"
    href="{{ route('product', $product->slug) }}">
    <div class="overflow-hidden rounded-lg aspect-square">
        <img class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-105"
            src="{{ $product->cover_url }}" alt="{{ $product->name }}">
    </div>
    <div class="flex flex-col flex-grow py-4">
        <h3 class="text-lg font-bold text-gray-800 dark:text-white line-clamp-1">
            {{ $product->name }}
        </h3>
        <span class="mt-1 text-sm text-primary-400 line-clamp-2">
            {{ $product->sort_description }}
        </span>
        <div class="mt-auto pt-4">
            <p class="text-xl font-bold text-primary-600 dark:text-primary-400">
                {{ $product->price_formatted }}
            </p>
        </div>
    </div>
</a>
