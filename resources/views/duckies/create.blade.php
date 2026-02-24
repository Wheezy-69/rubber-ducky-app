@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto card-duck p-6">
        <h1 class="text-2xl font-bold mb-4 text-slate-900">Log a new Rubber Ducky session</h1>
        <p class="text-gray-700 mb-6">
            Describe the problem you’re working through and how long you spent talking it out.
        </p>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-50 border border-red-200 text-red-700 text-sm">
                <strong class="block mb-1">There were some problems with your input:</strong>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('duckies.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="title" class="block text-sm font-medium text-gray-800">Problem title</label>
                <input
                    type="text"
                    name="title"
                    id="title"
                    value="{{ old('title') }}"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    placeholder="e.g. Debugging an unexpected 500 error"
                    required
                >
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-800">
                    Description (what you tried, what you learned)
                </label>
                <textarea
                    name="description"
                    id="description"
                    rows="4"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    placeholder="Dump your thoughts here…"
                >{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="difficulty" class="block text-sm font-medium text-gray-800">Difficulty</label>
                    <select
                        name="difficulty"
                        id="difficulty"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    >
                        <option value="">Select difficulty (optional)</option>
                        <option value="Low" {{ old('difficulty') === 'Low' ? 'selected' : '' }}>Low</option>
                        <option value="Medium" {{ old('difficulty') === 'Medium' ? 'selected' : '' }}>Medium</option>
                        <option value="High" {{ old('difficulty') === 'High' ? 'selected' : '' }}>High</option>
                    </select>
                </div>

                <div>
                    <label for="time_spent_minutes" class="block text-sm font-medium text-gray-800">
                        Time spent (minutes)
                    </label>
                    <input
                        type="number"
                        name="time_spent_minutes"
                        id="time_spent_minutes"
                        value="{{ old('time_spent_minutes') }}"
                        min="0"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        placeholder="e.g. 30"
                    >
                </div>
            </div>

            <div class="flex justify-between items-center pt-4">
                <a href="{{ route('duckies.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                    Cancel and go back
                </a>
                <button
                    type="submit"
                    class="btn-duck-primary"
                >
                    Save session
                </button>
            </div>
        </form>
    </div>
@endsection
