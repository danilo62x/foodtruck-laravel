<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="{
            editing: null,
            form: { place: '', area: '', from: '', to: '', mapLabel: '' },
            get today() { return window.fdHelpers.todayLocation($store.shop.stops); },
            openEdit(stop) {
                this.editing = stop;
                this.form = { place: stop.place, area: stop.area, from: stop.from, to: stop.to, mapLabel: stop.mapLabel };
            },
            save() {
                if (!this.editing) return;
                $store.shop.updateStop(this.editing.id, { ...this.form });
                $store.ui.notifySuccess($t('locationAdmin.saved'));
                this.editing = null;
            }
        }">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('locationAdmin.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('locationAdmin.subtitle')"></p>
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('locationAdmin.columns.day')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('locationAdmin.columns.place')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('locationAdmin.columns.area')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('locationAdmin.columns.hours')"></th>
                            <th class="px-5 py-3 text-right font-medium" x-text="$t('manage.columns.actions')"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="stop in $store.shop.stops" :key="stop.id">
                            <tr class="border-b border-themed last:border-0">
                                <td class="px-5 py-3">
                                    <span class="flex items-center gap-2 font-medium text-heading">
                                        <span x-text="$t('days.' + stop.day)"></span>
                                        <span x-show="stop.id === today.id" class="rounded-full bg-brand-500 px-2 py-0.5 text-[10px] font-semibold uppercase text-white" x-text="$t('location.today')"></span>
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-heading" x-text="stop.place"></td>
                                <td class="px-5 py-3 text-muted" x-text="stop.area"></td>
                                <td class="px-5 py-3 text-muted" x-text="stop.from + ' – ' + stop.to"></td>
                                <td class="px-5 py-3 text-right">
                                    <button type="button" @click="openEdit(stop)" :aria-label="$t('common.edit')"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-muted hover:bg-gray-100 hover:text-brand-600 dark:hover:bg-gray-800">
                                        <x-icon name="edit" :size="16" />
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Edit modal --}}
        <div x-show="editing !== null" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-gray-900/50" @click="editing = null"></div>
            <div x-show="editing !== null" x-transition class="surface-card relative z-10 w-full max-w-lg rounded-2xl border p-6 shadow-theme-xl" role="dialog">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-heading" x-text="editing ? $t('locationAdmin.editTitle', { day: $t('days.' + editing.day) }) : ''"></h2>
                    <button type="button" @click="editing = null" class="flex h-9 w-9 items-center justify-center rounded-full text-muted hover:text-heading"><x-icon name="x" :size="20" /></button>
                </div>
                <form @submit.prevent="save()" class="space-y-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('locationAdmin.columns.place')"></label>
                        <input x-model="form.place" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('locationAdmin.columns.area')"></label>
                        <input x-model="form.area" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('locationAdmin.from')"></label>
                            <input x-model="form.from" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('locationAdmin.to')"></label>
                            <input x-model="form.to" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('locationAdmin.mapLabel')"></label>
                        <input x-model="form.mapLabel" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="editing = null" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout.app>
