<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="{ get today() { return window.fdHelpers.todayLocation($store.shop.stops); } }">
        <div class="mb-8 text-center">
            <span class="inline-flex items-center gap-2 rounded-full bg-brand-500/10 px-3 py-1 text-xs font-medium text-brand-600 dark:text-brand-400">
                <x-icon name="truck" :size="14" /> <span x-text="$t('location.badge')"></span>
            </span>
            <h1 class="mt-4 text-title-sm font-bold text-heading" x-text="$t('location.title')"></h1>
            <p class="mt-2 text-sm text-muted" x-text="$t('location.subtitle')"></p>
        </div>

        {{-- Today highlight + static map --}}
        <div class="grid gap-6 lg:grid-cols-2">
            <x-foodtruck.location-card stop="today" today="true" />
            <div class="surface-card relative flex min-h-56 items-center justify-center overflow-hidden rounded-2xl border">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_30%,rgba(70,95,255,0.12),transparent_55%),radial-gradient(circle_at_70%_70%,rgba(247,144,9,0.12),transparent_55%)]"></div>
                <div class="relative flex flex-col items-center gap-2 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-500 text-white shadow-theme-md">
                        <x-icon name="map-pin" :size="26" />
                    </span>
                    <p class="text-sm font-semibold text-heading" x-text="today.place"></p>
                    <p class="text-xs text-muted" x-text="today.mapLabel"></p>
                    <a href="#" class="mt-1 inline-flex items-center gap-1.5 text-xs font-medium text-brand-600 hover:text-brand-700">
                        <x-icon name="link" :size="13" /> <span x-text="$t('location.openMap')"></span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Weekly schedule --}}
        <section class="mt-12">
            <h2 class="mb-5 text-lg font-bold text-heading" x-text="$t('location.weekTitle')"></h2>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="stop in $store.shop.stops" :key="stop.id">
                    <x-foodtruck.location-card stop="stop" today="stop.id === today.id" />
                </template>
            </div>
        </section>
    </div>
</x-layout.public>
