@props([
    'status' => 'order.status',
])
{{-- OrderStatusTimeline — vertical status flow (recebido → preparando → pronto →
     entregue). `status` is an Alpine expression. Mirrors foodtruck/react. --}}
<ol x-data="{
        get flow() { return window.fdHelpers.orderFlow(); },
        get currentIdx() { return this.flow.indexOf({{ $status }}); },
    }"
    class="relative space-y-6">
    <template x-for="(s, i) in flow" :key="s">
        <li class="relative flex gap-4"
            x-data="{ get done() { return i < currentIdx; }, get active() { return i === currentIdx; }, get reached() { return i <= currentIdx; }, get isLast() { return i === flow.length - 1; } }">
            <span x-show="!isLast"
                class="absolute left-[19px] top-10 h-[calc(100%-8px)] w-0.5"
                :class="done ? 'bg-brand-500' : 'bg-gray-200 dark:bg-gray-700'"></span>
            <span class="relative z-10 flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-2 transition"
                :class="[reached ? 'border-brand-500 bg-brand-500 text-white' : 'border-gray-300 text-gray-400 dark:border-gray-700', active ? 'ring-4 ring-brand-500/20' : '']"
                :style="reached ? '' : 'background-color: var(--tx-card-bg)'">
                <span x-show="done"><x-icon name="check" :size="18" :strokeWidth="2.2" /></span>
                <span x-show="!done">
                    @foreach (\App\Support\FdData::statusMeta() as $sid => $meta)
                        <span x-show="s === '{{ $sid }}'" x-cloak><x-icon name="{{ $meta['icon'] }}" :size="18" :strokeWidth="2.2" /></span>
                    @endforeach
                </span>
            </span>
            <div class="pt-1.5">
                <p class="text-sm font-semibold" :class="reached ? 'text-heading' : 'text-muted'" x-text="$t('orderStatus.' + s)"></p>
                <p class="text-xs text-muted" x-text="$t('orderStatusDesc.' + s)"></p>
            </div>
        </li>
    </template>
</ol>
