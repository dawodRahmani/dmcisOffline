<div
    class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center transition-opacity duration-300 {{ $showModal ? '' : 'hidden' }}">
    <div class="bg-white rounded-lg shadow-lg w-auto md:w-[70%] lg:w-auto mx-auto  max-w-4xl p-8 transform transition-transform duration-300 scale-100  mt-[100px]  max-h-[80vh] overflow-y-auto">
        <h2 class="text-lg font-semibold mb-4">Edit Entry</h2>
        <form wire:submit.prevent="saveEdit">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700 mb-1">Full Name</label>
                    <input type="text" wire:model="full_name" class="w-full border border-gray-300 rounded px-3 py-2" required />
                    @error('full_name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
      
                <div>
                    <label class="block text-gray-700 mb-1">Father Name</label>
                    <input type="text" wire:model="father_name" class="w-full border border-gray-300 rounded px-3 py-2" required />
                    @error('father_name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
      
                <div>
                    <label class="block text-gray-700 mb-1">Surname</label>
                    <input type="text" wire:model="surname" class="w-full border border-gray-300 rounded px-3 py-2" required />
                    @error('surname') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
      
                <div>
                    <label class="block text-gray-700 mb-1">Date of Birth</label>
                    <input type="date" wire:model="date_of_birth" class="w-full border border-gray-300 rounded px-3 py-2" />
                    @error('date_of_birth') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
      
                <div>
                    <label class="block text-gray-700 mb-1">Sex</label>
                    <select wire:model="sex" class="w-full border border-gray-300 rounded px-3 py-2" required>
                        <option value="">Select Sex</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                    @error('sex') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
      
                <div>
                    <label class="block text-gray-700 mb-1">Material Status</label>
                    <select wire:model="marital_status" class="w-full border border-gray-300 rounded px-3 py-2">
                        <option value="">Select Status</option>
                        <option value="Single">Single</option>
                        <option value="Married">Married</option>
                        <option value="Divorced">Divorced</option>
                        <option value="Widowed">Widowed</option>
                    </select>
                    @error('marital_status') <span class="text-red-600 text-sm bg-red-500">{{ $message }}</span> @enderror
                </div>
      
                <div>
                    <label class="block text-gray-700 mb-1">Phone</label>
                    <input type="text" wire:model="phone" class="w-full border border-gray-300 rounded px-3 py-2" />
                    @error('phone') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
      
                <div>
                    <label class="block text-gray-700 mb-1">Blood Type</label>
                    <select wire:model="blood_type" class="w-full border border-gray-300 rounded px-3 py-2">
                        <option value="">Select Blood Type</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                        <option value="Unknown">Unknown</option>
                    </select>
                    @error('blood_type') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
      
                <div class="md:col-span-2">
                    <label class="block text-gray-700 mb-1">Address</label>
                    <input type="text" wire:model="address" class="w-full border border-gray-300 rounded px-3 py-2" />
                    @error('address') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
      
                <div>
                    <label class="block text-gray-700 mb-1">National ID</label>
                    <input type="text" wire:model="national_id" class="w-full border border-gray-300 rounded px-3 py-2" />
                    @error('national_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>
      
            <div class="flex justify-end mt-8">
                <button type="button" wire:click="$set('showModal', false)"
                class="mr-4 px-6 py-2 border border-gray-300 rounded hover:bg-gray-100">
                Cancel
            </button>

            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save</button>
            </div>
        </form>
    </div>
</div>
