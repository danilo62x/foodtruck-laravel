<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($hours = \App\Support\FdData::hourSeries())
    @php($topItems = \App\Support\FdData::topItems())

    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="{
            get m() { return window.fdHelpers.computeMetrics($store.shop.orders); },
            get today() { return window.fdHelpers.todayLocation($store.shop.stops); },
            get recent() { return [...$store.shop.orders].sort((a,b) => new Date(b.createdAt) - new Date(a.createdAt)).slice(0, 6); }
        }">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('dashboard.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('dashboard.welcome', { name: $store.auth.user?.name || '' })"></p>
        </div>

        {{-- KPIs --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-ui.stats-card titleKey="dashboard.kpis.orders" value="m.ordersToday" icon="inbox" accent="info" trend="up" trendValue="11%" />
            <x-ui.stats-card titleKey="dashboard.kpis.sales" value="$price(m.salesToday)" icon="dollar" accent="brand" trend="up" trendValue="9%" />
            <x-ui.stats-card titleKey="dashboard.kpis.avgTicket" value="$price(m.avgTicket)" icon="ticket" accent="success" trend="up" trendValue="4%" />
            <x-ui.stats-card titleKey="dashboard.kpis.queue" value="m.queue" icon="flame" accent="warning" />
        </div>

        {{-- Where the truck is today --}}
        <div class="mt-5 surface-card flex flex-wrap items-center gap-4 rounded-2xl border p-5">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                <x-icon name="map-pin" :size="22" />
            </span>
            <div class="flex-1">
                <p class="text-xs font-medium uppercase tracking-wide text-muted" x-text="$t('dashboard.todayLocation')"></p>
                <p class="text-sm font-semibold text-heading" x-text="today.place + ' · ' + today.area"></p>
            </div>
            <p class="text-sm text-muted" x-text="$t('days.' + today.day) + ' · ' + today.from + ' – ' + today.to"></p>
            <a href="{{ route('app.location') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.edit')"></a>
        </div>

        {{-- Charts --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.salesTitle')"></h3>
                <div class="mt-4" x-data="salesChart()" x-init="render()" x-ref="el"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.topTitle')"></h3>
                <div class="mt-4" x-data="topChart()" x-init="render()" x-ref="el"></div>
            </div>
        </div>

        {{-- Recent orders + ranking --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.recentOrders')"></h3>
                    <a href="{{ route('app.orders') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed text-muted">
                                <th class="pb-2 pr-4 font-medium" x-text="$t('kds.columns.senha')"></th>
                                <th class="pb-2 pr-4 font-medium" x-text="$t('kds.columns.code')"></th>
                                <th class="pb-2 pr-4 font-medium" x-text="$t('kds.columns.customer')"></th>
                                <th class="pb-2 pr-4 font-medium" x-text="$t('kds.columns.status')"></th>
                                <th class="pb-2 pr-4 font-medium" x-text="$t('kds.columns.time')"></th>
                                <th class="pb-2 text-right font-medium" x-text="$t('kds.columns.total')"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="o in recent" :key="o.code">
                                <tr class="border-b border-themed last:border-0">
                                    <td class="py-3 pr-4 font-bold text-brand-600" x-text="o.senha"></td>
                                    <td class="py-3 pr-4 font-medium text-heading" x-text="o.code"></td>
                                    <td class="py-3 pr-4 text-muted" x-text="o.customer"></td>
                                    <td class="py-3 pr-4"><x-foodtruck.status-pill status="o.status" size="sm" /></td>
                                    <td class="py-3 pr-4 text-muted" x-text="$time(o.createdAt)"></td>
                                    <td class="py-3 text-right font-semibold text-heading" x-text="$price(o.total)"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.topRanking')"></h3>
                <ul class="mt-4 space-y-4">
                    @foreach ($topItems as $i => $item)
                        <li class="flex items-center gap-3">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-brand-50 text-xs font-bold text-brand-600 dark:bg-brand-500/15">{{ $i + 1 }}</span>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-heading" x-text="$t('menu.items.{{ $item['nameKey'] }}.name')"></p>
                                <p class="text-xs text-muted" x-text="$t('dashboard.unitsSold', { count: {{ $item['sold'] }} })"></p>
                            </div>
                            <span class="text-sm font-semibold text-brand-600 dark:text-brand-400" x-text="$compact({{ $item['revenue'] }})"></span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const FD_HOURS = @json($hours);
            const FD_TOP = @json($topItems);

            function chartBase() {
                const dark = Alpine.store('ui').darkMode;
                const fg = dark ? '#98a2b3' : '#667085';
                const grid = dark ? '#1f2937' : '#e4e7ec';
                return {
                    chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
                    grid: { borderColor: grid, strokeDashArray: 4 },
                    tooltip: { theme: dark ? 'dark' : 'light' },
                    legend: { labels: { colors: fg } },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                };
            }

            function salesChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'area', height: 300 },
                            colors: ['#465fff', '#f79009'],
                            fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
                            legend: { ...base.legend, show: true, position: 'top' },
                            xaxis: { categories: FD_HOURS.hours },
                            yaxis: { labels: { formatter: (v) => window.fdHelpers.formatCompact(v) } },
                            series: [
                                { name: $t('dashboard.salesLegend'), data: FD_HOURS.sales },
                                { name: $t('dashboard.ordersLegend'), data: FD_HOURS.orders },
                            ],
                        });
                        this.chart.render();
                    },
                };
            }

            function topChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'bar', height: 300 },
                            plotOptions: { bar: { horizontal: true, borderRadius: 4, distributed: true, barHeight: '62%' } },
                            colors: ['#465fff', '#12b76a', '#f79009', '#0ba5ec', '#f04438'],
                            legend: { show: false },
                            dataLabels: { enabled: true },
                            xaxis: { categories: FD_TOP.map(i => $t('menu.items.' + i.nameKey + '.name')) },
                            series: [{ name: $t('dashboard.soldLegend'), data: FD_TOP.map(i => i.sold) }],
                        });
                        this.chart.render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
