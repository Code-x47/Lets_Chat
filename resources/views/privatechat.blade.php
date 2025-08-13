
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Chat UI</title>
  <script src="https://cdn.tailwindcss.com"></script>
  @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="bg-gray-100">
  <div id="app" class="h-screen flex flex-col">
    <!-- Header (outside Vue) -->
    <div class="flex items-center gap-3 p-4 border-b bg-white">
      <img src="https://ui-avatars.com/api/?name={{ urlencode($friend->name) }}&background=4f46e5&color=fff&size=64" alt="{{ $friend->name }}" class="w-12 h-12 rounded-full">
      <div>
        <div class="font-semibold text-gray-800">{{ $friend->name }}</div>
        <div class="text-sm text-gray-500">{{ $friend->email }}</div>
      </div>
    </div>

    <!-- Vue Component (takes full remaining height) -->
    <div class="flex-1">
      <chat-component 
       :friend="{{ $friend }}"
       :current-user="{{ auth()->user() }}"
      />
    </div>
  </div>
</body>




</html>
