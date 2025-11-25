
<x-form-field>
    <x-form-label for="schedule">Schedule</x-form-label>
    <select {{ $attributes->merge(['class' => 'rounded-xl bg-white/10 border border-white/10 px-5 py-4 w-full'])}}>
        {{ $slot }}
    </select>
</x-form-field>