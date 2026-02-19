<div>
   <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cooking Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-green-50 text-gray-800 flex min-h-screen">

  <!-- Sidebar -->
  <aside class="w-64 bg-green-700 text-white flex flex-col">
    <div class="p-6 text-2xl font-bold text-center border-b border-green-600">
      🍳 CookAdmin
    </div>

    <nav class="flex-1 p-4 space-y-2">
      <a href="#" class="block px-4 py-2 rounded bg-green-600 hover:bg-green-500">
        Dashboard
      </a>
      <a href="{{route('formsidebardishes')}}" class="block px-4 py-2 rounded hover:bg-green-600">
        Dishes
      </a>
      
      <a href="{{route('userssidebar')}}" class="block px-4 py-2 rounded hover:bg-green-600">
        Users
      </a>
      <a href="{{route('reviewssidebar')}}" class="block px-4 py-2 rounded hover:bg-green-600">
        Reviews
      </a>
    </nav>

    <div class="p-4 border-t border-green-600"><form action="{{route('logout')}}" method="POST" >
      @csrf
      <button type="submit" class="block px-4 py-2 rounded hover:bg-red-600 text-center">
        Logout
      </button>
</form>
    </div>
  </aside>

  
</div>