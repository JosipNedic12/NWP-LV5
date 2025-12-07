<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @lang('messages.available_tasks')
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 text-sm text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full border">
                    <thead>
                        <tr>
                            <th class="border px-4 py-2">@lang('messages.title_hr')</th>
                            <th class="border px-4 py-2">@lang('messages.title_en')</th>
                            <th class="border px-4 py-2">@lang('messages.study_type')</th>
                            <th class="border px-4 py-2">Nastavnik</th>
                            <th class="border px-4 py-2">@lang('messages.apply')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tasks as $task)
                            <tr>
                                <td class="border px-4 py-2">{{ $task->title_hr }}</td>
                                <td class="border px-4 py-2">{{ $task->title_en }}</td>
                                <td class="border px-4 py-2">@lang('messages.' . $task->study_type)</td>
                                <td class="border px-4 py-2">{{ $task->teacher->name }}</td>
                                <td class="border px-4 py-2">
                                    <form method="POST" action="{{ route('student.tasks.apply', $task) }}">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-blue-500 text-white rounded">
                                            @lang('messages.apply')
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
