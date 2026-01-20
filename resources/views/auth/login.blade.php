{{-- resources/views/auth/login.blade.php --}}
<x-guest-layout>
    <div class="min-h-screen flex bg-white">
        {{-- LEFT: Login --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center px-6 sm:px-10 py-12">
            <div class="w-full max-w-md">
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-gray-900">Welcome back</h1>
                    <p class="mt-2 text-sm text-gray-500">Sign in to continue to your ideas</p>
                </div>

                <x-validation-errors class="mb-4" />

                @if (session('status'))
                    <div class="mb-4 font-medium text-sm text-green-600">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <x-label for="email" value="{{ __('Email') }}" />
                        <x-input
                            id="email"
                            class="block mt-1 w-full rounded-xl"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Enter your email"
                        />
                    </div>

                    <div>
                        <x-label for="password" value="{{ __('Password') }}" />
                        <x-input
                            id="password"
                            class="block mt-1 w-full rounded-xl"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                        />
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="flex items-center">
                            <x-checkbox id="remember_me" name="remember" />
                            <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a
                                class="text-sm text-violet-600 hover:text-violet-800 font-medium"
                                href="{{ route('password.request') }}"
                            >
                                {{ __('Forgot password?') }}
                            </a>
                        @endif
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full inline-flex items-center justify-center rounded-xl px-4 py-2.5
                                   text-sm font-semibold text-white
                                   bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600
                                   shadow-sm hover:opacity-95 transition"
                        >
                            {{ __('Sign in') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- RIGHT: Gradient panel --}}
        <div class="hidden lg:flex w-1/2 items-center justify-center px-10"
             style="background: linear-gradient(135deg, #4F46E5 0%, #9333EA 55%, #EC4899 100%);">
            <div class="max-w-md text-white">
                <div class="text-3xl font-extrabold leading-tight">
                    Capture Every Brilliant<br>Idea
                </div>

                <p class="mt-4 text-sm text-white/80 leading-relaxed">
                    Join thousands of creative minds using this app to organize, develop, and bring their ideas to life.
                </p>

                <div class="mt-8 grid grid-cols-3 gap-6">
                    <div>
                        <div class="text-xl font-extrabold">10K+</div>
                        <div class="text-xs text-white/80 mt-1">Active Users</div>
                    </div>
                    <div>
                        <div class="text-xl font-extrabold">50K+</div>
                        <div class="text-xs text-white/80 mt-1">Ideas Captured</div>
                    </div>
                    <div>
                        <div class="text-xl font-extrabold">4.9★</div>
                        <div class="text-xs text-white/80 mt-1">User Rating</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
