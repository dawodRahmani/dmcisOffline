<div>
     <style>
    .tooth-btn {
      transition: all 0.2s ease;
    }
    .tooth-btn.selected {
      transform: scale(1.05);
    }
    .quadrant-container {
      border: 2px solid #94a3b8;
      border-radius: 0.5rem;
      padding: 1rem;
      background-color: white;
    }
    .jaw-container {
      border: 3px solid #334155;
      border-radius: 0.75rem;
      padding: 1.5rem;
      background-color: #f1f5f9;
      margin-bottom: 1.5rem;
    }
  </style>
   
    <div class="max-w-5xl mx-auto">
        <h1 class="text-2xl font-bold text-center mb-2">Teeth chart</h1>
        <h2 class="text-xl text-center mb-6 text-gray-600"></h2>
        
        <div class="flex flex-col items-center">
          <!-- Upper Jaw Container -->
          <div class="jaw-container w-full mb-6">
            <div class="flex justify-between items-center">
              <!-- Quadrant 1 (Upper Right) -->
                <div class="quadrant-container mr-4 text-center">
                    <h3 class="font-semibold mb-3 text-lg text-gray-700">Q1</h3>
                    <div class="flex justify-center">
                    <div class="flex  space-x-3">
                        @foreach(['Q1'] as $quadrant)
                        @foreach($quadrants[$quadrant] as $tooth)
                        <button  wire:click="handleToothModal('{{ $quadrant }}', '{{ $tooth }}')"
                        class="tooth-btn w-10 h-16 rounded-md flex items-center justify-center
                        border-2 
                        {{ $this->hasDataForTooth($quadrant, $tooth) ? 'bg-blue-500 text-white border-blue-700' : 'bg-gray-200 border-gray-300' }}
                        " 
                        >{{$tooth}}</button>
                        @endforeach
                    
                        
                    @endforeach
                    
                    </div>
                    </div>
                </div>
              
              <!-- Quadrant 2 (Upper Left) -->
              <div class="quadrant-container text-center">
                <h3 class="font-semibold mb-3 text-lg text-gray-700">Q2</h3>
                <div class="flex justify-center">
                  <div class="flex space-x-3">
                    @foreach(['Q2'] as $quadrant)
                    @foreach($quadrants[$quadrant] as $tooth)
                    <button class="tooth-btn w-10 h-16 rounded-md flex items-center justify-center
                     border-2 border-gray-300 bg-gray-200" data-quadrant="{{  $quadrant }}" 
                     data-tooth="{{$tooth}}">{{$tooth}}</button>
                  
                    @endforeach
                  
                       
                   @endforeach
                
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Lower Jaw Container -->
          <div class="jaw-container w-full">
            <div class="flex justify-between items-start">
              <!-- Quadrant 3 (Lower Right) -->
              <div class="quadrant-container mr-4 text-center">
                <h3 class="font-semibold mb-3 text-lg text-gray-700">Q4</h3>
                <div class="flex justify-center">
                  <div class="flex  space-x-3">

                    @foreach(['Q4'] as $quadrant)
                    @foreach($quadrants[$quadrant] as $tooth)
                    <button class="tooth-btn w-10 h-16 rounded-md flex items-center justify-center
                     border-2 border-gray-300 bg-gray-200" data-quadrant="{{  $quadrant }}" 
                     data-tooth="{{$tooth}}">{{$tooth}}</button>

                    @endforeach
                  
                       
                   @endforeach
                  </div>
                </div>
              </div>
              
              <!-- Quadrant 4 (Lower Left) -->
              <div class="quadrant-container text-center">
                <h3 class="font-semibold mb-3 text-lg text-gray-700">Q3</h3>
                <div class="flex justify-center">
                  <div class="flex space-x-3">
                    @foreach(['Q3'] as $quadrant)
                    @foreach($quadrants[$quadrant] as $tooth)
                    <button class="tooth-btn w-10 h-16 rounded-md flex items-center justify-center
                     border-2 border-gray-300 bg-gray-200" data-quadrant="{{  $quadrant }}" 
                     data-tooth="{{$tooth}}">{{$tooth}}</button>

                    @endforeach
                  
                       
                   @endforeach
                  </div>
                </div>
              </div>


             
            </div>
            
          </div>
          <button wire:click="SaveTreatement" class="mt-4 bg-blue-500  text-white px-4 py-2 rounded-md">
            Save The Treatment
          </button>
        </div>
      </div>
    
      {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
          const selectedTeeth = [];
          const toothButtons = document.querySelectorAll('.tooth-btn');
          
          toothButtons.forEach(button => {
            button.addEventListener('click', function() {
              const quadrant = this.dataset.quadrant;
              const tooth = this.dataset.tooth;
              const toothId = `${quadrant}-${tooth}`;
              
              // Toggle selection
              const index = selectedTeeth.indexOf(toothId);
              if (index === -1) {
                selectedTeeth.push(toothId);
                this.classList.add('bg-blue-500', 'text-white', 'border-blue-700', 'selected');
                this.classList.remove('bg-gray-200', 'border-gray-300');
              } else {
                selectedTeeth.splice(index, 1);
                this.classList.remove('bg-blue-500', 'text-white', 'border-blue-700', 'selected');
                this.classList.add('bg-gray-200', 'border-gray-300');
              }
              
              console.log('Selected teeth:', selectedTeeth);
            });
            
            // Add hover effect
            button.addEventListener('mouseenter', function() {
              if (!this.classList.contains('selected')) {
                this.classList.add('bg-gray-300');
                this.classList.remove('bg-gray-200');
              }
            });
            
            button.addEventListener('mouseleave', function() {
              if (!this.classList.contains('selected')) {
                this.classList.remove('bg-gray-300');
                this.classList.add('bg-gray-200');
              }
            });
          });
        });
      </script> --}}

<div>
    <!-- Modal Backdrop -->
    @if($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background overlay -->
                <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                    <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                </div>

                <!-- Modal Container -->
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                            Treatment for {{ $selectedQuadrant }}-{{ $selectedTeeth }}
                        </h3>

                        <div class="mb-4">
                            <label for="treatmentNotes" class="block text-sm font-medium text-gray-700">Notes</label>
                            <select wire:model="servicesid" name="" id="">
                                <option  value="">Select Treatment</option>
                                @foreach($services as $treatment)
                                    <option value="{{ $treatment->id }}">{{ $treatment->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label for="treatmentNotes" class="block text-sm font-medium text-gray-700">Notes</label>
                            <textarea wire:model="note" id="treatmentNotes" rows="4" 
                                      class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></textarea>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button wire:click="addTreatement" type="button" 
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Save
                        </button>
                        <button wire:click="closeModal" type="button" 
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

</div>
