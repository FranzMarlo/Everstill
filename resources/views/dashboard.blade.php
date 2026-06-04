<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Everstill</title>
  <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
  @vite('resources/css/app.css')
</head>
<body class="bg-linear-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen">

  <!-- Navigation Bar -->
  <nav class="bg-white shadow-md border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <!-- Logo & Brand -->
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

        <!-- User Info & Logout -->
        <div class="flex items-center space-x-4">
          <div class="text-right hidden sm:block">
            <p class="text-sm font-medium text-gray-800">{{ auth()->user()->name ?? 'User Name' }}</p>
            <p class="text-xs text-gray-500">
              @if(auth()->user()->role == 'admin')
                <span class="text-indigo-600 font-semibold">Admin</span>
              @else
                <span class="text-blue-600 font-semibold">Member</span>
              @endif
            </p>
          </div>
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
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Welcome Section -->
    <div class="mb-8">
      <h2 class="text-3xl font-bold text-gray-800 mb-2">
        Welcome back, {{ auth()->user()->name ?? 'Friend' }}
      </h2>
      <p class="text-gray-600">May your day be filled with peace and purpose</p>
    </div>

    <!-- Dashboard Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      
      @if(auth()->user()->role == 'admin')
        <!-- ADMIN DASHBOARD -->
        
        <!-- Users Management Card -->
        <a href="{{ route('admin.users') }}" class="group">
          <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-6 border border-gray-100 hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
              <div class="p-3 bg-linear-to-br from-purple-500 to-indigo-600 rounded-xl shadow-md">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
              </div>
              <svg class="w-5 h-5 text-gray-400 group-hover:text-indigo-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Users</h3>
            <p class="text-gray-600 text-sm">View and manage all registered users</p>
          </div>
        </a>

        <!-- Devotions Management Card -->
        <a href="{{ route('admin.devotions') }}" class="group">
          <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-6 border border-gray-100 hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
              <div class="p-3 bg-linear-to-br from-blue-500 to-cyan-600 rounded-xl shadow-md">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
              </div>
              <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">All Devotions</h3>
            <p class="text-gray-600 text-sm">View and moderate all devotions</p>
          </div>
        </a>

        <!-- My Profile Card -->
        <a href="{{ route('admin.profile') }}" class="group">
          <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-6 border border-gray-100 hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
              <div class="p-3 bg-linear-to-br from-purple-500 to-pink-600 rounded-xl shadow-md">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
              </div>
              <svg class="w-5 h-5 text-gray-400 group-hover:text-purple-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">My Profile</h3>
            <p class="text-gray-600 text-sm">View and edit your profile settings</p>
          </div>
        </a>
        

      @else
        <!-- USER DASHBOARD -->
        
        <!-- My Devotions Card -->
        <a href="{{ route('user.devotions') }}" class="group">
          <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-6 border border-gray-100 hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
              <div class="p-3 bg-linear-to-br from-blue-500 to-indigo-600 rounded-xl shadow-md">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
              </div>
              <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">My Devotions</h3>
            <p class="text-gray-600 text-sm">View your personal devotion journal</p>
          </div>
        </a>

        <!-- Add New Devotion Card -->
        <a href="{{ route('user.devotions.create') }}" class="group">
          <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-6 border border-gray-100 hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
              <div class="p-3 bg-linear-to-br from-emerald-500 to-teal-600 rounded-xl shadow-md">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
              </div>
              <svg class="w-5 h-5 text-gray-400 group-hover:text-emerald-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Add Devotion</h3>
            <p class="text-gray-600 text-sm">Create a new devotion entry</p>
          </div>
        </a>

        <!-- My Profile Card -->
        <a href="{{ route('user.profile') }}" class="group">
          <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-6 border border-gray-100 hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
              <div class="p-3 bg-linear-to-br from-purple-500 to-pink-600 rounded-xl shadow-md">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
              </div>
              <svg class="w-5 h-5 text-gray-400 group-hover:text-purple-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">My Profile</h3>
            <p class="text-gray-600 text-sm">View and edit your profile settings</p>
          </div>
        </a>
      @endif

    </div>

    <div class="mt-12 bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
      <div class="text-center max-w-2xl mx-auto">
        <svg class="w-12 h-12 text-blue-500 mx-auto mb-4" fill="currentColor" viewBox="0 0 24 24">
          <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
        </svg>
        <p class="text-xl text-gray-700 italic leading-relaxed mb-4">
          "Be still, and know that I am God; I will be exalted among the nations, I will be exalted in the earth."
        </p>
        <p class="text-sm text-gray-500 font-medium">— Psalm 46:10</p>
      </div>
    </div>

  </div>

</body>
</html>