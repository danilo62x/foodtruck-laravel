<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($tabs = [['key' => 'profile', 'icon' => 'user'], ['key' => 'truck', 'icon' => 'truck'], ['key' => 'notifications', 'icon' => 'bell']])
    <div x-data="{
            tab: 'profile',
            profile: { name: $store.auth.user?.name || '', email: $store.auth.user?.email || '', role: $store.auth.user?.role || '' },
            truck: { name: $store.auth.user?.truck || 'Smash & Roll', phone: '(11) 99876-5432', instagram: '@smashandroll', avgPrep: 12, pixKey: 'contato@smashandroll.com' },
            notif: { newOrders: true, ready: true, daily: false, marketing: false },
            saveProfile() { $store.auth.updateProfile(this.profile); $store.ui.notifySuccess($t('settings.profile.saved')); },
            saveTruck() { $store.auth.updateProfile({ truck: this.truck.name }); $store.ui.notifySuccess($t('settings.truck.saved')); },
            saveNotif() { $store.ui.notifySuccess($t('settings.notifications.saved')); }
        }">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('settings.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('settings.subtitle')"></p>
        </div>

        <div class="surface-card rounded-2xl border p-6">
            {{-- Tabs --}}
            <div class="mb-6 flex gap-1 border-b border-themed">
                @foreach ($tabs as $tab)
                    <button type="button" @click="tab = '{{ $tab['key'] }}'"
                        class="flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition"
                        :class="tab === '{{ $tab['key'] }}' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-heading'">
                        <x-icon name="{{ $tab['icon'] }}" :size="16" /> <span x-text="$t('settings.tabs.{{ $tab['key'] }}')"></span>
                    </button>
                @endforeach
            </div>

            {{-- Profile --}}
            <form x-show="tab === 'profile'" @submit.prevent="saveProfile()" class="max-w-xl space-y-4">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-brand-500 text-base font-bold text-white"
                        x-text="(profile.name || '?').split(' ').slice(0,2).map(w => (w[0]||'').toUpperCase()).join('')"></span>
                    <button type="button" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('settings.profile.changePhoto')"></button>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.name')"></label>
                        <input x-model="profile.name" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.email')"></label>
                        <input x-model="profile.email" type="email" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.role')"></label>
                    <input x-model="profile.role" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                </div>
                <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('settings.profile.save')"></button>
            </form>

            {{-- Truck --}}
            <form x-show="tab === 'truck'" x-cloak @submit.prevent="saveTruck()" class="max-w-xl space-y-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.truck.name')"></label>
                        <input x-model="truck.name" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.truck.phone')"></label>
                        <input x-model="truck.phone" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.truck.instagram')"></label>
                        <input x-model="truck.instagram" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.truck.avgPrep')"></label>
                        <input x-model="truck.avgPrep" type="number" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.truck.pixKey')"></label>
                    <input x-model="truck.pixKey" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                </div>
                <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
            </form>

            {{-- Notifications --}}
            <div x-show="tab === 'notifications'" x-cloak class="max-w-xl">
                @foreach (['newOrders', 'ready', 'daily', 'marketing'] as $key)
                    <div class="flex items-center justify-between border-b border-themed py-4 last:border-0">
                        <div>
                            <p class="text-sm font-medium text-heading" x-text="$t('settings.notifications.{{ $key }}')"></p>
                            <p class="text-xs text-muted" x-text="$t('settings.notifications.{{ $key }}Desc')"></p>
                        </div>
                        <button type="button" role="switch" :aria-checked="notif.{{ $key }}" @click="notif.{{ $key }} = !notif.{{ $key }}"
                            class="relative inline-flex h-6 w-11 items-center rounded-full transition" :class="notif.{{ $key }} ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-600'">
                            <span class="inline-block h-5 w-5 transform rounded-full bg-white transition" :class="notif.{{ $key }} ? 'translate-x-5' : 'translate-x-0.5'"></span>
                        </button>
                    </div>
                @endforeach
                <button type="button" @click="saveNotif()" class="mt-5 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
            </div>
        </div>
    </div>
</x-layout.app>
