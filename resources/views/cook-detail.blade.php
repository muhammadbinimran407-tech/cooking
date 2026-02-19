<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dish Details</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<x-common.header />
<body class="bg-gray-50 text-gray-800">

  <section class="container mx-auto p-8 max-w-3xl">
    <img src="{{ $khana->images->first()?->image_url ?? $khana->image_url }}" alt="Dish Image" class="w-full rounded-lg shadow-lg object-cover h-96">

    <h1 class="text-3xl font-bold mt-6">{{ $khana->name }}</h1>
    <p class="text-gray-600 mt-2">Category: {{ $khana->category }}</p>

    <div class="mt-4 text-gray-700">
      <h2 class="text-2xl font-semibold">Ingredients</h2>
      <p class="text-gray-600 mt-2">{{$khana->ingrdients}}
    
    </div>

</div>
<!-- Cook Images -->    
    @if ($khana->images->isNotEmpty())
      <div class="mt-8">
        <h2 class="text-2xl font-semibold mb-4">Cook's Gallery</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          @foreach($khana->images as $item)
            <div class="flex flex-col items-center bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
              <img src="{{$item->image_url}}"
                   alt="Cook preparation"
                   class="w-full h-48 object-cover rounded-lg mb-4">
              <h3 class="text-lg font-semibold text-center">Preparation Step</h3>
              <p class="text-sm text-gray-500 text-center mt-2">Prepared with care</p>
            </div>
          @endforeach
        </div>
      </div>
    @endif

    <div class="mt-6 text-gray-700">
      <h2 class="text-2xl font-semibold"></h2>
      <p class="mt-2 leading-relaxed">
        Add instructions here step by step to prepare this lovely dish.
      </p>
    </div>

    <a href="{{ route('home') }}" class="mt-8 inline-block text-indigo-600 hover:underline">
      ← Back to Home
    </a>
  </section>
<x-common.footer />
</body>
</html>
