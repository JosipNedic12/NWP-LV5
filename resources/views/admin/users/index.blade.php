<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @lang('messages.users')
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
                            <th class="border px-4 py-2">ID</th>
                            <th class="border px-4 py-2">Name</th>
                            <th class="border px-4 py-2">Email</th>
                            <th class="border px-4 py-2">@lang('messages.role')</th>
                            <th class="border px-4 py-2">@lang('messages.change_role')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td class="border px-4 py-2">{{ $user->id }}</td>
                                <td class="border px-4 py-2">{{ $user->name }}</td>
                                <td class="border px-4 py-2">{{ $user->email }}</td>
                                <td class="border px-4 py-2">{{ $user->role }}</td>
                                <td class="border px-4 py-2">
                                    <form method="POST" action="{{ route('admin.users.updateRole', $user) }}">
                                        @csrf
                                        <select name="role" class="border rounded px-2 py-1">
                                            <option value="admin" @selected($user->role === 'admin')>@lang('messages.admin')</option>
                                            <option value="nastavnik" @selected($user->role === 'nastavnik')>@lang('messages.teacher')</option>
                                            <option value="student" @selected($user->role === 'student')>@lang('messages.student')</option>
                                        </select>
                                        <button type="submit" class="ml-2 px-3 py-1 bg-blue-500 text-white rounded">
                                            OK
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
