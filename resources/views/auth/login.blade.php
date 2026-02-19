<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800 flex items-center justify-center min-h-screen">

  <section class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
    <h1 class="text-3xl font-bold text-center mb-6 text-green-700">Login to Your Account</h1>

   
    <form action="{{ route('login') }}" method="POST">
  @csrf

  <label class="block text-gray-700 font-medium">Email</label>
  <input 
    type="email"
    name="email"
    placeholder="you@example.com"
    class="w-full p-2 border border-gray-300 rounded mt-1 mb-4 focus:border-green-500 focus:ring focus:ring-green-200"
    required
  >

  <label class="block text-gray-700 font-medium">Password</label>
  <input 
    type="password"
    name="password"
    placeholder="********"
    class="w-full p-2 border border-gray-300 rounded mt-1 mb-4 focus:border-green-500 focus:ring focus:ring-green-200"
    required
  >

  <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700 mt-4">
    Login
  </button>
</form>


    <p class="text-center text-gray-600 mt-4">
      Don't have an account? 
      <a href="{{ route('register') }}" class="text-green-600 hover:underline">Sign up</a>
    </p>

    <a href="{{ route('home') }}" class="mt-6 inline-block text-green-600 hover:underline text-center w-full">
      ← Back to Home
    </a>
  </section>

</body>
</html>
