<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="{
            customer: '',
            submitting: false,
            placeOrder() {
                if (!$store.cart.items.length || this.submitting) return;
                this.submitting = true;
                const order = $store.shop.placeOrder({
                    customer: this.customer.trim(),
                    type: $store.cart.orderType,
                    lines: JSON.parse(JSON.stringify($store.cart.items)),
                    total: $store.cart.total,
                });
                $store.cart.setLastOrderCode(order.code);
                $store.cart.clear();
                $store.ui.notifySuccess($t('cart.orderPlaced', { senha: order.senha }));
                window.location.href = '/pedido/' + order.code;
            }
        }">
        {{-- Empty --}}
        <template x-if="$store.cart.items.length === 0">
            <div class="mx-auto max-w-3xl px-4 py-20">
                <div class="flex flex-col items-center justify-center px-4 py-12 text-center">
                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800">
                        <x-icon name="cart" :size="32" />
                    </span>
                    <p class="mt-5 text-base font-semibold text-heading" x-text="$t('cart.empty')"></p>
                    <p class="mt-1 max-w-sm text-sm text-muted" x-text="$t('cart.emptyDesc')"></p>
                    <a href="{{ route('menu') }}" class="mt-5 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('cart.browseMenu')"></a>
                </div>
            </div>
        </template>

        <template x-if="$store.cart.items.length > 0">
            <div>
                <h1 class="mb-6 text-title-sm font-bold text-heading" x-text="$t('cart.title')"></h1>

                <div class="grid gap-6 lg:grid-cols-[1fr_360px]">
                    {{-- Items --}}
                    <div class="space-y-4">
                        {{-- Order type toggle --}}
                        <div class="surface-card flex gap-2 rounded-2xl border p-2">
                            @foreach (['balcao', 'retirada'] as $type)
                                <button type="button" @click="$store.cart.setOrderType('{{ $type }}')"
                                    class="flex flex-1 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-medium transition"
                                    :class="$store.cart.orderType === '{{ $type }}' ? 'bg-brand-500 text-white' : 'text-body hover:bg-gray-50 dark:hover:bg-gray-800'">
                                    <x-icon name="{{ $type === 'retirada' ? 'shopping-bag' : 'utensils' }}" :size="16" />
                                    <span x-text="$t('orderType.{{ $type }}')"></span>
                                </button>
                            @endforeach
                        </div>

                        <template x-for="item in $store.cart.items" :key="item.id">
                            <div class="surface-card flex gap-4 rounded-2xl border p-4">
                                <a :href="`/item/${item.slug}`" class="shrink-0">
                                    <img :src="item.image" :alt="$t('menu.items.' + item.nameKey + '.name')" class="h-24 w-24 rounded-xl border border-themed object-cover" />
                                </a>
                                <div class="flex flex-1 flex-col">
                                    <div class="flex justify-between gap-2">
                                        <a :href="`/item/${item.slug}`" class="font-semibold text-heading hover:text-brand-600" x-text="$t('menu.items.' + item.nameKey + '.name')"></a>
                                        <button type="button" @click="$store.cart.removeItem(item.id)" :aria-label="$t('common.delete')" class="text-gray-400 hover:text-error-500">
                                            <x-icon name="trash" :size="18" />
                                        </button>
                                    </div>
                                    <p x-show="window.fdHelpers.describeConfig(item.addOns)" class="mt-0.5 text-xs text-muted" x-text="'+ ' + window.fdHelpers.describeConfig(item.addOns)"></p>
                                    <p x-show="item.note" class="text-xs italic text-muted" x-text="'“' + item.note + '”'"></p>
                                    <div class="mt-auto flex items-center justify-between pt-3">
                                        <x-ui.quantity-stepper value="item.qty" onChange="(q) => $store.cart.setQty(item.id, q)" :min="1" :max="20" />
                                        <span class="font-semibold text-heading" x-text="$price(item.unitPrice * item.qty)"></span>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Summary --}}
                    <aside class="surface-card h-fit rounded-2xl border p-6">
                        <h2 class="text-lg font-semibold text-heading" x-text="$t('cart.summary')"></h2>

                        <div class="mt-4">
                            <label for="customer" class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('cart.customerName')"></label>
                            <input id="customer" x-model="customer" :placeholder="$t('cart.customerPlaceholder')"
                                class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body placeholder:text-muted" />
                            <p class="mt-1.5 text-xs text-muted" x-text="$t('cart.customerHint')"></p>
                        </div>

                        <dl class="mt-5 space-y-2.5 border-t border-themed pt-4 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-muted" x-text="$t('orderType.' + $store.cart.orderType)"></dt>
                                <dd class="font-medium text-heading" x-text="$store.cart.orderType === 'retirada' ? $t('cart.pickupNote') : $t('cart.counterNote')"></dd>
                            </div>
                        </dl>

                        <div class="mt-4 flex items-center justify-between border-t border-themed pt-4">
                            <span class="text-base font-semibold text-heading" x-text="$t('cart.total')"></span>
                            <span class="text-xl font-bold text-heading" x-text="$price($store.cart.total)"></span>
                        </div>

                        <button type="button" @click="placeOrder()" :disabled="submitting"
                            class="mt-5 flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-brand-500 text-sm font-semibold text-white transition hover:bg-brand-600 disabled:opacity-60">
                            <span x-text="$t('cart.placeOrder')"></span> <x-icon name="arrow-right" :size="18" />
                        </button>
                        <a href="{{ route('menu') }}" class="mt-2 flex h-11 items-center justify-center rounded-xl text-sm font-medium text-muted hover:text-heading" x-text="$t('cart.browseMenu')"></a>
                    </aside>
                </div>
            </div>
        </template>
    </div>
</x-layout.public>
