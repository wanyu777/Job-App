<x-layout>

<x-page-header>Log In</x-page-header>

    <div class="max-w-md mx-auto p-4 rounded-md shadow-md">
        <form action="/login" method="post" class="max-w-screen-sm">
            @csrf

            <x-form-field>
                <x-form-label for="email">Email</x-form-label>
                <x-form-input name="email" value="{{ old('email') }}"  id="email" required />
                <p>
            <x-form-error name="email" />
            </p>
            </x-form-field>

            <x-form-field>
                <x-form-label for="password">Password</x-form-label>
                <x-form-input name="password" id="password" type="password" required />
                <p>
            <x-form-error name="password" />
            </p>
            </x-form-field>

            <div class="flex justify-center align-items-center space-x-4">
                <x-form-button>Log In</x-form-button>
            </div>
            
        </form>

    </div>
</x-layout>
