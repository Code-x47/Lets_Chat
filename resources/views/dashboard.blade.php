<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{auth()->user()->name}}
        </h2>
      
    </x-slot>

    <!--<div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>-->

 

<div class="bg-white shadow rounded-lg p-6 mt-6">
    <h2 class="text-2xl font-semibold mb-4">Select a User to Chat</h2>

   

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @forelse ($users as $user)
            <div class="border rounded-xl p-4 shadow hover:shadow-md transition duration-300 cursor-pointer hover:bg-gray-50">
                <div class="flex items-center space-x-4">
                   <a href="{{route('privatechat',$user->id)}}"> 
                    <div class="flex-shrink-0">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=4f46e5&color=fff&size=64" alt="{{ $user->name }}" class="w-12 h-12 rounded-full">
                    </div>
                    <div>
                        <div class="font-semibold text-gray-800">{{ $user->name }}</div>
                        <div class="text-sm text-gray-500">{{ $user->email }}</div>
                        <div class="text-xs text-gray-400 mt-1">{{ $user->created_at->format('M d, Y') }}</div>
                        <div class="text-xs text-indigo-600 mt-1 font-medium">{{ $user->is_admin ? 'Admin' : 'User' }}</div>
                    </div>
                   </a>
                </div>
            </div>
        @empty
            <p class="text-gray-500">No users found.</p>
        @endforelse
    </div>
</div>




</x-app-layout>
