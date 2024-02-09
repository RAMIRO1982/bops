<div>
    <form wire:submit.prevent="save" id="create-supplier-request-form">
        <div class="flex flex-col mb-4">
            <label
                class="mb-2 font-semibold text-neutral-900 dark:text-neutral-200"
                for="service">
                Industria*
            </label>
            <select
                class="rounded-md border-none bg-neutral-100 dark:bg-neutral-700 text-neutral-800 dark:text-neutral-200"
                id="service_id"
                wire:model="form.service_id"
                wire:change="changeSegments"
                required
            >
                <option value="">- Selecciona una Industria -</option>
                @foreach($industries as $industry)
                    <option value="{{ $industry->id }}">{{ $industry->name }}</option>
                @endforeach
            </select>
            <div>
                @error('form.service_id') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="flex flex-col mb-4">
            <label
                class="mb-2 font-semibold text-neutral-900 dark:text-neutral-200"
                for="segment_id">
                Segmento*
            </label>
            <select
                class="rounded-md border-none bg-neutral-100 dark:bg-neutral-700 text-neutral-800 dark:text-neutral-200"
                id="segment_id"
                wire:model="form.segment_id"
                required
            >
                <option value="">- Selecciona un Segmento -</option>
                @foreach($segments as $segment)
                    <option value="{{ $segment->id }}">{{ $segment->name }}</option>
                @endforeach
            </select>
            <div>
                @error('form.segment_id') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="flex">
            <div class="flex flex-col mb-4 w-1/2 mr-8">
                <label
                    class="mb-2 font-semibold text-neutral-900 dark:text-neutral-200"
                    for="phone">
                    Donde necesito el producto?*
                </label>
                <input
                    class="rounded-md border-none bg-neutral-100 dark:bg-neutral-700 text-neutral-800 dark:text-neutral-200"
                    type="tel"
                    id="phone"
                    wire:model="form.phone"
                    placeholder="Ciudad">
                <div>
                    @error('form.phone') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="flex flex-col mb-4 w-1/2">
                <label
                    class="mb-2 font-semibold text-neutral-900 dark:text-neutral-200"
                    for="phone">
                    Teléfono
                </label>
                <input
                    class="rounded-md border-none bg-neutral-100 dark:bg-neutral-700 text-neutral-800 dark:text-neutral-200"
                    type="tel"
                    id="phone"
                    wire:model="form.phone"
                    placeholder="Teléfono">
                <div>
                    @error('form.phone') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>
        <div class="flex flex-col mb-4">
            <label class="mb-2 font-semibold text-neutral-900 dark:text-neutral-200"
                   for="description">
                Descripción</label>
            <textarea
                class="rounded-md border-none bg-neutral-100 dark:bg-neutral-700 text-neutral-800 dark:text-neutral-200"
                id="description"
                wire:model="form.description"
                rows="3"></textarea>
            <div>
                @error('form.description') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>
    </form>
    @if($successMessage !== '')
        <div class="bg-green-200 rounded rounded-lg px-2 py-1 text-center">{{ $successMessage }}</div>
    @endif
</div>
@push('js')
    <script>
        document.addEventListener('livewire:initialized', () => {
            document.getElementById('send-supplier-request').addEventListener('click', (event) => {
                @this.
                save();
            });

            document.getElementById('createSupplierRequestModal').addEventListener('hide.te.modal', (e) => {
                @this.
                set('successMessage', '');
            });
        });
    </script>
@endpush
