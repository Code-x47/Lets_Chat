<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Chat UI</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex flex-col md:flex-row h-screen">

  <!-- Sidebar -->
  <div class="w-full md:w-1/4 bg-white border-r overflow-y-auto">
    <div class="p-4 font-bold text-xl border-b">Friends</div>

    <div class="divide-y">
        @foreach ($users as $user)
            
        
      <div class="flex items-center gap-3 p-4 hover:bg-indigo-100 transition cursor-pointer">
        <img src="https://ui-avatars.com/api/?name=John+Doe" class="w-10 h-10 rounded-full" alt="User" />
        <div>
          <div class="font-semibold text-gray-800">{{$user['name']}}</div>
          <div class="text-sm text-gray-500 truncate w-40">{{$user['email']}}</div>
        </div>
      </div>
      @endforeach
    </div>
  </div>

  <!-- Chat Area -->
  <div class="flex-1 flex flex-col bg-white">
    <!-- Header -->
    <div class="flex items-center gap-3 p-4 border-b bg-white">
      <img src="https://ui-avatars.com/api/?name=John+Doe" class="w-10 h-10 rounded-full" alt="User" />
      <div>
        <div class="font-semibold text-gray-800">John Doe</div>
        <div class="text-sm text-gray-500">john@example.com</div>
      </div>
    </div>

    <!-- Messages -->
    <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50">
      <div class="flex justify-start">
        <div class="bg-gray-200 text-gray-900 px-4 py-2 rounded-xl max-w-xs text-sm">
          Hi there! 👋
        </div>
      </div>
      <div class="flex justify-end">
        <div class="bg-indigo-500 text-white px-4 py-2 rounded-xl max-w-xs text-sm">
          Hello! How can I help you today?
        </div>
      </div>
      <div class="flex justify-start">
        <div class="bg-gray-200 text-gray-900 px-4 py-2 rounded-xl max-w-xs text-sm">
          I have a question about your services.
        </div>
      </div>
    </div>

    <!-- Input -->
    <div class="p-4 border-t bg-white">
      <div class="flex items-center gap-2">
        <input
          type="text"
          placeholder="Type a message..."
          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:ring-indigo-300"
        />
        <button class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded-lg transition">
          Send
        </button>
      </div>
    </div>
  </div>
</div>

</body>
</html>
