<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Devotion - Everstill</title>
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
          @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.devotions') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition duration-200">
              Back to All Devotions
            </a>
          @else
            <a href="{{ route('user.devotions') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition duration-200">
              Back to Devotions
            </a>
          @endif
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
    
    <div class="mb-8">
      <h2 class="text-3xl font-bold text-gray-800 mb-2">Edit Devotion</h2>
      <p class="text-gray-600">Update your devotional content and scripture references</p>
      
      @if(auth()->user()->role === 'admin' && $devotion->author_id !== auth()->id())
        <div class="mt-2 flex items-center space-x-2 text-sm text-purple-700 bg-purple-50 px-3 py-2 rounded-lg inline-flex">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
          </svg>
          <span>Editing as Admin - Author: {{ $devotion->author->name }}</span>
        </div>
      @endif
    </div>

    <!-- Error Messages -->
    @if ($errors->any())
      <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded mb-6">
        <ul class="list-disc list-inside">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ auth()->user()->role === 'admin' ? route('admin.devotions.update', $devotion->id) : route('devotions.update', $devotion->id) }}" class="bg-white rounded-2xl shadow-xl p-8 space-y-6">
      @csrf
      @method('PUT')

      <!-- Title -->
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Devotion Title *</label>
        <input 
          type="text" 
          name="title" 
          value="{{ old('title', $devotion->title) }}"
          required
          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
          placeholder="Enter a meaningful title for your devotion"
        >
      </div>

      <!-- Content -->
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Devotion Content *</label>
        <textarea 
          name="content" 
          rows="10" 
          required
          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
          placeholder="Share your thoughts, reflections, and insights..."
        >{{ old('content', $devotion->content) }}</textarea>
      </div>

      <!-- Date Published -->
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Date Published *</label>
        <input 
          type="date" 
          name="date_published" 
          value="{{ old('date_published', $devotion->date_published) }}"
          required
          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
        >
      </div>

      <!-- Bible Verses Section -->
      <div class="border-t border-gray-200 pt-6">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-xl font-bold text-gray-800">Scripture References</h3>
          <button 
            type="button" 
            onclick="addVerse()" 
            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200 text-sm"
          >
            + Add Verse
          </button>
        </div>

        <div id="verses-container" class="space-y-4">
          @foreach($devotion->verses as $index => $verse)
          <div class="verse-item bg-gray-50 p-4 rounded-lg border border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-3">
              <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Book</label>
                <select 
                  name="verses[{{ $index }}][book_id]" 
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm"
                >
                  <option value="">Select Book</option>
                  @foreach($books as $book)
                    <option value="{{ $book->book_id }}" {{ $verse->book_id == $book->book_id ? 'selected' : '' }}>
                      {{ $book->name }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Chapter</label>
                <input 
                  type="number" 
                  name="verses[{{ $index }}][chapter]" 
                  value="{{ $verse->chapter }}"
                  min="1" 
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm"
                  placeholder="1"
                >
              </div>
              <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Verse</label>
                <input 
                  type="number" 
                  name="verses[{{ $index }}][verse]" 
                  value="{{ $verse->verse }}"
                  min="1" 
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm"
                  placeholder="1"
                >
              </div>
            </div>
            <div>
              <label class="block text-xs font-medium text-gray-600 mb-1">Verse Text</label>
              <textarea 
                name="verses[{{ $index }}][text]" 
                rows="2" 
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm"
                placeholder="Enter the verse text..."
              >{{ $verse->text }}</textarea>
            </div>
            <button 
              type="button" 
              onclick="removeVerse(this)" 
              class="mt-2 text-red-600 hover:text-red-800 text-sm font-medium"
            >
              Remove Verse
            </button>
          </div>
          @endforeach
        </div>
      </div>

      <!-- Submit Buttons -->
      <div class="flex space-x-4 pt-6">
        <button 
          type="submit" 
          class="flex-1 px-6 py-3 bg-linear-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transition duration-300"
        >
          Update Devotion
        </button>
        <a 
          href="{{ auth()->user()->role === 'admin' ? route('admin.devotions') : route('user.devotions') }}" 
          class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-lg transition duration-200 text-center"
        >
          Cancel
        </a>
      </div>
    </form>
  </div>

  <script>
    let verseCount = {{ count($devotion->verses) }};

    function addVerse() {
      const container = document.getElementById('verses-container');
      const verseHtml = `
        <div class="verse-item bg-gray-50 p-4 rounded-lg border border-gray-200">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-3">
            <div>
              <label class="block text-xs font-medium text-gray-600 mb-1">Book</label>
              <select 
                name="verses[${verseCount}][book_id]" 
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm"
              >
                <option value="">Select Book</option>
                @foreach($books as $book)
                  <option value="{{ $book->book_id }}">{{ $book->name }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label class="block text-xs font-medium text-gray-600 mb-1">Chapter</label>
              <input 
                type="number" 
                name="verses[${verseCount}][chapter]" 
                min="1" 
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm"
                placeholder="1"
              >
            </div>
            <div>
              <label class="block text-xs font-medium text-gray-600 mb-1">Verse</label>
              <input 
                type="number" 
                name="verses[${verseCount}][verse]" 
                min="1" 
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm"
                placeholder="1"
              >
            </div>
          </div>
          <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Verse Text</label>
            <textarea 
              name="verses[${verseCount}][text]" 
              rows="2" 
              required
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm"
              placeholder="Enter the verse text..."
            ></textarea>
          </div>
          <button 
            type="button" 
            onclick="removeVerse(this)" 
            class="mt-2 text-red-600 hover:text-red-800 text-sm font-medium"
          >
            Remove Verse
          </button>
        </div>
      `;
      container.insertAdjacentHTML('beforeend', verseHtml);
      verseCount++;
    }

    function removeVerse(button) {
      button.closest('.verse-item').remove();
    }
  </script>

</body>
</html>