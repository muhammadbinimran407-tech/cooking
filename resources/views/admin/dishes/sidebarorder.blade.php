<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add Dish</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-green-50 min-h-screen text-gray-800">

<div class="flex min-h-screen">

  <!-- Sidebar -->
  <x-common.sidedashboard />

  <!-- Main Content -->
  <div class="flex-1 flex justify-center p-8">
    <div class="bg-white w-full max-w-xl rounded-2xl shadow-lg p-8">

      <h1 class="text-2xl font-bold text-green-700 mb-6"> Add New Dish</h1>

      <form action="{{ route('dashboard.create.post') }}" method="POST" enctype="multipart/form-data" multiple class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
          <label class="block text-sm font-medium mb-1">Dish Name</label>
          <input type="text" name="name" class="w-full rounded-xl border px-4 py-2">
          @error('name')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

       

        <!-- Price -->
        <div>
          <label class="block text-sm font-medium mb-1">Price</label>
          <input type="number" step="0.01" name="price" class="w-full rounded-xl border px-4 py-2">
          @error('price')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Specialty / Category -->
        <div>
          <label class="block text-sm font-medium mb-1">Specialty / Category</label>
          <input type="text" name="category" class="w-full rounded-xl border px-4 py-2">
          @error('category')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Specialty -->
        <div>
          <label class="block text-sm font-medium mb-1">Specialty</label>
          <input type="text" name="specialty" class="w-full rounded-xl border px-4 py-2">
          @error('specialty')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Bio -->
        <div>
          <label class="block text-sm font-medium mb-1">Bio</label>
          <textarea name="bio" rows="3" class="w-full rounded-xl border px-4 py-2"></textarea>
          @error('bio')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Contact Email -->
        <div>
          <label class="block text-sm font-medium mb-1">Contact Email</label>
          <input type="email" name="email" class="w-full rounded-xl border px-4 py-2">
          @error('email')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Description -->
        <div>
          <label class="block text-sm font-medium mb-1">Description</label>
          <textarea name="description" rows="4" class="w-full rounded-xl border px-4 py-2"></textarea>
          @error('description')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Ingredients -->
        <div>
          <label class="block text-sm font-medium mb-1">Ingredients</label>
          <input type="text" name="ingredients" class="w-full rounded-xl border px-4 py-2">
          @error('ingredients')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>
<div>
          <label class="block text-sm font-medium mb-1">Cover Image</label>
          <input type="file" name="cover_image" class="w-full rounded-xl border px-4 py-2">
          @error('cover_image')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Submit -->
        <button type="submit"
          class="w-full bg-green-600 text-white py-3 rounded-xl hover:bg-green-700 transition">
          Save Dish
        </button>

      </form>
    </div>
  </div>

</div>
</body>
</html>
