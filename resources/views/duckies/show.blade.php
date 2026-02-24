@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('duckies.index') }}" class="text-sm text-blue-600 hover:underline">
                ← Back to all entries
            </a>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h2 class="text-2xl font-bold mb-1">{{ $ducky->title }}</h2>
                    <p class="text-gray-500 text-sm">
                        Logged {{ $ducky->created_at->format('d M Y, H:i') }}
                        ({{ $ducky->created_at->diffForHumans() }})
                    </p>
                </div>

                <div class="text-right text-sm space-y-2">
                    @if($ducky->difficulty)
                        @php
                            $color = [
                                'Low' => 'bg-green-100 text-green-800',
                                'Medium' => 'bg-yellow-100 text-yellow-800',
                                'High' => 'bg-red-100 text-red-800',
                            ][$ducky->difficulty] ?? 'bg-gray-100 text-gray-800';
                        @endphp
                        <span class="inline-flex items-center px-2 py-0.5 rounded {{ $color }}">
                            Difficulty: {{ $ducky->difficulty }}
                        </span>
                    @endif

                    @if($ducky->time_spent_minutes)
                        <p class="text-gray-700">
                            Time spent: <strong>{{ $ducky->time_spent_minutes }} minutes</strong>
                        </p>
                    @endif
                </div>
            </div>

            @if($ducky->description)
                <div class="mt-4">
                    <h3 class="text-lg font-semibold mb-2">What you wrote</h3>
                    <p class="text-gray-800 whitespace-pre-line">{{ $ducky->description }}</p>
                </div>
            @else
                <p class="mt-4 text-gray-500 text-sm">
                    No detailed notes were added for this session.
                </p>
            @endif
        </div>
    </div>
@endsection