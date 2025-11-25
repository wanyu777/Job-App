<x-layout>

<x-page-header>Register</x-page-header>

    <div class="max-w-md mx-auto p-4 rounded-md shadow-md">
        <form action="/register" method="post" enctype="multipart/form-data" class="max-w-screen-sm">
            @csrf

            <x-form-field>
                <x-form-label for="name">Name</x-form-label>
                <x-form-input name="name" value="{{ old('name') }}" id="name" required />
                <p>
            <x-form-error name="name" />
            </p>
            </x-form-field>

            <x-form-field>
                <x-form-label for="email">Email</x-form-label>
                <x-form-input name="email" value="{{ old('email') }}" id="email" required />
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

            <x-form-field>
                <x-form-label for="password_confirmation">Confirm Password</x-form-label>
                <x-form-input name="password_confirmation" id="password_confirmation" type="password" type="password" required />
                <p>
            <x-form-error name="password_confirmation" />
            </p>
            </x-form-field>

            <x-divider />

            <x-form-field>
                <x-form-label for="employer">Employer Name</x-form-label>
                <x-form-input name="employer" value="{{ old('employer') }}"  id="employer" required />
                <p>
            <x-form-error name="employer" />
            </p>
            </x-form-field>
            <x-form-field>
                <x-form-label for="employer_logo">Employer logo</x-form-label>
                <x-form-input name="employer_logo" id="employer_logo" type="file" />
                <p>
            <x-form-error name="employer_logo" />
            </p>
            </x-form-field>


            <div class="flex justify-center align-items-center space-x-2">
                <x-form-button>Register</x-form-button>
            </div>
            
        </form>

    </div>
</x-layout>
