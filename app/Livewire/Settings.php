<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Setting;

class Settings extends Component
{
    use WithFileUploads;

    public $clinic_name;
    public $logo;
    public $clinic_address;
    public $phone_number;
    public $email;
    public $website;
    public $working_hours;
    public $time_zone;
    public $current_logo_path;

    public function mount()
    {
        $setting = Setting::first();
        if ($setting) {
            $this->clinic_name = $setting->clinic_name;
            $this->clinic_address = $setting->clinic_address;
            $this->phone_number = $setting->phone_number;
            $this->email = $setting->email;
            $this->website = $setting->website;
            $this->working_hours = $setting->working_hours;
            $this->time_zone = $setting->time_zone;
            $this->current_logo_path = $setting->logo_path;
        }
    }

    protected function rules()
    {
        return [
            'clinic_name' => 'required|string|max:255',
            'logo' => 'nullable|image',
            'clinic_address' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'working_hours' => 'nullable|string|max:255',
            'time_zone' => 'nullable|string|max:255',
        ];
    }

    public function save()
    {
        $validated = $this->validate();

        if ($this->logo) {
            $validated['logo_path'] = $this->logo->store('logos', 'public');
        }

        $setting = Setting::first();
        if ($setting) {
            $setting->update($validated);
        } else {
            $setting = Setting::create($validated);
        }

        $this->current_logo_path = $setting->logo_path;
        session()->flash('message', 'Settings updated successfully.');
    }

    public function render()
    {
        return view('livewire.settings');
    }
}
