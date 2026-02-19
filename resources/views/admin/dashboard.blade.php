<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cooking Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-green-50 text-gray-800 min-h-screen">
<x-common.header />
  
  <div class="flex">


    <x-common.sidedashboard />

  
    <main class="flex-1 ml-64 p-8">

      <h1 class="text-4xl font-bold mb-8 text-green-700">
        🍳 Cooking Dashboard
      </h1>

      
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-white rounded-xl shadow p-6 border-t-4 border-green-500">
          <h2 class="text-lg font-semibold">Total Dishes</h2>
          <p class="text-3xl text-green-600 mt-2">128</p>
        </div>

        <div class="bg-white rounded-xl shadow p-6 border-t-4 border-green-500">
          <h2 class="text-lg font-semibold">New Orders</h2>
          <p class="text-3xl text-green-600 mt-2">24</p>
        </div>

        <div class="bg-white rounded-xl shadow p-6 border-t-4 border-green-500">
          <h2 class="text-lg font-semibold">Active Users</h2>
          <p class="text-3xl text-green-600 mt-2">512</p>
        </div>

        <div class="bg-white rounded-xl shadow p-6 border-t-4 border-green-500">
          <h2 class="text-lg font-semibold">Pending Reviews</h2>
          <p class="text-3xl text-green-600 mt-2">16</p>
        </div>
      </div>

    
      <h2 class="text-2xl font-bold mb-6 text-green-700">Recent Dishes</h2>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow overflow-hidden">
          <img src="https://source.unsplash.com/400x300/?food" class="w-full h-48 object-cover">
          <div class="p-4">
            <h3 class="font-semibold text-lg">Grilled Chicken</h3>
            <p class="text-gray-600 mt-1">Juicy grilled chicken</p>
          </div>
        </div>

        
        </div>
      </div>

    </main>

  </div>

</body>
</html>
