<div >
 
    <div class="bg-gray-100 min-h-screen">
        <div class="container mx-auto p-4">
          <!-- Header -->
          <div class="flex justify-between items-center mb-2">
            <h1 class="text-xl font-semibold">Client Records</h1>
            <button id="openCreateModal"
              class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
              Create New Entry
            </button>
          </div>
      
          <!-- Search Input (fixed width) -->
          <div class="mb-4">
            <input type="text" id="searchInput" placeholder="Search..."
              class="block w-full max-w-sm border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300"
              onkeyup="filterTable()" />
          </div>

          @if ($successMessage)
          <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ $successMessage }}</div>
      @endif
      @if ($successMessageUpdate)
      <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ $successMessageUpdate }}</div>
  @endif
    
      @if ($errorMessage)
          <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ $errorMessage }}</div>
      @endif
      
      @include('livewire.patients.table')
      
       


      </div>
    </div>
      
    
      <!-- Create Entry Modal -->
    @include('livewire.patients.create')
      
      
    
      <!-- Edit Entry Modal -->
      @include('livewire.patients.edit')
      <script>
        // Modal functionality
        const createModal = document.getElementById("createModal");
        const editModal = document.getElementById("editModal");
        document.getElementById("openCreateModal").addEventListener("click", () => {
          createModal.classList.remove("hidden");
          createModal.classList.add("opacity-100");
          createModal.querySelector('.scale-95').classList.remove('scale-95');
        });
        document.getElementById("cancelCreate").addEventListener("click", () => {
          createModal.classList.add("hidden");
        });
  



    

      </script>


</div>