<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Users Management</title>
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
      <h1 class="text-3xl font-bold text-green-700">👥 Users</h1>
      <a href="#"
        class="bg-green-600 text-white px-5 py-2 rounded-xl font-semibold hover:bg-green-700 transition">
        + Add User
      </a>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl shadow overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-green-100 text-green-800">
          <tr>
            <th class="px-6 py-3 text-left">ID</th>
            <th class="px-6 py-3 text-left">Name</th>
            <th class="px-6 py-3 text-left">Email</th>
            <th class="px-6 py-3 text-left">Role</th>
            <th class="px-6 py-3 text-left">Status</th>
            <th class="px-6 py-3 text-left">Actions</th>
          </tr>
        </thead>

        <tbody class="divide-y">
          <!-- Row -->
          <tr class="hover:bg-gray-50">
            <td class="px-6 py-4">1</td>
            <td class="px-6 py-4 font-medium">Muhammad Ali</td>
            <td class="px-6 py-4">ali@gmail.com</td>
            <td class="px-6 py-4">Admin</td>
            <td class="px-6 py-4">
              <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                Active
              </span>
            </td>
            <td class="px-6 py-4 space-x-2">
              <button class="text-blue-600 hover:underline">Edit</button>
              <button class="text-red-600 hover:underline">Delete</button>
            </td>
          </tr>

          <tr class="hover:bg-gray-50">
            <td class="px-6 py-4">2</td>
            <td class="px-6 py-4 font-medium">Ahmed Khan</td>
            <td class="px-6 py-4">ahmed@gmail.com</td>
            <td class="px-6 py-4">User</td>
            <td class="px-6 py-4">
              <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                Pending
              </span>
            </td>
            <td class="px-6 py-4 space-x-2">
              <button class="text-blue-600 hover:underline">Edit</button>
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
