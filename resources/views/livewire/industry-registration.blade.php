<div class="w-1/2 mr-4">
    <x-label for="industry_id" value="{{ __('Industry') }}"/>
    <select id="industry_id" name="industry_id" required
            x-on:change="$dispatch('industry-id-updated', { industryId: $el.value })"
            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full mt-1">
        <option></option>
        @foreach($industries as $industry)
            <option value="{{ $industry->id }}">{{ $industry->name }}</option>
        @endforeach
    </select>
</div>

