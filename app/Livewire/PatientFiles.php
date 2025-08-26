<?php

namespace App\Livewire;

use App\Models\Patient;
use App\Models\PatientFile;
use App\Models\Setting;
use App\Services\ShamsiDateConverter;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class PatientFiles extends Component
{
    use WithFileUploads, WithPagination;

    public $patient;

    public $showModal = false;

    public $modalTitle = '';

    public $file;

    public $title;

    public $file_type = 'xray';

    public $description;

    public $selectedFile;

    public $editMode = false;

    protected $rules = [
        'title' => 'required|string|max:255',
        'file_type' => 'required|string',
        'file' => 'required|file|max:10240', // 10MB max
        'description' => 'nullable|string',
    ];

    public function mount($patient)
    {
        abort_unless(auth()->user()->can('patient.files.view'), 403);
        if (is_numeric($patient)) {
            $this->patient = Patient::findOrFail($patient);
        } else {
            $this->patient = $patient;
        }
    }

    public function openModal($fileId = null)
    {
        if ($fileId) {
            $this->selectedFile = PatientFile::find($fileId);
            $this->title = $this->selectedFile->title;
            $this->file_type = $this->selectedFile->file_type;
            $this->description = $this->selectedFile->description;
            $this->editMode = true;
            $this->modalTitle = 'Edit File';
        } else {
            $this->resetForm();
            $this->editMode = false;
            $this->modalTitle = 'Upload New File';
        }
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset(['title', 'file_type', 'file', 'description', 'selectedFile']);
    }

    public function save()
    {
        $this->validate();

        $filePath = $this->file->store('patient-files', 'public');

        if ($this->editMode) {
            $this->selectedFile->update([
                'title' => $this->title,
                'file_type' => $this->file_type,
                'file_path' => $filePath,
                'file_name' => $this->file->getClientOriginalName(),
                'description' => $this->description,
                'date' => $this->date ?: $this->selectedFile->date,
            ]);
        } else {
            PatientFile::create([
                'patient_id' => $this->patient->id,
                'title' => $this->title,
                'file_type' => $this->file_type,
                'file_path' => $filePath,
                'file_name' => $this->file->getClientOriginalName(),
                'description' => $this->description,
                'date' => now(),
                // 'uploaded_by' => auth()->user()->name,
            ]);
        }

        $this->closeModal();
        $this->dispatch('file-saved');
    }

    public function deleteFile($fileId)
    {
        $file = PatientFile::find($fileId);
        if ($file) {
            \Storage::disk('public')->delete($file->file_path);
            $file->delete();
            $this->dispatch('file-deleted');
        }
    }

    public function render()
    {
        $files = PatientFile::where('patient_id', $this->patient->id)
            ->latest()
            ->paginate(6);
            
        $calendar_type = Setting::first()->calendar_type ?? 'AD';

        return view('livewire.components.patient-tabs-xrays-files', [
            'files' => $files,
            'calendar_type' => $calendar_type,
            'current_shamsi_year' => ShamsiDateConverter::getCurrentShamsiYear(),
            'current_shamsi_date' => ShamsiDateConverter::getCurrentShamsiDate(),
        ]);
    }
}
