<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @lang('messages.applications') - {{ $task->title_hr }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 text-sm text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if ($applications->isEmpty())
                    <p>Nema prijava.</p>
                @else
                    <table class="min-w-full border">
                        <thead>
                            <tr>
                                <th class="border px-4 py-2">@lang('messages.students')</th>
                                <th class="border px-4 py-2">Status</th>
                                <th class="border px-4 py-2">@lang('messages.accept')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($applications as $application)
                                <tr>
                                    <td class="border px-4 py-2">
                                        {{ $application->student->name }} ({{ $application->student->email }})
                                    </td>
                                    <td class="border px-4 py-2">
                                        {{ $application->status }}
                                    </td>
                                    <td class="border px-4 py-2">
                                        @if ($application->status === 'pending')
                                            <form method="POST" action="{{ route('applications.accept', $application) }}">
                                                @csrf
                                                <button type="submit" class="px-3 py-1 bg-green-500 text-white rounded">
                                                    @lang('messages.accept')
                                                </button>
                                            </form>
                                        @elseif ($application->status === 'accepted')
                                            ✅
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
