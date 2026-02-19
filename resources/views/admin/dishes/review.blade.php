<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reviews Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-green-50 min-h-screen text-gray-800">

<div class="flex min-h-screen">

  <!-- Sidebar -->
  <x-common.sidedashboard />

  <!-- Main Content -->
  <main class="flex-1 p-8">

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-3xl font-bold text-green-700">⭐ Reviews</h1>
    </div>

    <!-- Reviews Table -->
    <div class="bg-white rounded-2xl shadow overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-green-100 text-green-800">
          <tr>
            <th class="px-6 py-3 text-left">ID</th>
            <th class="px-6 py-3 text-left">User</th>
            <th class="px-6 py-3 text-left">Dish</th>
            <th class="px-6 py-3 text-left">Rating</th>
            <th class="px-6 py-3 text-left">Review</th>
            <th class="px-6 py-3 text-left">Status</th>
            <th class="px-6 py-3 text-left">Actions</th>
          </tr>
        </thead>

        <tbody class="divide-y">

          <!-- Review Row -->
          <tr class="hover:bg-gray-50">
            <td class="px-6 py-4">1</td>
            <td class="px-6 py-4 font-medium">Ahmed Khan</td>
            <td class="px-6 py-4">Chicken Biryani</td>
            <td class="px-6 py-4 text-yellow-500">★★★★★</td>
            <td class="px-6 py-4 max-w-xs truncate">
              Amazing taste and quick delivery!
            </td>
            <td class="px-6 py-4">
              <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                Approved
              </span>
            </td>
            <td class="px-6 py-4 space-x-2">
              <button class="text-blue-600 hover:underline">View</button>
              <button class="text-yellow-600 hover:underline">Hide</button>
              <button class="text-red-600 hover:underline">Delete</button>
            </td>
          </tr>

          <tr class="hover:bg-gray-50">
            <td class="px-6 py-4">2</td>
            <td class="px-6 py-4 font-medium">Ali Raza</td>
            <td class="px-6 py-4">Beef Burger</td>
            <td class="px-6 py-4 text-yellow-500">★★★☆☆</td>
            <td class="px-6 py-4 max-w-xs truncate">
              Taste was good but delivery was late.
            </td>
            <td class="px-6 py-4">
              <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                Pending
              </span>
            </td>
            <td class="px-6 py-4 space-x-2">
              <button class="text-green-600 hover:underline">Approve</button>
              <button class="text-red-600 hover:underline">Delete</button>
            </td>
          </tr>

        </tbody>
      </table>
    </div>

  </main>
</div>

</body>
</html>
