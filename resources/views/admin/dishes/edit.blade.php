<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Dish</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-green-50 min-h-screen text-gray-800">

<div class="flex min-h-screen">

  <!-- Sidebar -->
  <x-common.sidedashboard />

  <!-- Main Content -->
  <div class="flex-1 flex justify-center p-8">

    <div class="bg-white w-full max-w-xl rounded-2xl shadow-lg p-8">

      <h1 class="text-2xl font-bold text-green-700 mb-6">
        ✏️ Edit Dish
      </h1>

      <form action="#" 
        >

    
        <!-- Dish Name -->
        <div>
          <label class="block text-sm font-medium mb-1">Dish Name</label>
          <input type="text" name="name"
          
            class="w-full rounded-xl border px-4 py-2 focus:ring-2 focus:ring-green-400">
        </div>

        <!-- Price -->
        <div>
          <label class="block text-sm font-medium mb-1">Price</label>
          <input type="number" step="0.01" name="price"
           
            class="w-full rounded-xl border px-4 py-2 focus:ring-2 focus:ring-green-400">
        </div>

        <!-- Category -->
        <div>
          <label class="block text-sm font-medium mb-1">Category</label>
          <input type="text" name="category"
          
            class="w-full rounded-xl border px-4 py-2">
        </div>

        <!-- Ingredients -->
        <div>
          <label class="block text-sm font-medium mb-1">Ingredients</label>
          <input type="text" name="ingredients"
         
            class="w-full rounded-xl border px-4 py-2">
        </div>

        <!-- Description -->
        <div>
          <label class="block text-sm font-medium mb-1">Description</label>
          <textarea name="description" rows="4"
            class="w-full rounded-xl border px-4 py-2"></textarea>
        </div>

        <!-- Image -->
        <div>
          <label class="block text-sm font-medium mb-1">Dish Image</label>
          <input type="file" name="image_url"
            class="w-full rounded-xl border px-3 py-2">
          
          
            <img src="#" alt="Current Dish Image"
                 class="w-24 h-24 rounded-lg mt-2 object-cover">
          
        </div>

        <!-- Available -->
        <div class="flex items-center gap-2">
          <input type="checkbox" name="available">
          <label class="text-sm">Available</label>
        </div>

        <!-- Buttons -->
        <div class="flex gap-4 pt-4">
          <button type="submit"
            class="flex-1 bg-green-600 text-white py-3 rounded-xl hover:bg-green-700 transition">
            Update Dish
          </button>

          <a href="{{ route('formsidebardishes') }}"
             class="flex-1 text-center bg-gray-200 text-gray-800 py-3 rounded-xl hover:bg-gray-300 transition">
            Cancel
          </a>
        </div>

      </form>

    </div>
  </div>
</div>

</body>
</html>
