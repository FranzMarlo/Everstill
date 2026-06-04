<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>All Devotions - Everstill Admin</title>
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
          <a href="{{ route('dashboard.admin') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition duration-200">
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
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Page Header -->
    <div class="flex justify-between items-center mb-8">
      <div>
        <h2 class="text-3xl font-bold text-gray-800 mb-2">All Devotions</h2>
        <p class="text-gray-600">View and moderate all devotional content</p>
      </div>
      <div class="flex items-center space-x-2 px-4 py-2 bg-blue-100 text-blue-800 rounded-lg">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <span class="font-semibold">{{ $devotions->count() }} Total Devotions</span>
      </div>
    </div>

    <!-- Success Message -->
    @if (session('success'))
      <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6">
        <p class="font-medium">{{ session('success') }}</p>
      </div>
    @endif

    <!-- Search and Filter Bar -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
      <div class="flex flex-col md:flex-row gap-4">
        <div class="flex-1 relative">
          <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
          </svg>
          <input 
            type="text" 
            id="searchInput"
            placeholder="Search by title, author, or content..." 
            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
            onkeyup="searchDevotions()"
          >
        </div>
        <select 
          id="authorFilter"
          class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
          onchange="filterByAuthor(this.value)"
        >
          <option value="">All Authors</option>
          @foreach($devotions->unique('author_id') as $devotion)
            <option value="{{ $devotion->author->name }}">{{ $devotion->author->name }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <!-- Devotions Table -->
    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full" id="devotionsTable">
          <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
              <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ID</th>
              <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Title</th>
              <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Author</th>
              <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date Published</th>
              <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Verses</th>
              <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            @forelse($devotions as $devotion)
            <tr class="hover:bg-gray-50 transition duration-150">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">{{ $devotion->id }}</td>
              <td class="px-6 py-4">
                <div class="text-sm font-medium text-gray-900 max-w-xs truncate">{{ $devotion->title }}</div>
                <div class="text-xs text-gray-500 max-w-xs truncate">{{ Str::limit($devotion->content, 60) }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="shrink-0 h-8 w-8 bg-linear-to-br from-purple-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold text-xs">
                    {{ strtoupper(substr($devotion->author->name, 0, 1)) }}
                  </div>
                  <div class="ml-3">
                    <div class="text-sm font-medium text-gray-900">{{ $devotion->author->name }}</div>
                    <div class="text-xs text-gray-500">{{ $devotion->author->email }}</div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                {{ \Carbon\Carbon::parse($devotion->date_published)->format('M d, Y') }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                  {{ $devotion->verses->count() }} verses
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <button 
                  onclick="viewDevotion({{ json_encode($devotion) }})"
                  class="text-blue-600 hover:text-blue-900 mr-4 transition duration-150"
                  title="View Details"
                >
                  <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                  </svg>
                </button>
                <a 
                    href="{{ route('admin.devotions.edit', $devotion->id) }}"
                    class="text-green-600 hover:text-green-900 mr-4 transition duration-150"
                    title="Edit Devotion"
                >
                    <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </a>
                <button 
                  onclick="deleteDevotion({{ $devotion->id }}, '{{ $devotion->title }}')"
                  class="text-red-600 hover:text-red-900 transition duration-150"
                  title="Delete Devotion"
                >
                  <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                  </svg>
                </button>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                <p class="text-lg font-medium mb-2">No devotions found</p>
                <p class="text-sm">Devotions created by users will appear here</p>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div id="viewModal" class="hidden fixed inset-0 bg-black/50 bg-opacity-50 flex items-center justify-center z-50 p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full my-8 transform transition-all">
      <div class="bg-linear-to-r from-blue-600 to-indigo-700 px-6 py-4 rounded-t-2xl">
        <div class="flex justify-between items-center">
          <h3 class="text-xl font-bold text-white">Devotion Details</h3>
          <button onclick="closeViewModal()" class="text-white hover:text-gray-200 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>
      </div>
      <div class="p-6 space-y-4 max-h-[70vh] overflow-y-auto">
        <div>
          <label class="block text-sm font-medium text-gray-500 mb-1">Devotion ID</label>
          <p id="viewDevotionId" class="text-gray-900 font-semibold"></p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-500 mb-1">Title</label>
          <p id="viewTitle" class="text-gray-900 font-semibold text-lg"></p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-500 mb-1">Author</label>
          <p id="viewAuthor" class="text-gray-900"></p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-500 mb-1">Date Published</label>
          <p id="viewDate" class="text-gray-900"></p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-500 mb-1">Content</label>
          <p id="viewContent" class="text-gray-700 whitespace-pre-wrap bg-gray-50 p-4 rounded-lg"></p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-500 mb-2">Scripture References</label>
          <div id="viewVerses" class="space-y-2"></div>
        </div>
      </div>
      <div class="px-6 py-4 bg-gray-50 rounded-b-2xl flex justify-end">
        <button onclick="closeViewModal()" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium rounded-lg transition duration-200">
          Close
        </button>
      </div>
    </div>
  </div>

  <div id="deleteModal" class="hidden fixed inset-0 bg-black/50 bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all">
      <div class="p-6">
        <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full mb-4">
          <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
          </svg>
        </div>
        <h3 class="text-xl font-bold text-gray-900 text-center mb-2">Delete Devotion</h3>
        <p class="text-gray-600 text-center mb-6">Are you sure you want to delete "<span id="deleteDevotionTitle" class="font-semibold"></span>"? This action cannot be undone.</p>
        <form id="deleteForm" method="POST" action="">
          @csrf
          @method('DELETE')
          <div class="flex space-x-3">
            <button type="button" onclick="closeDeleteModal()" class="flex-1 px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium rounded-lg transition duration-200">
              Cancel
            </button>
            <button type="submit" class="flex-1 px-6 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition duration-200">
              Delete
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    // View Devotion Modal
    function viewDevotion(devotion) {
      document.getElementById('viewDevotionId').textContent = devotion.id;
      document.getElementById('viewTitle').textContent = devotion.title;
      document.getElementById('viewAuthor').textContent = devotion.author.name + ' (' + devotion.author.email + ')';
      document.getElementById('viewDate').textContent = new Date(devotion.date_published).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
      document.getElementById('viewContent').textContent = devotion.content;
      
      // Display verses
      const versesContainer = document.getElementById('viewVerses');
      versesContainer.innerHTML = '';
      
      if (devotion.verses && devotion.verses.length > 0) {
        devotion.verses.forEach(verse => {
          const verseDiv = document.createElement('div');
          verseDiv.className = 'bg-blue-50 border-l-4 border-blue-500 p-3 rounded-r-lg';
          verseDiv.innerHTML = `
            <p class="text-sm font-semibold text-blue-900 mb-1">
              ${verse.book.name} ${verse.chapter}:${verse.verse}
            </p>
            <p class="text-gray-700 text-sm italic">"${verse.text}"</p>
          `;
          versesContainer.appendChild(verseDiv);
        });
      } else {
        versesContainer.innerHTML = '<p class="text-gray-500 text-sm">No verses attached</p>';
      }
      
      document.getElementById('viewModal').classList.remove('hidden');
    }

    function closeViewModal() {
      document.getElementById('viewModal').classList.add('hidden');
    }

    // Delete Devotion Modal
    function deleteDevotion(devotionId, devotionTitle) {
      document.getElementById('deleteDevotionTitle').textContent = devotionTitle;
      document.getElementById('deleteForm').action = `/devotions/${devotionId}`;
      document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
      document.getElementById('deleteModal').classList.add('hidden');
    }

    // Search Functionality
    function searchDevotions() {
      const input = document.getElementById('searchInput');
      const filter = input.value.toLowerCase();
      const table = document.getElementById('devotionsTable');
      const rows = table.getElementsByTagName('tr');

      for (let i = 1; i < rows.length; i++) {
        const titleCell = rows[i].getElementsByTagName('td')[1];
        const authorCell = rows[i].getElementsByTagName('td')[2];
        
        if (titleCell && authorCell) {
          const titleText = titleCell.textContent || titleCell.innerText;
          const authorText = authorCell.textContent || authorCell.innerText;
          
          if (titleText.toLowerCase().indexOf(filter) > -1 || authorText.toLowerCase().indexOf(filter) > -1) {
            rows[i].style.display = '';
          } else {
            rows[i].style.display = 'none';
          }
        }
      }
    }

    // Filter by Author
    function filterByAuthor(author) {
      const table = document.getElementById('devotionsTable');
      const rows = table.getElementsByTagName('tr');

      for (let i = 1; i < rows.length; i++) {
        const authorCell = rows[i].getElementsByTagName('td')[2];
        
        if (authorCell) {
          const authorText = authorCell.textContent || authorCell.innerText;
          
          if (author === '' || authorText.toLowerCase().indexOf(author.toLowerCase()) > -1) {
            rows[i].style.display = '';
          } else {
            rows[i].style.display = 'none';
          }
        }
      }
    }

    // Close modals on ESC key
    document.addEventListener('keydown', function(event) {
      if (event.key === 'Escape') {
        closeViewModal();
        closeDeleteModal();
      }
    });
  </script>

</body>
</html>