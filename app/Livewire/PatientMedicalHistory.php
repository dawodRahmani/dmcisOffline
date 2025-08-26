<?php

namespace App\Livewire;

use App\Models\MedicalHistory;
use App\Models\Patient;
use App\Models\Setting;
use App\Services\ShamsiDateConverter;
use Livewire\Component;
use Livewire\WithPagination;

class PatientMedicalHistory extends Component
{
    use WithPagination;

    public $patient;

    public $showModal = false;

    public $editing = false;

    public $medicalHistoryId;

    public $condition;

    public $description;

    public $diagnosis_date;

    public $treatment;

    public $status = 'active';

    public $notes;

    protected $rules = [
        'condition' => 'required|string|max:255',
        'description' => 'nullable|string',
        'treatment' => 'nullable|string|max:255',
        'status' => 'required|string|in:active,resolved,chronic',
        'notes' => 'nullable|string',
    ];

    public function mount(Patient $patient)
    {
        abort_unless(auth()->user()->can('patient.medical_history.view'), 403);
        $this->patient = $patient;
    }

    public function render()
    {
        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        
        return view('livewire.components.patient-tabs-medical-history', [
            'medicalHistories' => $this->patient->medicalHistories()->latest()->paginate(10),
            'calendar_type' => $calendar_type,
            'current_shamsi_year' => ShamsiDateConverter::getCurrentShamsiYear(),
            'current_shamsi_date' => ShamsiDateConverter::getCurrentShamsiDate(),
        ]);
    }

    public function openModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset([
            'medicalHistoryId',
            'condition',
            'description',
            'diagnosis_date',
            'treatment',
            'status',
            'notes',
            'editing',
        ]);
    }

    public function edit(MedicalHistory $medicalHistory)
    {
        $this->editing = true;
        $this->medicalHistoryId = $medicalHistory->id;
        $this->condition = $medicalHistory->condition;
        $this->description = $medicalHistory->description;
        $this->diagnosis_date = $medicalHistory->diagnosis_date->format('Y-m-d');
        $this->treatment = $medicalHistory->treatment;
        $this->status = $medicalHistory->status;
        $this->notes = $medicalHistory->notes;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->editing) {
            $medicalHistory = MedicalHistory::find($this->medicalHistoryId);
            $medicalHistory->update([
                'condition' => $this->condition,
                'description' => $this->description,
                'diagnosis_date' => $this->diagnosis_date ?: now(), // Keep existing date if editing
                'treatment' => $this->treatment,
                'status' => $this->status,
                'notes' => $this->notes,
            ]);
        } else {
            $this->patient->medicalHistories()->create([
                'condition' => $this->condition,
                'description' => $this->description,
                'diagnosis_date' => now(), // Auto-set current date for new records
                'treatment' => $this->treatment,
                'status' => $this->status,
                'notes' => $this->notes,
            ]);
        }

        $this->closeModal();
        $this->dispatch('medical-history-saved');
    }

    public function delete(MedicalHistory $medicalHistory)
    {
        $medicalHistory->delete();
        $this->dispatch('medical-history-deleted');
    }
}
