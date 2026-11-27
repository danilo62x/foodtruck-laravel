@props([
    'stop' => 'stop',
    'today' => 'false',
])
{{-- LocationCard — `stop` is an Alpine expression (a truck stop object);
     `today` is an Alpine boolean expression. Mirrors foodtruck/react LocationCard. --}}
<div x-data="{ get s() { return {{ $stop }}; }, get isToday() { return {{ $today }}; } }"
    class="surface-card rounded-2xl border p-5 transition"
    :class="isToday ? 'border-brand-500 ring-2 ring-brand-500/15' : 'hover:shadow-theme-md'">
    <div class="flex items-start justify-between gap-3">
        <div class="flex items-center gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                <x-icon name="map-pin" :size="22" />
            </span>
            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-muted" x-text="$t('days.' + s.day)"></p>
                <h3 class="text-sm font-semibold text-heading" x-text="s.place"></h3>
            </div>
        </div>
        <span x-show="isToday" class="rounded-full bg-brand-500 px-2.5 py-1 text-[10px] font-semibold uppercase text-white" x-text="$t('location.today')"></span>
    </div>

    <ul class="mt-4 space-y-1.5 text-sm text-muted">
        <li class="flex items-center gap-2"><x-icon name="map-pin" :size="15" /> <span x-text="s.area"></span></li>
        <li class="flex items-center gap-2"><x-icon name="clock" :size="15" /> <span x-text="s.from + ' – ' + s.to"></span></li>
        <li class="flex items-center gap-2"><x-icon name="truck" :size="15" /> <span x-text="s.mapLabel"></span></li>
    </ul>
</div>
