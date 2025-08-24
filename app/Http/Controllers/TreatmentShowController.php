<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Treatement_plan;

class TreatmentShowController extends Controller
{
    public function show($patient, $treatmentPlan = null)
    {
        // Check permissions
        abort_unless(auth()->user()->can('treatment_plan.view'), 403);

        try {
            // Debug the parameters
            $debugInfo = [
                'patient_param' => $patient,
                'patient_type' => gettype($patient),
                'treatmentPlan_param' => $treatmentPlan,
                'treatmentPlan_type' => gettype($treatmentPlan),
            ];

            // Load patient
            $patientModel = Patient::findOrFail($patient);
            $debugInfo['patient_loaded'] = $patientModel->first_name.' '.$patientModel->last_name;

            // Load treatment plans
            $treatmentPlans = Treatement_plan::where('patient_id', $patient)
                ->with(['treatement_plan_items.service', 'doctor'])
                ->get();
            $debugInfo['treatment_plans_count'] = $treatmentPlans->count();

            // Load specific treatment plan
            $selectedTreatmentPlan = null;
            if ($treatmentPlan) {
                $selectedTreatmentPlan = $treatmentPlans->firstWhere('id', $treatmentPlan);
                if (! $selectedTreatmentPlan) {
                    $selectedTreatmentPlan = Treatement_plan::with(['treatement_plan_items.service', 'doctor'])
                        ->find($treatmentPlan);
                }
            } elseif ($treatmentPlans->count() > 0) {
                $selectedTreatmentPlan = $treatmentPlans->first();
            }

            if ($selectedTreatmentPlan) {
                $debugInfo['selected_plan_id'] = $selectedTreatmentPlan->id;
                $debugInfo['selected_plan_items'] = $selectedTreatmentPlan->treatement_plan_items->count();
            }

            // Process teeth treatments
            $teethTreatments = [];
            if ($selectedTreatmentPlan && $selectedTreatmentPlan->treatement_plan_items) {
                foreach ($selectedTreatmentPlan->treatement_plan_items as $item) {
                    if (! $item->quadrant || ! $item->tooth_number) {
                        continue;
                    }

                    $quadrant = (string) $item->quadrant;
                    $tooth = (int) $item->tooth_number;

                    if (! isset($teethTreatments[$quadrant])) {
                        $teethTreatments[$quadrant] = [];
                    }

                    if (! isset($teethTreatments[$quadrant][$tooth])) {
                        $teethTreatments[$quadrant][$tooth] = [];
                    }

                    $serviceName = 'Unknown Service';
                    if ($item->service && isset($item->service->name)) {
                        $serviceName = (string) $item->service->name;
                    }

                    $note = '';
                    if ($item->note && is_string($item->note)) {
                        $note = $item->note;
                    }

                    $teethTreatments[$quadrant][$tooth][] = [
                        'service_name' => $serviceName,
                        'price' => (float) ($item->services_price ?? 0),
                        'final_price' => (float) ($item->final_price ?? $item->services_price ?? 0),
                        'status' => (string) ($selectedTreatmentPlan->status ?? 'pending'),
                        'note' => $note,
                    ];
                }
            }

            $debugInfo['teeth_treatments_count'] = count($teethTreatments);

            return view('treatment-show-controller', compact(
                'patientModel',
                'treatmentPlans',
                'selectedTreatmentPlan',
                'teethTreatments',
                'debugInfo'
            ));

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
        }
    }
}
