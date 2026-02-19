<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cooking Website | Home</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<x-common.header />
<body class="bg-gray-50 text-gray-800">

  <section class="container mx-auto p-8">
    <h1 class="text-4xl font-bold text-center mb-8">Welcome to Delicious Kitchen</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <!-- Example Dish Card -->
       
      @foreach($cooks as $item)
      <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <img src="{{ $item->images->first()?->image_url ?? $item->image_url }}" alt="Dish Image" class="w-full h-48 object-cover">
        <div class="p-4">
          <h2 class="text-xl font-semibold">{{ $item->name }}</h2>
          <p class="mt-2 text-gray-600">{{ $item->description }}</p>
          <a href="{{ route('cook-detail', $item->slug) }}" class="inline-block mt-4 text-indigo-600 hover:underline">
            View Details
          </a>
        </div>
      </div>
      @endforeach
    </div>
  </section>
<x-common.footer />
</body>
</html>
