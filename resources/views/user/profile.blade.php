<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile - Everstill</title>
  <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
  @vite('resources/css/app.css')
</head>
<body class="bg-linear-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen">

  <!-- Navigation Bar -->
  <nav class="bg-white shadow-md border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <div class="flex items-center space-x-3">
          <div class="flex items-center justify-center w-10 h-10 bg-linear-to-br from-blue-600 to-indigo-700 rounded-full">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
            </svg>
          </div>
          <div>
            <h1 class="text-xl font-bold text-gray-800">Everstill</h1>
            <p class="text-xs text-gray-500 italic">Daily Devotion</p>
          </div>
        </div>

        <div class="flex items-center space-x-4">
          <a href="{{ route('dashboard.user') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition duration-200">
            Dashboard
          </a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition duration-200">
              Logout
            </button>
          </form>
        </div>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Page Header -->
    <div class="mb-8">
      <h2 class="text-3xl font-bold text-gray-800 mb-2">My Profile</h2>
      <p class="text-gray-600">Manage your account information</p>
    </div>

    <!-- Success Message -->
    @if (session('success'))
      <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6">
        <p class="font-medium">{{ session('success') }}</p>
      </div>
    @endif

    <!-- Profile Card -->
    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100 mb-6">
      
      <!-- Avatar Section -->
      <div class="flex justify-center mb-6">
        <div class="h-24 w-24 bg-linear-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold text-4xl shadow-lg">
          {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
        </div>
      </div>

      <!-- Profile Form -->
      <form method="POST" action="{{ route('user.profile.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Name Field -->
        <div>
          <label for="name" class="block text-gray-700 font-semibold mb-2">Full Name</label>
          <input 
            type="text" 
            id="name"
            name="name" 
            value="{{ old('name', auth()->user()->name) }}"
            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition duration-200 bg-gray-50 focus:bg-white"
            required
          >
          @error('name')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Email Field -->
        <div>
          <label for="email" class="block text-gray-700 font-semibold mb-2">Email Address</label>
          <input 
            type="email" 
            id="email"
            name="email" 
            value="{{ old('email', auth()->user()->email) }}"
            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition duration-200 bg-gray-50 focus:bg-white"
            required
          >
          @error('email')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-200 pt-6">
          <h3 class="text-lg font-semibold text-gray-800 mb-4">Change Password</h3>
          <p class="text-sm text-gray-600 mb-4">Leave blank if you don't want to change your password</p>
        </div>

        <!-- Current Password -->
        <div>
          <label for="current_password" class="block text-gray-700 font-semibold mb-2">Current Password</label>
          <input 
            type="password" 
            id="current_password"
            name="current_password" 
            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition duration-200 bg-gray-50 focus:bg-white"
            placeholder="Enter current password"
          >
          @error('current_password')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- New Password -->
        <div>
          <label for="new_password" class="block text-gray-700 font-semibold mb-2">New Password</label>
          <input 
            type="password" 
            id="new_password"
            name="new_password" 
            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition duration-200 bg-gray-50 focus:bg-white"
            placeholder="Enter new password (min. 8 characters)"
          >
          @error('new_password')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Confirm New Password -->
        <div>
          <label for="new_password_confirmation" class="block text-gray-700 font-semibold mb-2">Confirm New Password</label>
          <input 
            type="password" 
            id="new_password_confirmation"
            name="new_password_confirmation" 
            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition duration-200 bg-gray-50 focus:bg-white"
            placeholder="Re-enter new password"
          >
        </div>

        <!-- Submit Button -->
        <div class="pt-6">
          <button 
            type="submit" 
            class="w-full px-8 py-3 bg-linear-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition duration-300 transform hover:-translate-y-0.5"
          >
            Update Profile
          </button>
        </div>
      </form>
    </div>

    <!-- Account Info -->
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
      <div class="flex items-start space-x-3">
        <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <div class="text-sm text-blue-800">
          <p class="font-medium">Account Information</p>
          <p class="text-blue-700 mt-1">User ID: <span class="font-semibold">{{ auth()->user()->id }}</span></p>
          <p class="text-blue-700">Role: <span class="font-semibold capitalize">{{ auth()->user()->role }}</span></p>
        </div>
      </div>
    </div>

  </div>

</body>
</html>