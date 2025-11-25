@php
$defaults = [
    'type' => 'checkbox',
    ];
    @endphp

    
<x-form-field>
    <x-form-label for="checkbox">Feature (cost extra)</x-form-label>
    <div class="rounded-xl bg-white/10 border border-white/10 px-5 py-4 w-full">
        <input {{ $attributes($defaults) }}>
        <span class="pl-1">{{ $slot }}</span>

    </div>
</x-form-field>