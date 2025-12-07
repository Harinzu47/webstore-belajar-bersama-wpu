<?php

namespace App\Livewire;

use App\Contract\CartServiceInterface;
use App\Data\CartData;
use App\Data\CheckoutData;
use App\Data\CityData;
use App\Data\CustomerData;
use App\Data\DistrictData;
use App\Data\ProvinceData;
use App\Data\RegionData;
use App\Data\ShippingData;
use App\Rules\ValidPaymentMethodHash;
use App\Rules\ValidShippingHash;
use App\Services\CheckoutService;
use App\Services\PaymentMethodQueryService;
use App\Services\RajaOngkirService;
use App\Services\ShippingMethodService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Number;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Spatie\LaravelData\DataCollection;

class Checkout extends Component
{
    // State sederhana yang aman untuk Livewire
    public ?string $selectedProvince = null;
    public ?string $selectedCity = null;
    public ?string $selectedDistrict = null;

    public array $data = [
        'full_name' => null,
        'email' => null,
        'phone' => null,
        'address_line' => null,
        'shipping_hash' => null,
        'payment_method_hash' => null,
    ];

    public array $shipping_selector = [
        'shipping_method' => null,
    ];

    public array $payment_method_selector = [
        'payment_method_selected' => null,
    ];

    public array $summaries = [
        'sub_total' => null,
        'sub_total_formatted' => null,
        'shipping_total' => null,
        'shipping_total_formatted' => null,
        'grand-total' => null,
        'grand-total_formatted' => null,
    ];

    public function mount()
    {
        if (!Gate::inspect('is_stock_available')->allowed()) {
            return redirect()->route('cart');
        }

        if ($this->cart->total_quantity <= 0) {
            return redirect()->route('cart');
        }

        $this->calculateTotal();
    }

    public function rules()
    {
        return [
            'data.full_name' => ['required', 'min:3', 'max:255'],
            'data.email' => ['required', 'email', 'max:255'],
            'data.phone' => ['required', 'min:7', 'max:13'],
            'data.address_line' => ['required', 'min:10', 'max:255'],
            'selectedDistrict' => ['required'],
            'data.shipping_hash' => ['required', new ValidShippingHash()],
            'data.payment_method_hash' => ['required', new ValidPaymentMethodHash()],
        ];
    }

    public function validationAttributes()
    {
        return [
            'data.full_name' => 'Name',
            'data.email' => 'Email',
            'data.phone' => 'Phone',
            'data.address_line' => 'Address',
            'selectedDistrict' => 'Kecamatan Tujuan',
            'data.shipping_hash' => 'Shipping Method',
            'data.payment_method_hash' => 'Payment Method',
        ];
    }

    public function calculateTotal()
    {
        data_set($this->summaries, 'sub_total', $this->cart->total);
        data_set($this->summaries, 'sub_total_formatted', $this->cart->total_formatted);

        $shipping_cost = $this->shippingMethod?->cost ?? 0;
        data_set($this->summaries, 'shipping_total', $shipping_cost);
        data_set($this->summaries, 'shipping_total_formatted', Number::currency($shipping_cost));

        $grand_total = $this->cart->total + $shipping_cost;
        data_set($this->summaries, 'grand_total', $grand_total);
        data_set($this->summaries, 'grand_total_formatted', Number::currency($grand_total));
    }

    // ============================================================
    // COMPUTED PROPERTIES - Tidak diserialisasi oleh Livewire
    // ============================================================

    #[Computed]
    public function provinces()
    {
        return app(RajaOngkirService::class)->getProvinces();
    }

    #[Computed]
    public function cities()
    {
        if (!$this->selectedProvince) {
            return CityData::collect([], DataCollection::class);
        }
        return app(RajaOngkirService::class)->getCities((int) $this->selectedProvince);
    }

    #[Computed]
    public function districts()
    {
        if (!$this->selectedCity) {
            return DistrictData::collect([], DataCollection::class);
        }
        return app(RajaOngkirService::class)->getDistricts((int) $this->selectedCity);
    }

    #[Computed]
    public function cart()
    {
        return app(CartServiceInterface::class)->all();
    }

