<button {{ $attributes->merge(['class' => 'rounded-md font-bold text-2xl bg-indigo-800 px-6 py-2 font-semibold text-white shadow-sm hover:bg-indigo-500 mt-5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600', 'type' => 'submit']) }}>
    {{ $slot }}
</button>
