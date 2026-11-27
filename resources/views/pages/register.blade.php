<x-layout.blank :pageTitle="$pageTitle ?? null">
    <div class="relative flex min-h-screen items-center justify-center bg-gradient-to-br from-brand-50 via-white to-brand-100 px-4 py-10 dark:from-gray-900 dark:via-gray-dark dark:to-gray-900" x-data>
        <div class="absolute inset-0 -z-10 overflow-hidden">
            <div class="absolute -top-32 -right-32 h-96 w-96 rounded-full bg-brand-200/40 blur-3xl dark:bg-brand-500/10"></div>
            <div class="absolute -bottom-32 -left-32 h-96 w-96 rounded-full bg-warning-100/60 blur-3xl dark:bg-brand-700/10"></div>
        </div>

        <div class="w-full max-w-md">
            <div class="mb-6 flex flex-col items-center">
                <a href="{{ route('home') }}" class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-500 text-white shadow-theme-md">
                    <x-icon name="truck" :size="26" />
                </a>
                <h1 class="mt-5 text-title-sm font-bold text-heading" x-text="$t('auth.registerTitle')"></h1>
                <p class="mt-2 text-center text-sm text-muted" x-text="$t('auth.registerSubtitle')"></p>
            </div>

            <div class="surface-card rounded-2xl border p-6 shadow-theme-md md:p-8">
                <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-heading" for="name" x-text="$t('auth.name')"></label>
                            <input id="name" name="name" class="focus-ring h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body dark:bg-gray-900" />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-heading" for="truck" x-text="$t('auth.truckName')"></label>
                            <input id="truck" name="truck" class="focus-ring h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body dark:bg-gray-900" />
                        </div>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" for="email" x-text="$t('auth.email')"></label>
                        <input id="email" name="email" type="email" required placeholder="seu@email.com" class="focus-ring h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body dark:bg-gray-900" />
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" for="password" x-text="$t('auth.password')"></label>
                        <input id="password" name="password" type="password" required placeholder="••••••••" class="focus-ring h-11 w-full rounded-lg border border-themed bg-gray-50 px-3 text-sm text-body dark:bg-gray-900" />
                    </div>
                    <button type="submit"
                        class="flex h-11 w-full items-center justify-center rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600 focus-ring"
                        x-text="$t('auth.registerCta')"></button>

                    @error('global')
                        <p class="rounded-lg bg-error-50 px-4 py-2 text-center text-sm text-error-600 dark:bg-error-500/15 dark:text-error-500">{{ $message }}</p>
                    @enderror
                </form>

                <p class="mt-5 text-center text-sm text-muted">
                    <span x-text="$t('auth.haveAccount')"></span>
                    <a href="{{ route('login') }}" class="font-medium text-brand-600 hover:text-brand-700" x-text="$t('auth.loginCta')"></a>
                </p>
            </div>
        </div>
    </div>
</x-layout.blank>
