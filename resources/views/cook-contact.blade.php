<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<x-common.header />

<body class="bg-gray-50 text-gray-800">

  <section class="container mx-auto p-8 max-w-lg">
    <h1 class="text-3xl font-bold text-center mb-6">Contact Us</h1>

    <form class="bg-white p-6 rounded-lg shadow-md">
      <label class="block text-gray-700 font-medium">Name</label>
      <input type="text"
        class="w-full p-2 border border-gray-300 rounded mt-1 mb-4 focus:border-green-500 focus:ring focus:ring-green-200">

      <label class="block text-gray-700 font-medium">Email</label>
      <input type="email"
        class="w-full p-2 border border-gray-300 rounded mt-1 mb-4 focus:border-green-500 focus:ring focus:ring-green-200">

      <label class="block text-gray-700 font-medium">Message</label>
      <textarea rows="4"
        class="w-full p-2 border border-gray-300 rounded mt-1 mb-4 focus:border-green-500 focus:ring focus:ring-green-200"></textarea>

      <button type="submit"
        class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700 transition">
        Send Message
      </button>
    </form>

    <a href="{{ route('home') }}" class="mt-6 inline-block text-green-600 hover:underline">
      ← Back to Home
    </a>
  </section>

<x-common.footer />

</body>
</html>
