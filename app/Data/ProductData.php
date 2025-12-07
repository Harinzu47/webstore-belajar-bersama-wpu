<?php

declare(strict_types=1);

namespace App\Data;

use App\Models\Product;
use Illuminate\Support\Number;
use Spatie\LaravelData\Attributes\Computed;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class ProductData extends Data
{
    #[Computed]
    public string $price_formatted;

    public function __construct(
        public string $name,
        public string $sort_description,
        public string $sku,
        public string $slug,
        public string|Optional|null $description,
        public int $stock,
        public int $weight,
        public float $price,
        public string $cover_url,
        public Optional|array $gallery,
    ) {
        $this->price_formatted = Number::currency($price);
    }

    public static function fromModel(Product $product, bool $with_galery = false): self
    {
        return new self(
            name: $product->name,
            sort_description: $product->tags()->where('type', 'collection')->pluck('name')->implode(', '),
            sku: $product->sku,
            slug: $product->slug,
            description: $product->description,
            stock: $product->stock,
            weight: $product->weight,
            price: floatval($product->price),
            cover_url: $product->getFirstMediaUrl('cover'),
            gallery: $with_galery ? $product->getMedia('gallery')->map(fn($record) => $record->getUrl())->toArray() : new Optional(),
        );
    }
}
