<x-layout>
<x-page-header>Results</x-page-header>
<div class="mt-6 space-y-3">
    @foreach($jobs as $job)
    <x-job-card-wide :job="$job"/>
    @endforeach
</div>
</x-layout>