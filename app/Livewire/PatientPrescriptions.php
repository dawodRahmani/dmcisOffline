<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Patient;
use App\Models\Prescription;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PatientPrescriptions extends Component
{
    public Patient $patient;
    public $showModal = false;
    public $prescriptionDate;
    public $instructions;
    public $items = [];

    protected $rules = [
        'prescriptionDate' => 'required|date',
        'instructions' => 'nullable|string',
        'items.*.medicine_name' => 'required|string|max:255',
        'items.*.dosage' => 'required|string|max:255',
        'items.*.frequency' => 'required|string|max:255',
        'items.*.duration' => 'required|string|max:255',
        'items.*.note' => 'nullable|string|max:255',
    ];

    public function mount(Patient $patient)
    {
        abort_unless(auth()->user()->can('prescription.view'), 403);
        $this->patient = $patient;
        $this->prescriptionDate = now()->format('Y-m-d');
        $this->items = [
            ['medicine_name' => '', 'dosage' => '', 'frequency' => '', 'duration' => '', 'note' => '']
        ];
    }

    public function openModal()
    {
        $this->resetValidation();
        $this->prescriptionDate = now()->format('Y-m-d');
        $this->instructions = '';
        $this->items = [
            ['medicine_name' => '', 'dosage' => '', 'frequency' => '', 'duration' => '', 'note' => '']
        ];
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function addItem()
    {
        $this->items[] = ['medicine_name' => '', 'dosage' => '', 'frequency' => '', 'duration' => '', 'note' => ''];
    }

    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function save()
    {
        $this->validate();

        $prescription = Prescription::create([
            'patient_id' => $this->patient->id,
            'doctor_id' => Auth::id(),
            'date' => $this->prescriptionDate,
            'instructions' => $this->instructions,
        ]);

        foreach ($this->items as $item) {
            $prescription->items()->create($item);
        }

        $this->patient->load('prescriptions.items');
        $this->closeModal();

        $pdf = Pdf::loadView('livewire.prescription-pdf', [
            'prescription' => $prescription,
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'prescription-' . $prescription->id . '.pdf');
    }

    public function downloadPdf($id)
    {
        $prescription = Prescription::with('items', 'patient', 'doctor')->findOrFail($id);
        $pdf = Pdf::loadView('livewire.prescription-pdf', [
            'prescription' => $prescription,
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'prescription-' . $prescription->id . '.pdf');
    }

    public function render()
    {
        return view('livewire.components.patient-tabs-prescriptions', [
            'prescriptions' => $this->patient->prescriptions()->latest()->get(),
        ]);
    }
}
