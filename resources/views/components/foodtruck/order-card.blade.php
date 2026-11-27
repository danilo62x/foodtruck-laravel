@props([
    'order' => 'order',
])
{{-- OrderCard (queue) — `order` is an Alpine expression. Advances status via the
     fd-shop store and can "call" the senha. Mirrors foodtruck/react OrderCard. --}}
<div x-data="{
        get o() { return {{ $order }}; },
        get next() { return window.fdHelpers.nextStatus(this.o.status); },
        advance() {
            $store.shop.advanceOrderStatus(this.o.code);
            $store.ui.notifySuccess($t('kds.advanced', { code: this.o.code }));
        },
        call() {
            $store.ui.notifySuccess($t('kds.called', { senha: this.o.senha }));
        }
    }"
    class="surface-card rounded-xl border p-4 shadow-theme-xs">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
            <span class="flex h-7 min-w-7 items-center justify-center rounded-lg bg-brand-50 px-1.5 text-sm font-bold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400" x-text="o.senha"></span>
            <span class="text-sm font-bold text-heading" x-text="o.code"></span>
        </div>
        <span class="text-xs text-muted" x-text="$time(o.createdAt)"></span>
    </div>

    <p class="mt-1.5 flex items-center gap-1.5 text-xs text-muted">
        <span x-show="o.type === 'retirada'"><x-icon name="shopping-bag" :size="13" /></span>
        <span x-show="o.type === 'balcao'"><x-icon name="utensils" :size="13" /></span>
        <span x-text="$t('orderType.' + o.type) + ' · ' + o.customer"></span>
    </p>

    <ul class="mt-3 space-y-1.5">
        <template x-for="(line, i) in o.lines" :key="i">
            <li class="text-sm text-body">
                <span class="font-medium text-heading" x-text="line.qty + '×'"></span>
                <span x-text="$t('menu.items.' + line.nameKey + '.name')"></span>
                <span x-show="window.fdHelpers.describeConfig(line.addOns)" class="block pl-5 text-xs text-muted"
                    x-text="'+ ' + window.fdHelpers.describeConfig(line.addOns)"></span>
                <span x-show="line.note" class="block pl-5 text-xs italic text-muted" x-text="'“' + line.note + '”'"></span>
            </li>
        </template>
    </ul>

    <div class="mt-3 flex items-center justify-between border-t border-themed pt-3">
        <x-foodtruck.status-pill status="o.status" size="sm" />
        <span class="text-sm font-bold text-heading" x-text="$price(o.total)"></span>
    </div>

    <div class="mt-3 flex gap-2">
        <button type="button" x-show="o.status === 'pronto'" @click="call()"
            class="flex h-9 flex-1 items-center justify-center gap-1.5 rounded-lg border border-success-500 text-sm font-medium text-success-600 transition hover:bg-success-50 dark:hover:bg-success-500/10">
            <x-icon name="bell" :size="15" /> <span x-text="$t('kds.callSenha', { senha: o.senha })"></span>
        </button>
        <button type="button" x-show="next" @click="advance()"
            class="flex h-9 flex-1 items-center justify-center gap-1.5 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
            <span x-text="$t('kds.advanceTo', { status: $t('orderStatus.' + next) })"></span>
            <x-icon name="arrow-right" :size="15" />
        </button>
    </div>
</div>