    #[Computed]
    public function shippingMethods(): DataCollection|Collection
    {
        if (!$this->selectedDistrict) {
            return new DataCollection(ShippingData::class, []);
        }

        // Ambil ID kecamatan asal dari config
        $origin_district_id = (int) config('shipping.shipping_origin_code');
        
        // Buat DTO origin
        $originDetails = new RegionData(
            code: (string) $origin_district_id,
            province: '',
            city: '',
            district: '',
            sub_district: '',
            postal_code: ''
        );

        // PERBAIKAN: Ambil data wilayah dengan aman menggunakan firstWhere pada Collection
        $provinceData = $this->provinces->toCollection()->firstWhere('id', (int) $this->selectedProvince);
        $cityData = $this->cities->toCollection()->firstWhere('id', (int) $this->selectedCity);
        $districtData = $this->districts->toCollection()->firstWhere('id', (int) $this->selectedDistrict);

        // Validasi: pastikan semua data tersedia
        if (!$provinceData || !$cityData || !$districtData) {
            return new DataCollection(ShippingData::class, []);
        }

        // Buat DTO destination
        $destinationDetails = new RegionData(
            code: $this->selectedDistrict,
            province: $provinceData->name,
            city: $cityData->name,
            district: $districtData->name,
            sub_district: $districtData->name,
            postal_code: ''
        );

        /** @var ShippingMethodService $shippingService */
        $shippingService = app(ShippingMethodService::class);
        
        return $shippingService
            ->getShippingMethods(
                $originDetails,
                (int) $this->selectedDistrict,
                $destinationDetails,
                $this->cart
            )
            ->toCollection()
            ->groupBy('courier');
    }

    #[Computed]
    public function shippingMethod()
    {
        if (empty(data_get($this->data, 'shipping_hash')) || empty($this->selectedDistrict)) {
            return null;
        }

        // PERBAIKAN: Cari dari shippingMethods yang sudah ada, jangan hit service lagi
        $hash = data_get($this->data, 'shipping_hash');
        $data = $this->shippingMethods->flatten()->firstWhere('hash', $hash);

        if ($data == null) {
            $this->addError('data.shipping_hash', 'Metode pengiriman tidak valid');
        }

        return $data;
    }

    #[Computed]
    public function paymentMethods()
    {
        return app(PaymentMethodQueryService::class)->getPaymentMethods();
    }

    // ============================================================
    // LIVEWIRE HOOKS
    // ============================================================

    public function updatedSelectedProvince()
    {
        $this->reset('selectedCity', 'selectedDistrict');
        $this->data['shipping_hash'] = null;
        
        // Clear computed property cache
        unset($this->cities);
        unset($this->districts);
    }

    public function updatedSelectedCity()
    {
        $this->reset('selectedDistrict');
        $this->data['shipping_hash'] = null;
        
        // Clear computed property cache
        unset($this->districts);
    }

    public function updatedSelectedDistrict()
    {
        $this->data['shipping_hash'] = null;
        
        // Clear computed property cache
        unset($this->shippingMethods);
    }

    public function updatedShippingSelectorShippingMethod($value)
    {
        data_set($this->data, 'shipping_hash', $value);
        $this->calculateTotal();
    }

    public function updatedPaymentMethodSelectorPaymentMethodSelected($value)
    {
        data_set($this->data, 'payment_method_hash', $value);
    }

    // ============================================================
    // ACTIONS
    // ============================================================

    public function placeAnOrder(CartServiceInterface $cart)
    {
        $validated = $this->validate();
        
        $shipping_method = $this->shippingMethod;
        
        if (!$shipping_method) {
            $this->addError('data.shipping_hash', 'Metode pengiriman tidak valid, silakan pilih ulang.');
            return;
        }

        $payment_method = app(PaymentMethodQueryService::class)->getPaymentMethodByHash(
            data_get($validated, 'data.payment_method_hash')
        );

        $checkout = CheckoutData::from([
            'customer' => CustomerData::from(data_get($validated, 'data')),
            'address_line' => data_get($validated, 'data.address_line'),
            'origin' => $shipping_method->origin,
            'destination' => $shipping_method->destination,
            'cart' => $this->cart,
            'shipping' => $shipping_method,
            'payment' => $payment_method,
        ]);

        $service = app(CheckoutService::class);
        $sales_order = $service->makeAnOrder($checkout);
        $cart->clear();

        return redirect()->route('order-confirmed', $sales_order->trx_id);
    }

    public function render()
    {
        return view('livewire.checkout', [
            'cart' => $this->cart,
        ]);
    }
}