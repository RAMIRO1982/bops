<div x-data="{ open: false }" {{ $attributes->merge(['class' => 'flex justify-center']) }}>
    <!-- Trigger -->
    <span x-on:click="open = true">
        {{ $button }}
    </span>

    <!-- Modal -->
    <div
        x-show="open"
        style="display: none"
        x-on:keydown.escape.prevent.stop="open = false"
        role="dialog"
        aria-modal="true"
        x-id="['modal-title']"
        :aria-labelledby="$id('modal-title')"
        class="fixed inset-0 z-10 overflow-y-auto"
    >
        <!-- Overlay -->
        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-50"></div>

        <!-- Panel -->
        <div
            x-show="open" x-transition
            x-on:click="open = false"
            class="relative flex min-h-screen items-center justify-center p-4"
        >
            <div
                x-on:click.stop
                x-trap.noscroll.inert="open"
                class="relative w-full max-w-xl overflow-y-auto rounded-xl bg-white p-6 md:p-8 shadow-lg"
            >
                <!-- Title -->
                <h2 class="text-xl md:text-2xl font-bold text-black font-sans text-left" :id="$id('modal-title')">{{ __('You are not logged in') }}</h2>

                <!-- Content -->
                <p class="mt-2 text-gray-600 text-sm md:text-base font-normal text-left">{{ $message }}</p>

                <!-- Buttons -->
                <div class="mt-8 flex space-x-6 justify-center">
                    <a href="{{ route('login') }}" x-on:click="showLoading = true"
                            class="rounded-md border border-gray-200 bg-gray-300 hover:bg-gray-400 text-gray-800 px-5 py-2 font-semibold text-sm md:text-base w-fit">{{ __('Log in') }}</a>
                    <a href="{{ route('register') }}" x-on:click="showLoading = true"
                            class="rounded-md border border-gray-200 bg-gray-300 hover:bg-gray-400 text-gray-800 px-5 py-2 font-semibold text-sm md:text-base w-fit">{{ __('Register') }}</a>
                </div>
            </div>
        </div>
    </div>
</div>
