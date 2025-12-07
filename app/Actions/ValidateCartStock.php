<?php

namespace App\Actions;

use App\Contract\CartServiceInterface;
use App\Models\Product;
use Illuminate\Validation\ValidationException;
use Lorisleiva\Actions\Concerns\AsAction;

class ValidateCartStock
{
    use AsAction;

    public function __construct(
        public CartServiceInterface $cart
    ) {}
    public function handle()
    {
        $insufficient = [];

        foreach ($this->cart->all()->items as $item) {
            /** @var ProductData $product */
            $product = $item->product();

            if (!$product || $product->stock < $item->quantity) {
                $insufficient[] = [
                    'sku' => $item->sku,
                    'name' => $product->name ?? 'unkown',
                    'requested' => $item->quantity,
                    'available' => $product?->stock ?? 0
                ];
            }
        }

        if ($insufficient) {
            throw ValidationException::withMessages([
                'cart' => ['Some items in your cart are out of stock or have insufficient stock. Please review your cart.'],
                'details' => $insufficient
            ]);
        }
    }
}
