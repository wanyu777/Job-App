@props(['job'])
    <x-panel class="flex gap-x-6">
<div>
    <img src="{{ $job->employer->logo }}" alt="image" class="rounded-xl w-20 h-20">
</div>
        <div class="flex-1 flex flex-col">
            <a class="self-start text-sm text-gray-400">{{ $job->employer->name }}</a>
           
                <h3 class="font-bold text-lg group-hover:text-blue-600 group-hover:text-2xl font-bold text-xl transition-colors duration-500">
                <a href="{{ $job->url }}">
                        {{ $job->title }}
                    </a>

                </h3>
                <p class="text-sm text-gray-400 mt-auto">{{ $job->salary }}</p>
            
            </div>

                <div>
                @foreach($job->tags as $tag)
            <x-tag :tag="$tag" />
            @endforeach
                </div>

        <!-- </div> -->
</x-panel>