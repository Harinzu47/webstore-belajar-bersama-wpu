<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Data\ProductCollectionData;
use App\Models\Tag;
use App\Models\Product;
use Livewire\Component;
use App\Data\ProductData;
use Livewire\WithPagination;

class ProductCatalog extends Component
{
    use WithPagination;

    public $queryString = [
        'search' => ['except' => []],
        'sort_by' => ['except' => 'newest'],
        'select_collections' => ['except' => []],
    ];

    public array $select_collections = [];

    public string $search = '';

    public string $sort_by = 'newest';

    public function mount()
    {
        $this->validate();
    }

    public function rules()
    {
        return [
            'select_collections'   => 'array',
            'select_collections.*' => 'integer|exists:tags,id',
            'search'               => 'nullable|string|min:3|max:30',
            'sort_by'              => 'in:newest,latest,price_asc,price_desc',
        ];
    }

    public function validationAttributes()
    {
        return [
            'select_collections'   => 'Collections',
            'sort_by'              => 'Sort By',
        ];
    }

    public function applyFilters()
    {
        $this->validate();
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->sort_by = 'newest';
        $this->select_collections = [];
        $this->resetErrorBag();
        $this->resetPage();
    }

    public function render()
    {
        // Early Return (kalau ada error tolong dihentikan)
        if ($this->getErrorBag()->isNotEmpty()) {
            return view('livewire.product-catalog', [
                'products'    => ProductData::collect([]),
                'collections' => ProductCollectionData::collect([]),
            ]);
        }

        $collection_result = Tag::query()->withType('collection')->withCount('products')->get();
        // $result = Product::paginate(1);
        $query = Product::query();

        if ($this->search) {
            $query->where('name', 'Like', "%{$this->search}%");
        }

        if (!empty($this->select_collections)) {
            $query->whereHas('tags', function ($query) {
                $query->whereIn('id', $this->select_collections);
            });
        }

        switch ($this->sort_by) {
            case 'latest':
                $query->oldest();
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $products = ProductData::collect(
            $query->paginate(9)
        );
        $collections = ProductCollectionData::collect($collection_result);
        return view('livewire.product-catalog', compact('products', 'collections'));
    }
}
