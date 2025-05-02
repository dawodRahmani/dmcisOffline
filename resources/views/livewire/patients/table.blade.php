    <!-- Table Container -->
    <div class="flex flex-col overflow-x-auto">
        <div class="inline-block min-w-full py-2">
            <div class="overflow-hidden bg-white shadow rounded-lg">
            <table id="dataTable" class="min-w-full">
              <thead class="bg-gray-100 border-b">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Full name </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Father Name</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">sex</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Blood Type</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">date</th>

                  <th class="px-6 py-3"></th>
                </tr>
              </thead>
              <tbody>
                <!-- Sample Data Rows -->
               
                @forelse($patients as $index => $patient)

                <tr wire:key="patient-{{ $patient->id }}" class="border-b">
                  <td class="px-6 py-4">{{ $patients->firstItem() + $index }}</td>
                  <td class="px-6 py-4">{{ $patient->full_name }}</td>
                  <td class="px-6 py-4">{{ $patient->father_name }}</td>
                  <td class="px-6 py-4">{{ $patient->sex }}</td>
                  <td class="px-6 py-4">{{ $patient->blood_type }}</td>

                  <td class="px-6 py-4">{{ $patient->created_at->format('Y-m-d') }}</td>
                  <td class="px-6 py-4 text-right">
                    <button wire:click="edit({{ $patient->id }})"
                      class="text-indigo-600 hover:text-indigo-900">Edit</button>
                  </td>
                </tr>
                
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-2 border text-center">No patients found.</td>
                </tr>
            @endforelse
               
              </tbody>
            </table>
          </div>
        </div>
      </div>
  
      <!-- Pagination Controls -->
      <div class="flex justify-between items-center py-2">
        <span class="text-sm text-gray-700">
            {{ $patients->links() }}
        </span>
       
      </div>
