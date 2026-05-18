<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                    Admin Panel
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-4">Welcome, {{ auth()->user()->name }}!</h3>
                    <p class="text-gray-600 mb-4">{{ __("You're logged into GameStore.") }}</p>
                    
                    @if(auth()->user()->isAdmin())
                        <div class="mt-6 p-4 bg-purple-50 border border-purple-200 rounded-lg">
                            <h4 class="text-lg font-semibold text-purple-900 mb-2">Admin Access</h4>
                            <p class="text-purple-700 mb-4">You have administrator privileges. Visit the admin panel to manage users and system settings.</p>
                            <a href="{{ route('admin.dashboard') }}" class="inline-block px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 transition">
                                Go to Admin Panel
                            </a>
                        </div>
                    @else
                        <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                            <h4 class="text-lg font-semibold text-blue-900 mb-2">Role Information</h4>
                            <p class="text-blue-700">Your account role: <span class="font-bold">Regular User</span></p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
