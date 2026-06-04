<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Everstill</title>
  <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
   @vite('resources/css/app.css')
</head>
<body class="bg-linear-to-br from-blue-50 via-indigo-50 to-purple-50 flex items-center justify-center min-h-screen p-4">

  <div class="w-full max-w-md">
    <!-- Logo/Brand Section -->
    <div class="text-center mb-8">
      <div class="inline-flex items-center justify-center w-16 h-16 bg-linear-to-br from-blue-600 to-indigo-700 rounded-full mb-4 shadow-lg">
        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
        </svg>
      </div>
      <h1 class="text-3xl font-bold text-gray-800 mb-1">Everstill</h1>
      <p class="text-sm text-gray-600 italic">Daily Devotion in God's Word</p>
    </div>

    <!-- Login Card -->
    <div class="bg-white shadow-2xl rounded-3xl p-8 backdrop-blur-sm bg-opacity-95">
      <h2 class="text-2xl font-semibold text-center text-gray-800 mb-2">Welcome Back</h2>
      <p class="text-center text-gray-500 text-sm mb-6">Enter to continue your spiritual journey</p>

      @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-6 text-sm">
          <p class="font-medium">{{ $errors->first() }}</p>
        </div>
      @endif

      <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
        @csrf

        <div>
          <label class="block text-gray-700 font-medium mb-2 text-sm">Email Address</label>
          <input 
            type="email" 
            name="email" 
            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition duration-200 bg-gray-50 focus:bg-white"
            placeholder="Enter your email"
            required
          >
        </div>

        <div>
          <label class="block text-gray-700 font-medium mb-2 text-sm">Password</label>
          <input 
            type="password" 
            name="password" 
            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition duration-200 bg-gray-50 focus:bg-white"
            placeholder="Enter your password"
            required
          >
        </div>

        <div class="flex items-center justify-between text-sm">
          <label class="flex items-center text-gray-600 cursor-pointer">
            <input type="checkbox" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 mr-2">
            <span>Remember me</span>
          </label>
          <a href="#" class="text-blue-600 hover:text-blue-700 font-medium">Forgot password?</a>
        </div>

        <button 
          type="submit" 
          class="w-full bg-linear-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-semibold py-3 rounded-xl shadow-lg hover:shadow-xl transition duration-300 transform hover:-translate-y-0.5"
        >
          Sign In
        </button>
      </form>

      <!-- Divider with verse -->
      <div class="mt-8 pt-6 border-t border-gray-200">
        <p class="text-center text-xs text-gray-500 italic leading-relaxed">
          "Be still, and know that I am God"<br>
          <span class="text-gray-400">— Psalm 46:10</span>
        </p>
      </div>
    </div>

    <!-- Footer -->
    <div class="text-center mt-6">
      <p class="text-xs text-gray-500">
        © 2026 Everstill. Nurturing faith daily.
      </p>
    </div>
  </div>

</body>
</html>