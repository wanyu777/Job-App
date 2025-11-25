@props(['job'])
    <x-panel class="flex flex-col text-center mt-4">
            <div class="self-start text-sm font-bold">{{ $job->employer->name }}</div>
            <div class="py-8">
                <h3 class="group-hover:text-blue-600 group-hover:text-2xl font-bold text-xl transition-colors duration-500">
                    <a href="{{ $job->url }}">
                        {{ $job->title }}
                    </a>
                </h3>
                <p class="group-hover:text-sm font-bold">{{ $job->salary }}</p>
            </div>
            <div class="flex justify-between items-center mt-auto">
                <div>
                @foreach($job->tags as $tag)
            <x-tag :tag="$tag" size="small" />
            @endforeach

                </div>
                <img src="{{ $job->employer->logo }}" alt="image" class="rounded w-10 h-10">
            </div>
        <!-- </div> -->
</x-panel>