<div x-data="{ open: true }" {{ $attributes->class(['flex justify-center']) }}>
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
                class="relative w-full max-w-2xl overflow-y-auto rounded-xl bg-white p-12 shadow-lg"
            >
                <!-- Title -->
                <h2 class="text-3xl font-bold" :id="$id('modal-title')">Complete your company information</h2>

                <!-- Content -->
                <p class="mt-2 text-gray-600">A little more info will help us customize your experience</p>

                <!-- Buttons -->
                <div class="mt-8 flex space-x-2">
                    <button type="button" x-on:click="open = false"
                            class="rounded-md border border-gray-200 px-5 py-2.5 bg-primary text-white">
                        Yes, sure!
                    </button>

                    <button type="button" x-on:click="open = false" wire:click="remindMeLater"
                            class="rounded-md border border-gray-200 px-5 py-2.5 bg-primary-100 ">
                        Remind me later
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
