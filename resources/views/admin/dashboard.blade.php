<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold mb-4">Welcome, {{ auth()->user()->name }}!</h3>
                        <div class="space-y-3">
                            <p class="text-lg">
                                <strong>Email:</strong> {{ auth()->user()->email }}
                            </p>
                            <p class="text-lg">
                                <strong>Role:</strong> 
                                <span class="inline-block px-3 py-1 rounded-full bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 font-semibold">
                                    {{ ucfirst(auth()->user()->role) }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 p-4 bg-blue-50 dark:bg-blue-900 rounded-lg border border-blue-200 dark:border-blue-700">
                        <h4 class="text-lg font-semibold mb-2 text-blue-900 dark:text-blue-100">Admin Panel</h4>
                        <p class="text-blue-800 dark:text-blue-200">
                            You have full access to manage the system. 
                            You can view, edit, and delete all resources.
                        </p>
                    </div>

                    <div class="mt-6">
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
