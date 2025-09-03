<x-app-layout>
    <!-- Header -->
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            
            <!-- Left side: Avatar + Name -->
            <div class="flex items-center space-x-4">
                <!-- Profile Picture -->
                <img src="{{ auth()->user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=4f46e5&color=fff&size=64' }}"
                     alt="{{ auth()->user()->name }}"
                     class="w-12 h-12 rounded-full border-2 border-indigo-600 shadow-sm">

                <!-- User Name -->
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200">
                    👋 Welcome, {{ auth()->user()->name }}
                </h2>
            </div>

            <!-- Update Profile Picture Button -->
            <a href="{{ route('edit.user',$me->id) }}"
               class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow transition w-full sm:w-auto text-center">
                ✏️ Update Profile Picture
            </a>
        </div>
    </x-slot>

    <!-- Background Wrapper -->
    <div class="min-h-screen bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Main Card -->
            <div class="bg-white shadow-xl rounded-2xl p-6 sm:p-10">
                <h2 class="text-2xl sm:text-3xl font-bold mb-6 text-gray-800">
                    💬 Select a User to Chat
                </h2>

                <!-- User Grid -->
                <div class="grid gap-6 grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                    @forelse ($users as $user)
                        <div class="border rounded-2xl p-5 shadow-md hover:shadow-xl transition duration-300 bg-white hover:bg-indigo-50">
                            <a href="{{ route('privatechat', $user->id) }}" class="flex items-center space-x-4">
                                
                                <!-- Avatar -->
                                <div class="flex-shrink-0">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=4f46e5&color=fff&size=64"
                                         alt="{{ $user->name }}"
                                         class="w-14 h-14 rounded-full border-2 border-indigo-600 shadow-sm">
                                </div>

                                <!-- User Info -->
                                <div class="flex flex-col">
                                    <span class="font-semibold text-gray-900 text-lg">{{ $user->name }}</span>
                                    <span class="text-sm text-gray-600 truncate">{{ $user->email }}</span>
                                    <span class="text-xs text-gray-400 mt-1">Joined: {{ $user->created_at->format('M d, Y') }}</span>
                                    <span class="text-xs text-indigo-600 mt-2 font-medium">
                                        {{ $user->is_admin ? '⭐ Admin' : '👤 User' }}
                                    </span>
                                </div>
                            </a>
                        </div>
                    @empty
                        <p class="text-gray-500">No users found.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
