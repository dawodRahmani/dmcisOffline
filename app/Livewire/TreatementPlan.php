<?php

namespace App\Livewire;
//import services model
use App\Models\Service;

use Livewire\Component;

class TreatementPlan extends Component
{

    public $showModal = false;

    public $currentTooth;
    public $selectedServices = [];
    public $description = '';
    public $teethProblems = [];

    public $selectedQuadrant =[];

    public $selectedTeeth = [];
    public $note = '';


    public $servicesid =[] ;
    public $services =[] ;

    public $temporaryData = [];


    protected $listeners = [
        'openToothModal' => 'handleToothModal'
    ];

    public function mount()
    {
        $this->services = service::all(); // Or your method to get treatments
    }

    public function handleToothModal($quadrant, $tooth)
    {
        
        $this->selectedQuadrant = $quadrant;
        $this->selectedTeeth = $tooth;
        

        $this->showModal = true;
        
        // You could load existing treatment notes here
        // $this->treatmentNotes = Treatment::where(...)->first()->notes ?? '';
    }
    public function closeModal()
        {
            $this->showModal = false;
            $this->reset(['selectedQuadrant', 'selectedTeeth']);
        }
    public function addTreatement()
    {
         $this->temporaryData[] = [
            'service_id' => $this->servicesid,
            'note' => $this->note,
            'quadrant' => $this->selectedQuadrant,
            'tooth' => $this->selectedTeeth,
         ];
         $this->closeModal();
         $this->reset(['note', 'servicesid']);
        
    }
    
    public function SaveTreatement(){
        dd($this->temporaryData);
        
        // Save the treatment data to the database
    }
    public function hasDataForTooth($qu, $to)
    {
        foreach ($this->temporaryData as $item) {
            // dd($item, $qu, $to, $item['quadrant'] === $qu, $item['tooth'] == $to); // Debug the logic

            if (
                isset($item['quadrant'], $item['tooth'])
                 &&
                $item['quadrant'] === $qu &&
                $item['tooth'] == $to
            ) {
                return true;
            }
        }
        return false;
    }
    public function render()
    {
        // var_dump($this->temporaryData); // Debug the data

        return view('livewire.treatement-plan', [
            'quadrants' => [
                'Q1' => [1, 2, 3, 4, 5, 6, 7, 8],
                'Q2' => [1, 2, 3, 4, 5, 6, 7, 8],
                'Q3' => [1, 2, 3, 4, 5, 6, 7, 8],
                'Q4' => [1, 2, 3, 4, 5, 6, 7, 8],
            ]
        ]);
    }



}
