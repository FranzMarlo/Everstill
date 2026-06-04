<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Users - Everstill</title>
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
        <h2 class="text-3xl font-bold text-gray-800 mb-2">Users Management</h2>
        <p class="text-gray-600">View and manage all registered users</p>
      </div>
      <button 
        onclick="openAddUserModal()" 
        class="flex items-center space-x-2 px-6 py-3 bg-linear-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition duration-300 transform hover:-translate-y-0.5"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        <span>Add New User</span>
      </button>
    </div>

    <!-- Success Message -->
    @if (session('success'))
      <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6">
        <p class="font-medium">{{ session('success') }}</p>
      </div>
    @endif

    <!-- Users Table Card -->
    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
      
      <!-- Search Bar -->
      <div class="p-6 border-b border-gray-200">
        <div class="flex items-center space-x-4">
          <div class="flex-1 relative">
            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <input 
              type="text" 
              id="searchInput"
              placeholder="Search by name or email..." 
              class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
              onkeyup="searchTable()"
            >
          </div>
          <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none" onchange="filterByRole(this.value)">
            <option value="">All Roles</option>
            <option value="admin">Admin</option>
            <option value="user">User</option>
          </select>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full" id="usersTable">
          <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
              <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ID</th>
              <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Name</th>
              <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
              <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Role</th>
              <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            @forelse($users as $user)
            <tr class="hover:bg-gray-50 transition duration-150">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">{{ $user->id }}</td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="flex-shrink-0 h-10 w-10 bg-linear-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                  </div>
                  <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $user->email }}</td>
              <td class="px-6 py-4 whitespace-nowrap">
                @if($user->role == 'admin')
                  <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                    Admin
                  </span>
                @else
                  <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                    User
                  </span>
                @endif
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <button 
                  onclick="viewUser({{ json_encode($user) }})"
                  class="text-blue-600 hover:text-blue-900 mr-4 transition duration-150"
                  title="View Details"
                >
                  <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                  </svg>
                </button>
                <button 
                  onclick="editUser({{ json_encode($user) }})"
                  class="text-green-600 hover:text-green-900 mr-4 transition duration-150"
                  title="Edit User"
                >
                  <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                  </svg>
                </button>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <p class="text-lg font-medium mb-2">No users found</p>
                <p class="text-sm">Start by adding a new user to the system</p>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination (if needed) -->
      @if(isset($users) && method_exists($users, 'links'))
      <div class="px-6 py-4 border-t border-gray-200">
        {{ $users->links() }}
      </div>
      @endif
    </div>
  </div>

  <!-- View User Modal -->
  <div id="viewModal" class="hidden fixed inset-0 bg-black/50 bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all">
      <div class="bg-linear-to-r from-blue-600 to-indigo-700 px-6 py-4 rounded-t-2xl">
        <div class="flex justify-between items-center">
          <h3 class="text-xl font-bold text-white">User Details</h3>
          <button onclick="closeViewModal()" class="text-white hover:text-gray-200 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>
      </div>
      <div class="p-6 space-y-4">
        <div class="flex justify-center mb-4">
          <div id="viewAvatar" class="h-20 w-20 bg-linear-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold text-3xl"></div>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-500 mb-1">User ID</label>
          <p id="viewUserId" class="text-gray-900 font-semibold"></p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-500 mb-1">Name</label>
          <p id="viewName" class="text-gray-900 font-semibold"></p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-500 mb-1">Email</label>
          <p id="viewEmail" class="text-gray-900"></p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-500 mb-1">Role</label>
          <p id="viewRole"></p>
        </div>
      </div>
      <div class="px-6 py-4 bg-gray-50 rounded-b-2xl flex justify-end">
        <button onclick="closeViewModal()" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium rounded-lg transition duration-200">
          Close
        </button>
      </div>
    </div>
  </div>

  <!-- Edit User Modal -->
  <div id="editModal" class="hidden fixed inset-0 bg-black/50 bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all">
      <div class="bg-linear-to-r from-green-600 to-emerald-700 px-6 py-4 rounded-t-2xl">
        <div class="flex justify-between items-center">
          <h3 class="text-xl font-bold text-white">Edit User</h3>
          <button onclick="closeEditModal()" class="text-white hover:text-gray-200 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>
      </div>
      <form id="editForm" method="POST" action="">
        @csrf
        @method('PUT')
        <div class="p-6 space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
            <input 
              type="text" 
              id="editName" 
              name="name" 
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none"
            >
            <p class="text-red-500 text-sm mt-1 error-message" data-field="name"></p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input 
              type="email" 
              id="editEmail" 
              name="email" 
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none"
            >
            <p class="text-red-500 text-sm mt-1 error-message" data-field="email"></p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
            <select 
              id="editRole" 
              name="role" 
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none"
            >
              <option value="user">User</option>
              <option value="admin">Admin</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">New Password (leave blank to keep current)</label>
            <input 
              type="password" 
              id="editPassword" 
              name="password"
              placeholder="Enter new password"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none"
            >
          </div>
        </div>
        <div class="px-6 py-4 bg-gray-50 rounded-b-2xl flex justify-end space-x-3">
          <button type="button" onclick="closeEditModal()" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium rounded-lg transition duration-200">
            Cancel
          </button>
          <button type="submit" class="px-6 py-2 bg-linear-to-r from-green-600 to-emerald-700 hover:from-green-700 hover:to-emerald-800 text-white font-medium rounded-lg transition duration-200">
            Save Changes
          </button>
        </div>
      </form>
    </div>
  </div>

  <div id="addUserModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all">
        <div class="bg-linear-to-r from-green-600 to-emerald-700 px-6 py-4 rounded-t-2xl">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold text-white">Add New User</h3>
                <button onclick="closeAddUserModal()" class="text-white hover:text-gray-200 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        <form id="addUserForm" method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                    <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg outline-none" placeholder="Enter Name">
                     <p class="text-red-500 text-sm mt-1 error-message" data-field="name"></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg outline-none" placeholder="Enter Email">
                     <p class="text-red-500 text-sm mt-1 error-message" data-field="email"></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                    <select name="role" required class="w-full px-4 py-2 border border-gray-300 rounded-lg outline-none">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg outline-none" placeholder="Enter Password">
                     <p class="text-red-500 text-sm mt-1 error-message" data-field="password"></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">ConfirmPassword</label>
                    <input type="password" name="password_confirmation" required class="w-full px-4 py-2 border border-gray-300 rounded-lg outline-none" placeholder="Confirm Password">
                     <p class="text-red-500 text-sm mt-1 error-message" data-field="password_confirmation"></p>
                </div>
            </div>
            <div class="px-6 py-4 bg-gray-50 rounded-b-2xl flex justify-end space-x-3">
                <button type="button" onclick="closeAddUserModal()" class="px-6 py-2 bg-gray-200 rounded-lg">Cancel</button>
                <button type="submit" class="px-6 py-2 bg-linear-to-r from-green-600 to-emerald-700 text-white rounded-lg">Add User</button>
            </div>
        </form>
    </div>
  </div>


  <script>
    // View User Modal
    function viewUser(user) {
      document.getElementById('viewUserId').textContent = user.user_id;
      document.getElementById('viewName').textContent = user.name;
      document.getElementById('viewEmail').textContent = user.email;
      document.getElementById('viewAvatar').textContent = user.name.charAt(0).toUpperCase();
      
      const roleBadge = user.role === 'admin' 
        ? '<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">Admin</span>'
        : '<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">User</span>';
      document.getElementById('viewRole').innerHTML = roleBadge;
      
      document.getElementById('viewModal').classList.remove('hidden');
    }

    function closeViewModal() {
      document.getElementById('viewModal').classList.add('hidden');
    }

    // Edit User Modal
    function editUser(user) {
      document.getElementById('editName').value = user.name;
      document.getElementById('editEmail').value = user.email;
      document.getElementById('editRole').value = user.role;
      document.getElementById('editPassword').value = '';
      
      // Update form action with user ID
      document.getElementById('editForm').action = `/admin/users/${user.id}`;
      
      document.getElementById('editModal').classList.remove('hidden');
    }

    function closeEditModal() {
      document.getElementById('editModal').classList.add('hidden');
    }


    function openAddUserModal() {
        document.getElementById('addUserModal').classList.remove('hidden');
    }

    function closeAddUserModal() {
        document.getElementById('addUserModal').classList.add('hidden');
    }

    // Search Functionality
    function searchTable() {
      const input = document.getElementById('searchInput');
      const filter = input.value.toLowerCase();
      const table = document.getElementById('usersTable');
      const rows = table.getElementsByTagName('tr');

      for (let i = 1; i < rows.length; i++) {
        const nameCell = rows[i].getElementsByTagName('td')[1];
        const emailCell = rows[i].getElementsByTagName('td')[2];
        
        if (nameCell && emailCell) {
          const nameText = nameCell.textContent || nameCell.innerText;
          const emailText = emailCell.textContent || emailCell.innerText;
          
          if (nameText.toLowerCase().indexOf(filter) > -1 || emailText.toLowerCase().indexOf(filter) > -1) {
            rows[i].style.display = '';
          } else {
            rows[i].style.display = 'none';
          }
        }
      }
    }

    // Filter by Role
    function filterByRole(role) {
      const table = document.getElementById('usersTable');
      const rows = table.getElementsByTagName('tr');

      for (let i = 1; i < rows.length; i++) {
        const roleCell = rows[i].getElementsByTagName('td')[3];
        
        if (roleCell) {
          const roleText = roleCell.textContent || roleCell.innerText;
          
          if (role === '' || roleText.toLowerCase().indexOf(role.toLowerCase()) > -1) {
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
        closeEditModal();
        closeDeleteModal();
      }
    });

    const addUserForm = document.getElementById('addUserForm');

addUserForm.addEventListener('submit', function(e) {
    e.preventDefault();

    // Clear previous errors
    document.querySelectorAll('.error-message').forEach(el => el.textContent = '');

    // Use URLSearchParams instead of FormData for cleaner JSON handling
    const formData = new URLSearchParams(new FormData(addUserForm));

    fetch(addUserForm.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/x-www-form-urlencoded',
        }
    })
    .then(async res => {
        const data = await res.json(); // always parse JSON

        if (!res.ok) {
            if (data.errors) {
            Object.keys(data.errors).forEach(key => {
                // Scope search to inside the form, not the entire document
                const el = addUserForm.querySelector(`.error-message[data-field="${key}"]`);
                if (el) el.textContent = data.errors[key][0];
            });
        }
        } else {
            closeAddUserModal();
            addUserForm.reset();
            alert('User added successfully!');
            location.reload();
        }
    })
    .catch(err => console.error(err));
});

editForm.addEventListener('submit', function(e){
    e.preventDefault();
    document.querySelectorAll('.error-message').forEach(el => el.textContent = '');

    const formData = new FormData(editForm);

    fetch(editForm.action, {
        method: 'POST', // Laravel expects POST + PUT method spoofing
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(async res => {
        const data = await res.json();
        if (!res.ok && data.errors) {
            Object.keys(data.errors).forEach(key => {
                const el = document.querySelector(`.error-message[data-field="${key}"]`);
                if(el) el.textContent = data.errors[key][0];
            });
        } else {
            closeEditModal();
            alert('User updated successfully!');
            location.reload(); // refresh table
        }
    })
    .catch(err => console.error(err));
});
  </script>

</body>
</html>