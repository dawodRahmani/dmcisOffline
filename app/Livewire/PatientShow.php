<?php

namespace App\Livewire;

use App\Models\Patient;
use App\Models\Setting;
use App\Models\Treatement_plan;
use App\Services\PersianPdfService;
use App\Services\ShamsiDateConverter;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class PatientShow extends Component
{
    public $patient;

    public $activeTab = 'Appointment';

    public $tabs = [];

    public $showReportModal = false;

    public $reportSections = [
        'patient_info' => true,
        'appointments' => false,
        'medical_history' => false,
        'xrays_files' => false,
        'treatments' => false,
        'payments' => false,
        'follow_ups' => false,
        'prescriptions' => false,
    ];

    public $selectedTreatments = [];

    public $treatmentSelectionType = 'all'; // all, specific

    public $selectedAppointments = [];

    public $appointmentSelectionType = 'all'; // all, specific

    public $selectedPayments = [];

    public $paymentSelectionType = 'all'; // all, specific

    public $selectedPrescriptions = [];

    public $prescriptionSelectionType = 'all'; // all, specific

    public $selectedMedicalHistories = [];

    public $medicalHistorySelectionType = 'all'; // all, specific

    public function mount($patient)
    {
        abort_unless(auth()->user()->can('patient.view'), 403);
        if (is_numeric($patient)) {
            $this->patient = Patient::with([
                'treatement_plans.treatement_plan_items.service',
                'treatement_plans.doctor',
                'payments',
                'medicalHistories',
                'prescriptions.items',
            ])->findOrFail($patient);
        } else {
            $this->patient = $patient->load('prescriptions.items');
        }

        $this->tabs = [
            'Appointment' => __('patient.tabs.Appointment'),
            'medical_history' => __('patient.tabs.medical_history'),
            'xrays_files' => __('patient.tabs.xrays_files'),
            'follow_up' => __('patient.tabs.follow_up'),
            'Treatment' => __('patient.tabs.Treatment'),
            'Payment' => __('patient.tabs.Payment'),
            'prescriptions' => __('patient.tabs.prescriptions'),
        ];
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function deleteTreatmentPlan($planId)
    {
        // Check permission
        abort_unless(auth()->user()->can('treatment_plan.delete'), 403);
        
        $plan = Treatement_plan::with('payment.paymentItems', 'treatement_plan_items')->find($planId);
        if ($plan) {
            DB::transaction(function () use ($plan) {
                $plan->treatement_plan_items()->delete();
                if ($plan->payment) {
                    $plan->payment->paymentItems()->delete();
                    $plan->payment->delete();
                }
                $plan->delete();
            });
            $this->patient = Patient::with([
                'treatement_plans.treatement_plan_items.service',
                'treatement_plans.doctor',
                'payments',
                'medicalHistories',
                'prescriptions.items',
            ])->find($this->patient->id);
        }
    }

    public function openReportModal()
    {
        $this->showReportModal = true;
    }

    public function closeReportModal()
    {
        $this->showReportModal = false;
    }

    public function generateReport()
    {
        $patient = Patient::findOrFail($this->patient->id);

        $eagerLoads = ['appointments'];

        if ($this->reportSections['treatments']) {
            $eagerLoads[] = 'treatement_plans.treatement_plan_items.service';
            $eagerLoads[] = 'treatement_plans.doctor';
        }

        if ($this->reportSections['medical_history']) {
            $eagerLoads[] = 'medicalHistories';
        }

        if ($this->reportSections['payments']) {
            $eagerLoads[] = 'payments.paymentItems';
        }

        if ($this->reportSections['prescriptions']) {
            $eagerLoads[] = 'prescriptions.items';
        }

        $patient = Patient::with($eagerLoads)->findOrFail($this->patient->id);

        $selectedTreatments = collect();
        if ($this->reportSections['treatments']) {
            if ($this->treatmentSelectionType === 'specific' && ! empty($this->selectedTreatments)) {
                $selectedTreatments = $patient->treatement_plans->whereIn('id', $this->selectedTreatments);
            } else {
                $selectedTreatments = $patient->treatement_plans;
            }
        }

        $selectedAppointments = collect();
        if ($this->reportSections['appointments']) {
            if ($this->appointmentSelectionType === 'specific' && ! empty($this->selectedAppointments)) {
                $selectedAppointments = $patient->appointments->whereIn('id', $this->selectedAppointments);
            } else {
                $selectedAppointments = $patient->appointments;
            }
        }

        $selectedPayments = collect();
        if ($this->reportSections['payments']) {
            if ($this->paymentSelectionType === 'specific' && ! empty($this->selectedPayments)) {
                $selectedPayments = $patient->payments->whereIn('id', $this->selectedPayments);
            } else {
                $selectedPayments = $patient->payments;
            }
        }

        $selectedPrescriptions = collect();
        if ($this->reportSections['prescriptions']) {
            if ($this->prescriptionSelectionType === 'specific' && ! empty($this->selectedPrescriptions)) {
                $selectedPrescriptions = $patient->prescriptions->whereIn('id', $this->selectedPrescriptions);
            } else {
                $selectedPrescriptions = $patient->prescriptions;
            }
        }

        $selectedMedicalHistories = collect();
        if ($this->reportSections['medical_history']) {
            if ($this->medicalHistorySelectionType === 'specific' && ! empty($this->selectedMedicalHistories)) {
                $selectedMedicalHistories = $patient->medicalHistories->whereIn('id', $this->selectedMedicalHistories);
            } else {
                $selectedMedicalHistories = $patient->medicalHistories;
            }
        }

        $this->closeReportModal();

        return PersianPdfService::streamDownload(
            'livewire.patient-report-dynamic',
            [
                'patient' => $patient,
                'reportSections' => $this->reportSections,
                'selectedTreatments' => $selectedTreatments,
                'selectedAppointments' => $selectedAppointments,
                'selectedPayments' => $selectedPayments,
                'selectedPrescriptions' => $selectedPrescriptions,
                'selectedMedicalHistories' => $selectedMedicalHistories,
            ],
            'patient-report-'.$patient->id.'.pdf'
        );
    }

    public function render()
    {
        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        
        return view('livewire.patient-show', [
            'patient' => $this->patient,
            'activeTab' => $this->activeTab,
            'tabs' => $this->tabs,
            'calendar_type' => $calendar_type,
            'current_shamsi_year' => ShamsiDateConverter::getCurrentShamsiYear(),
            'current_shamsi_date' => ShamsiDateConverter::getCurrentShamsiDate(),
        ]);
    }
}
