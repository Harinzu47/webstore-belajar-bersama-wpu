<div>
    <div class="container mx-auto max-w-[85rem] w-full px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid gap-5 md:gap-20 md:grid-cols-2">
            <div class="p-10">
                <!-- Section Billing contact -->
                <div class="py-6 border-t border-gray-200 first:pt-0 last:pb-0 first:border-transparent">
                    <label for="af-payment-billing-contact" class="inline-block text-sm font-medium">
                        Billing contact
                    </label>
                    <div class="grid grid-cols-2 gap-3 mt-2">
                        <div class="col-span-2">
                            <input id="af-payment-billing-contact" type="text" wire:model='data.full_name' class="@error('data.full_name') border-red-600 @enderror py-1.5 sm:py-2 px-3 pe-11 block w-full border-gray-200 shadow-2xs sm:text-sm rounded-lg focus:border-blue-500 focus:ring-blue-500" placeholder="Full Name">
                            @error('data.full_name')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <input type="text" wire:model='data.email' class="@error('data.email') border-red-600 @enderror py-1.5 sm:py-2 px-3 pe-11 block w-full border-gray-200 shadow-2xs sm:text-sm rounded-lg focus:border-blue-500 focus:ring-blue-500" placeholder="Email">
                            @error('data.email')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <input type="text" wire:model='data.phone' class="@error('data.phone') border-red-600 @enderror py-1.5 sm:py-2 px-3 pe-11 block w-full border-gray-200 shadow-2xs sm:text-sm rounded-lg focus:border-blue-500 focus:ring-blue-500" placeholder="Phone Number">
                            @error('data.phone')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
                <!-- Section Billing address -->
                <div class="py-6 mt-5 border-t border-gray-200 first:pt-0 last:pb-0 first:border-transparent">
                    <label class="inline-block text-sm font-medium">
                        Billing address
                    </label>
                    <div class="mt-2 space-y-3">
                        <input type="text" wire:model='data.address_line' class="@error('data.address_line') border-red-600 @enderror py-1.5 sm:py-2 px-3 pe-11 block w-full border-gray-200 shadow-2xs sm:text-sm rounded-lg focus:border-blue-500 focus:ring-blue-500" placeholder="Street Address">
                        @error('data.address_line')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                        
                        <!-- Dropdown Bertingkat RajaOngkir -->
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                            <!-- Province Dropdown -->
                            <div>
                                <label for="province" class="block text-sm font-medium text-gray-700">Provinsi</label>
                                <select wire:model.live="selectedProvince" id="province" class="py-1.5 sm:py-2 px-3 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Pilih Provinsi</option>
                                    {{-- PERBAIKAN: Gunakan $this->provinces --}}
                                    @foreach($this->provinces as $province)
                                        <option value="{{ $province->id }}">{{ $province->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- City Dropdown -->
                            <div>
                                <label for="city" class="block text-sm font-medium text-gray-700">Kota/Kabupaten</label>
                                <div class="relative">
                                    <select wire:model.live="selectedCity" id="city" class="py-1.5 sm:py-2 px-3 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500" @if($this->cities->count() === 0) disabled @endif>
                                        <option value="">Pilih Kota/Kabupaten</option>
                                        {{-- PERBAIKAN: Gunakan $this->cities --}}
                                        @foreach($this->cities as $city)
                                            <option value="{{ $city->id }}">{{ $city->name }}</option>
                                        @endforeach
                                    </select>
                                    <div wire:loading wire:target="selectedProvince" class="absolute inset-y-0 right-0 flex items-center pr-3">
                                        <div class="animate-spin inline-block size-4 border-2 border-current border-t-transparent text-blue-600 rounded-full"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- District Dropdown -->
                            <div>
                                <label for="district" class="block text-sm font-medium text-gray-700">Kecamatan</label>
                                <div class="relative">
                                    <select wire:model.live="selectedDistrict" id="district" class="py-1.5 sm:py-2 px-3 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500" @if($this->districts->count() === 0) disabled @endif>
                                        <option value="">Pilih Kecamatan</option>
                                        {{-- PERBAIKAN: Gunakan $this->districts --}}
                                        @foreach($this->districts as $district)
                                            <option value="{{ $district->id }}">{{ $district->name }}</option>
                                        @endforeach
                                    </select>
                                    <div wire:loading wire:target="selectedCity" class="absolute inset-y-0 right-0 flex items-center pr-3">
                                        <div class="animate-spin inline-block size-4 border-2 border-current border-t-transparent text-blue-600 rounded-full"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div wire:loading wire:target="selectedDistrict" class="w-full mt-4 text-center">
                            <div class="animate-spin inline-block size-6 border-4 border-current border-t-transparent text-blue-600 rounded-full" role="status" aria-label="loading">
                                <span class="sr-only">Menghitung Ongkir...</span>
                            </div>
                        </div>
                        @error('selectedDistrict')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <!-- End Section -->
                
                <!-- Shipping Method -->
                <label for="af-shipping-method" class="inline-block text-sm font-medium">
                    Shipping Method
                </label>
                @error('data.shipping_hash')
                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                @enderror
                <div class="mt-2 space-y-3">
                    <div class="grid space-y-2">
                        @forelse ($this->shipping_methods as $group_name => $shipping_method_groups)
                            <div class="text-xs font-bold">
                                +{{ $group_name }}
                            </div>
                            @foreach ($shipping_method_groups as $shipping_method)
                                <label for="shipping_method_{{ $shipping_method->hash }}" class="flex items-center justify-between w-full gap-2 p-2 text-sm bg-white border border-gray-200 rounded-lg cursor-pointer">
                                    <div class="flex items-center justify-start gap-2">
                                        <input type="radio" wire:key="{{ $shipping_method->hash }}" wire:model.live="shipping_selector.shipping_method" value="{{ $shipping_method->hash }}" class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600" id="shipping_method_{{ $shipping_method->hash }}">
                                        @if ($shipping_method->logo_url)
                                            <img src="{{ $shipping_method->logo_url }}" class="h-5" alt="{{ $shipping_method->label }} Logo" />
                                        @endif
                                        <span class="text-sm text-gray-500 ms-3">{{ $shipping_method->label }}</span>
                                    </div>
                                    <span class="text-sm text-gray-800">{{ $shipping_method->cost_formatted }}</span>
                                </label>
                            @endforeach
                        @empty
                            <div class="text-xs text-gray-500">Pilih alamat pengiriman untuk melihat ongkos kirim.</div>
                        @endforelse
                    </div>
                </div>

                <!-- Payment Method -->
                <label for="af-payment-method" class="inline-block mt-5 text-sm font-medium">
                    Payment Method
                </label>
                @error('data.payment_method_hash')
                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                @enderror
                <div class="mt-2 space-y-3">
                    <div class="grid space-y-2">
                        @foreach ($this->payment_methods as $payment_method)
                            <label for="payment_method_{{ $payment_method->hash }}" class="flex w-full p-2 text-sm bg-white border border-gray-200 rounded-lg">
                                <input type="radio" wire:key="payment_method_{{ $payment_method->hash }}" wire:model.live="payment_method_selector.payment_method_selected" value="{{ $payment_method->hash }}" class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600" id="payment_method_{{ $payment_method->hash }}">
                                <span class="text-sm text-gray-500 ms-3">{{ $payment_method->label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="p-10">
                <h1 class="mb-5 text-2xl font-light">Order Summary</h1>
                <div>
                    @foreach ($this->cart->items as $item)
                        <x-single-product-list :cart_item="$item" />
                    @endforeach
                </div>
                <div class="grid gap-5">
                    <ul class="flex flex-col mt-3">
                        <li class="inline-flex items-center px-4 py-3 -mt-px text-sm text-gray-800 border border-gray-200 gap-x-2 first:rounded-t-lg first:mt-0 last:rounded-b-lg">
                            <div class="flex items-center justify-between w-full">
                                <span>Sub Total</span>
                                <span>{{ data_get($this->summaries, 'sub_total_formatted') }}</span>
                            </div>
                        </li>
                        <li class="inline-flex items-center px-4 py-3 -mt-px text-sm text-gray-800 border border-gray-200 gap-x-2 first:rounded-t-lg first:mt-0 last:rounded-b-lg">
                            <div class="flex items-center justify-between w-full">
                                <span class="flex flex-col">
                                    <span>{{ $this->shipping_method?->label ?? '-' }}</span>
                                    <span class="text-xs">{{ $this->shipping_method?->weight ?? 0 }} gram</span>
                                </span>
                                <span class="relative">
                                    {{ data_get($this->summaries, 'shipping_total_formatted') }}
                                    <div wire:loading wire:target='shipping_selector.shipping_method' class="absolute right-3 top-3 animate-spin inline-block size-4 border-3 border-current border-t-transparent text-blue-600 rounded-full">
                                        <span class="sr-only">Loading...</span>
                                    </div>
                                </span>
                            </div>
                        </li>
                        <li class="inline-flex items-center px-4 py-3 -mt-px text-sm font-semibold text-gray-800 border border-gray-200 gap-x-2 first:rounded-t-lg first:mt-0 last:rounded-b-lg">
                            <div class="flex items-center justify-between w-full">
                                <span>Total</span>
                                <span>{{ data_get($this->summaries, 'grand_total_formatted') }}</span>
                            </div>
                        </li>
                    </ul>
                    <button type="button" 
                        wire:click='placeAnOrder'
                        wire:loading.attr="disabled"
                        class="inline-flex items-center justify-center w-full px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg gap-x-2 hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none">
                        <div wire:loading class="animate-spin inline-block size-4 border-3 border-current border-t-transparent text-white rounded-full">
                            <span class="sr-only">Loading...</span>
                        </div>
                        Place an Order
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

