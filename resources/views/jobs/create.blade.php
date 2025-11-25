<x-layout>

<x-page-header>Post Job</x-page-header>

    <div class="max-w-md mx-auto p-4 rounded-md shadow-md">
    <form action="/jobs" method="post" class="max-w-screen-sm">
            @csrf

            <x-form-field>
                <x-form-label for="title">Title</x-form-label>
                <x-form-input name="title" value="{{ old('title') }}"  id="title" required />
                <p>
                <x-form-error name="title" />
                </p>
            </x-form-field>
            <x-form-field>
                <x-form-label for="salary">Salary</x-form-label>
                <x-form-input name="salary" value="{{ old('salary') }}"  id="salary" required />
                <p>
                <x-form-error name="salary" />
                </p>
            </x-form-field>
            <x-form-field>
                <x-form-label for="location">Location</x-form-label>
                <x-form-input name="location" value="{{ old('location') }}"  id="location" required />
                <p>
                <x-form-error name="location" />
                </p>
            </x-form-field>

            <x-select name="schedule">
                <option>Full Time</option>
                <option>Part Time</option>
            </x-select>

            <x-form-field>
               <x-form-label for="url">URL</x-form-label>
                <x-form-input name="url" value="{{ old('url') }}"  id="url" placeholder="http://..." required />
                <p>
                <x-form-error name="url" />
                </p>
            </x-form-field>
            
            <x-checkbox name="featured">Feature (cost extra)</x-checkbox>

            <x-divider />

            <x-form-field>
            <x-form-label for="tags">Tags (comma separated)</x-form-label>
                <x-form-input name="tags" value="{{ old('tags') }}"  id="tags" placeholder="Frontend, Backend, ..." required />
                <p>
                <x-form-error name="tags" />
                </p>
            </x-form-field>

            <div class="flex justify-center align-items-center space-x-4">
                <x-form-button>Publish</x-form-button>
            </div>
            
        </form>

    </div>
</x-layout>
