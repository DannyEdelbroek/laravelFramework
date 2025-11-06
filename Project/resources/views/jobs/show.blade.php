<x-layout>
    <x-slot:heading>
        jobs listing
    </x-slot:heading>

    <h1 class="text-2xl font-bold mb-2">{{ $job->title }}</h1>
    <p>
        This job pays so much Salary: {{ $job->salary }}
    </p>

    @can('edit', $job)
        <p class="mt-6">
            <x-button href="/jobs/{{ $job->id }}/edit">Edit Job</x-button>
        </p>
    @endcan
</x-layout>