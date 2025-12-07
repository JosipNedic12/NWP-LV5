<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @lang('messages.create_task')
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('tasks.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            @lang('messages.title_hr')
                        </label>
                        <input type="text" name="title_hr" value="{{ old('title_hr') }}" class="mt-1 block w-full border rounded px-3 py-2">
                        @error('title_hr')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            @lang('messages.title_en')
                        </label>
                        <input type="text" name="title_en" value="{{ old('title_en') }}" class="mt-1 block w-full border rounded px-3 py-2">
                        @error('title_en')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            @lang('messages.description_hr')
                        </label>
                        <textarea name="description_hr" class="mt-1 block w-full border rounded px-3 py-2" rows="4">{{ old('description_hr') }}</textarea>
                        @error('description_hr')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            @lang('messages.description_en')
                        </label>
                        <textarea name="description_en" class="mt-1 block w-full border rounded px-3 py-2" rows="4">{{ old('description_en') }}</textarea>
                        @error('description_en')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            @lang('messages.study_type')
                        </label>
                        <select name="study_type" class="mt-1 block w-full border rounded px-3 py-2">
                            <option value="strucni">@lang('messages.strucni')</option>
                            <option value="preddiplomski">@lang('messages.preddiplomski')</option>
                            <option value="diplomski">@lang('messages.diplomski')</option>
                        </select>
                        @error('study_type')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end">
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded">
                            @lang('messages.save')
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
