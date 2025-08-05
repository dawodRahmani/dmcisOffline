<?php

namespace App\Livewire;

use App\Models\Setting;
use Livewire\Component;
use Livewire\WithFileUploads;

class Settings extends Component
{
    use WithFileUploads;

    public $clinic_name;

    public $logo;

    public $clinic_address;

    public $phone_number;

    public $email;

    public $current_logo_path;

    public $calendar_type;

    public function mount()
    {
        abort_unless(auth()->user()->can('setting.view'), 403);
        $setting = Setting::first();
        if ($setting) {
            $this->clinic_name = $setting->clinic_name;
            $this->clinic_address = $setting->clinic_address;
            $this->phone_number = $setting->phone_number;
            $this->email = $setting->email;
            $this->current_logo_path = $setting->logo_path;
            $this->calendar_type = $setting->calendar_type;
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
            'calendar_type' => 'required|in:AD,shamsi',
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
        session()->flash('message', __('settings.settings_updated'));
    }

    public function render()
    {
        return view('livewire.settings');
    }
}
