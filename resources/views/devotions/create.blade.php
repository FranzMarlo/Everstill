<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Devotion - Everstill</title>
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
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Breadcrumb -->
    <div class="mb-6">
      <nav class="flex items-center space-x-2 text-sm text-gray-600">
        <a href="{{ route('dashboard.user') }}" class="hover:text-blue-600 transition">Dashboard</a>
        <span>/</span>
        <a href="{{ route('user.devotions') }}" class="hover:text-blue-600 transition">My Devotions</a>
        <span>/</span>
        <span class="text-gray-800 font-medium">Add New Devotion</span>
      </nav>
    </div>

    <!-- Page Header -->
    <div class="mb-8">
      <h2 class="text-3xl font-bold text-gray-800 mb-2">Create New Devotion</h2>
      <p class="text-gray-600">Share your spiritual reflections and insights</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
      
      @if (session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6">
          <p class="font-medium">{{ session('success') }}</p>
        </div>
      @endif

      @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-6">
          <p class="font-medium mb-2">Please fix the following errors:</p>
          <ul class="list-disc list-inside text-sm space-y-1">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('user.devotions.store') }}" class="space-y-6">
        @csrf

        <!-- Title Field -->
        <div>
          <label for="title" class="block text-gray-700 font-semibold mb-2">
            Devotion Title <span class="text-red-500">*</span>
          </label>
          <input 
            type="text" 
            id="title"
            name="title" 
            value="{{ old('title') }}"
            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition duration-200 bg-gray-50 focus:bg-white"
            placeholder="Enter devotion title"
            required
          >
          @error('title')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Content Field -->
        <div>
          <label for="content" class="block text-gray-700 font-semibold mb-2">
            Devotion Content <span class="text-red-500">*</span>
          </label>
          <textarea 
            id="content"
            name="content" 
            rows="8"
            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition duration-200 bg-gray-50 focus:bg-white resize-none"
            placeholder="Write your devotional reflection here..."
            required
          >{{ old('content') }}</textarea>
          @error('content')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Date Published Field -->
        <div>
          <label for="date_published" class="block text-gray-700 font-semibold mb-2">
            Date Published <span class="text-red-500">*</span>
          </label>
          <input 
            type="date" 
            id="date_published"
            name="date_published" 
            value="{{ old('date_published', date('Y-m-d')) }}"
            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition duration-200 bg-gray-50 focus:bg-white"
            required
          >
          @error('date_published')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <!-- Bible Verses Section -->
        <div class="border-t border-gray-200 pt-6">
          <div class="flex justify-between items-center mb-4">
            <div>
              <h3 class="text-lg font-semibold text-gray-800">Bible Verses</h3>
              <p class="text-sm text-gray-600">Add scripture references for your devotion</p>
            </div>
            <button 
              type="button" 
              onclick="addVerseField()"
              class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition duration-200 flex items-center space-x-2"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
              </svg>
              <span>Add Verse</span>
            </button>
          </div>

          <div id="versesContainer" class="space-y-4">
            <!-- Verse fields will be added here dynamically -->
          </div>
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-between pt-6 border-t border-gray-200">
          <a 
            href="{{ route('user.devotions') }}" 
            class="px-6 py-3 text-gray-700 font-medium hover:bg-gray-100 rounded-xl transition duration-200"
          >
            Cancel
          </a>
          
          <button 
            type="submit" 
            class="px-8 py-3 bg-linear-to-r from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition duration-300 transform hover:-translate-y-0.5"
          >
            Create Devotion
          </button>
        </div>
      </form>
    </div>

    <!-- Info Box -->
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-4">
      <div class="flex items-start space-x-3">
        <svg class="w-5 h-5 text-blue-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <div class="text-sm text-blue-800">
          <p class="font-medium mb-1">Tips for Writing Devotions:</p>
          <ul class="list-disc list-inside space-y-1 text-blue-700">
            <li>Keep your title clear and inspiring</li>
            <li>Share personal insights and reflections</li>
            <li>Include relevant Bible verses to support your message</li>
            <li>Write in a way that encourages and uplifts readers</li>
          </ul>
        </div>
      </div>
    </div>

  </div>

  <script>
    let verseCount = 0;

    // Add initial verse field on page load
    window.addEventListener('DOMContentLoaded', function() {
      addVerseField();
    });

    function addVerseField() {
      verseCount++;
      const container = document.getElementById('versesContainer');
      
      const verseDiv = document.createElement('div');
      verseDiv.id = `verse-${verseCount}`;
      verseDiv.className = 'p-4 bg-gray-50 rounded-xl border border-gray-200 space-y-3';
      
      verseDiv.innerHTML = `
        <div class="flex justify-between items-center mb-2">
          <h4 class="font-semibold text-gray-700">Verse ${verseCount}</h4>
          ${verseCount > 1 ? `
            <button 
              type="button" 
              onclick="removeVerseField(${verseCount})"
              class="text-red-600 hover:text-red-800 transition"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          ` : ''}
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Book</label>
            <select 
              name="verses[${verseCount}][book_id]" 
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm"
              required
            >
              <option value="">Select Book</option>
              @foreach($books as $book)
                <option value="{{ $book->book_id }}">{{ $book->name }}</option>
              @endforeach
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Chapter</label>
            <input 
              type="number" 
              name="verses[${verseCount}][chapter]" 
              min="1"
              placeholder="e.g., 3"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm"
              required
            >
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Verse</label>
            <input 
              type="number" 
              name="verses[${verseCount}][verse]" 
              min="1"
              placeholder="e.g., 16"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm"
              required
            >
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Verse Text</label>
          <textarea 
            name="verses[${verseCount}][text]" 
            rows="2"
            placeholder="Enter the verse text..."
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm resize-none"
            required
          ></textarea>
        </div>
      `;
      
      container.appendChild(verseDiv);
    }

    function removeVerseField(id) {
      const verseDiv = document.getElementById(`verse-${id}`);
      if (verseDiv) {
        verseDiv.remove();
      }
    }
  </script>

</body>
</html>