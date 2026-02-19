<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<x-common.header />
<body class="bg-gray-50 text-gray-800">

  <section class="container mx-auto p-8 max-w-2xl text-center">
    <h1 class="text-4xl font-bold mb-6">About Delicious Kitchen</h1>

    <p class="text-lg text-gray-700 leading-relaxed">
      Welcome to Delicious Kitchen — your go‑to place for tasty recipes!
      We love cooking and sharing flavorful dishes from around the world.
    </p>

    <p class="mt-4 text-gray-700 leading-relaxed">
      Our mission is to inspire and empower food lovers to cook at home with joy.
    </p>

    <a href="{{ route('home') }}" class="mt-8 inline-block text-indigo-600 hover:underline">
      ← Back to Home
    </a>
  </section>
<x-common.footer />
</body>
</html>
