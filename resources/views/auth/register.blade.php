@extends('layouts.app')

@section('content')
    <div class="max-w-md mx-auto">
        <div class="bg-slate-900/60 border border-slate-700 rounded-xl shadow-lg p-6">
            <h1 class="text-xl font-semibold mb-1">Sign up</h1>
            <p class="text-sm text-slate-400 mb-4">
                Create an account to save and revisit your Rubber Ducky sessions.
            </p>

            @if ($errors->any())
                <div class="mb-4 rounded-md border border-red-500/60 bg-red-500/10 px-3 py-2 text-sm text-red-200">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ url('/register') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-200">Name</label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        class="mt-1 block w-full rounded-md border border-slate-700 bg-slate-900/60 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 shadow-sm focus:border-duck-accent focus:ring-1 focus:ring-duck-accent"
                    >
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-200">Email</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        required
                        class="mt-1 block w-full rounded-md border border-slate-700 bg-slate-900/60 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 shadow-sm focus:border-duck-accent focus:ring-1 focus:ring-duck-accent"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-200">Password</label>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            required
                            class="mt-1 block w-full rounded-md border border-slate-700 bg-slate-900/60 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 shadow-sm focus:border-duck-accent focus:ring-1 focus:ring-duck-accent"
                        >
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-200">Confirm password</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            required
                            class="mt-1 block w-full rounded-md border border-slate-700 bg-slate-900/60 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 shadow-sm focus:border-duck-accent focus:ring-1 focus:ring-duck-accent"
                        >
                    </div>
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        class="btn-duck-primary w-full justify-center"
                    >
                        Create account
                    </button>
                </div>
            </form>
        </div>

        <p class="mt-4 text-center text-xs text-slate-400">
            Already have an account?
            <a href="{{ route('login') }}" class="text-duck-accent hover:text-duck-accent/90 underline-offset-2 hover:underline">
                Log in
            </a>
        </p>
    </div>
@endsection

