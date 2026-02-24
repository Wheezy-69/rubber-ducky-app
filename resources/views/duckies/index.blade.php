@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Rubber Ducky entries</h1>
            <p class="text-gray-700 text-sm">Track the problems you’ve talked through and how long they took.</p>
        </div>
        <a
            href="{{ route('duckies.create') }}"
            class="btn-duck-primary"
        >
            + Log new session
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 rounded bg-green-50 border border-green-200 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($duckies->isEmpty())
        <div class="text-center py-10 card-duck">
            <p class="text-gray-800 mb-4">No entries yet. Your future self will thank you for logging the first one.</p>
            <a
                href="{{ route('duckies.create') }}"
                class="btn-duck-primary"
            >
                Log your first problem
            </a>
        </div>
    @else
        <div class="space-y-3">
            @foreach($duckies as $ducky)
                <a
                    href="{{ route('duckies.show', $ducky) }}"
                    class="block card-duck p-4"
                >
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">
                                {{ $ducky->title }}
                            </h2>
                            @if($ducky->description)
                                <p class="mt-1 text-sm text-gray-600 line-clamp-2">
                                    {{ $ducky->description }}
                                </p>
                            @endif
                        </div>
                        <div class="text-right text-xs text-gray-500">
                            <p>{{ $ducky->created_at->diffForHumans() }}</p>
                            @if($ducky->time_spent_minutes)
                                <p>{{ $ducky->time_spent_minutes }} min</p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-2 flex items-center gap-2 text-xs">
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
                    </div>
                </a>
            @endforeach
        </div>
    @endif
@endsection