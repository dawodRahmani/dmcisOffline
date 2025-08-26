<?php

namespace App\Livewire;

use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Setting;
use App\Services\PersianPdfService;
use App\Services\ShamsiDateConverter;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class PatientPrescriptions extends Component
{
    public Patient $patient;

    public $showModal = false;

    public $instructions;

    public $items = [];

    protected $rules = [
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
        $this->items = [
            ['medicine_name' => '', 'dosage' => '', 'frequency' => '', 'duration' => '', 'note' => ''],
        ];
    }

    public function openModal()
    {
        $this->resetValidation();
        $this->instructions = '';
        $this->items = [
            ['medicine_name' => '', 'dosage' => '', 'frequency' => '', 'duration' => '', 'note' => ''],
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
            'date' => now(),
            'instructions' => $this->instructions,
        ]);

        foreach ($this->items as $item) {
            $prescription->items()->create($item);
        }

        $this->patient->load('prescriptions.items');
        $this->closeModal();

        return PersianPdfService::streamDownload(
            'livewire.prescription-pdf',
            ['prescription' => $prescription],
            'prescription-'.$prescription->id.'.pdf'
        );
    }

    public function downloadPdf($id)
    {
        $prescription = Prescription::with('items', 'patient', 'doctor')->findOrFail($id);

        return PersianPdfService::streamDownload(
            'livewire.prescription-pdf',
            ['prescription' => $prescription],
            'prescription-'.$prescription->id.'.pdf'
        );
    }

    public function render()
    {
        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        
        return view('livewire.components.patient-tabs-prescriptions', [
            'prescriptions' => $this->patient->prescriptions()->latest()->get(),
            'calendar_type' => $calendar_type,
            'current_shamsi_year' => ShamsiDateConverter::getCurrentShamsiYear(),
            'current_shamsi_date' => ShamsiDateConverter::getCurrentShamsiDate(),
        ]);
    }
}
