<?php

namespace App\Livewire;

use App\Models\Expense;
use App\Models\Setting;
use App\Services\PersianPdfService;
use App\Services\ShamsiDateConverter;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Expenses extends Component
{
    use WithPagination;

    public $activeTab = 'general';

    public $title;

    public $description;

    public $amount;

    public $expense_date;

    public $payment_method;

    public $editingExpenseId;

    public $isEditing = false;

    public $search = '';

    public $dateFrom;

    public $dateTo;

    public $statusFilter = '';

    // Properties for dynamic report generation modal
    public $showReportModal = false;

    public $reportFrom;

    public $reportTo;

    public $reportCategories = [];

    protected $rules = [
        'title' => 'required|min:3',
        'amount' => 'required|numeric|min:0',
        'expense_date' => 'required',
        'payment_method' => 'required',
    ];

    protected $messages = [
        'title.required' => 'Title is required',
        'title.min' => 'Title must be at least 3 characters',
        'amount.required' => 'Amount is required',
        'amount.numeric' => 'Amount must be a valid number',
        'amount.min' => 'Amount must be greater than 0',
        'expense_date.required' => 'Expense date is required',
        'payment_method.required' => 'Payment method is required',
    ];

    public function mount()
    {
        abort_unless(auth()->user()->can('expense.view'), 403);

        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        if ($calendar_type === 'shamsi') {
            $this->expense_date = ShamsiDateConverter::getCurrentShamsiDate();
        } else {
            $this->expense_date = now()->format('Y-m-d');
        }
    }

    public function create()
    {
        // Check permission
        abort_unless(auth()->user()->can('expense.create'), 403);
        
        $this->validate();

        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        $expense_date = $this->expense_date;

        // Handle date conversion with proper error handling
        if ($calendar_type === 'shamsi') {
            $expense_date = ShamsiDateConverter::toGregorian($this->expense_date);

            // Check if date conversion failed
            if (empty($expense_date) || $expense_date === null) {
                $this->addError('expense_date', __('expense.invalid_date_format'));

                return;
            }
        }

        // Additional validation to ensure we have a valid date
        if (empty($expense_date)) {
            $this->addError('expense_date', __('expense.date_required'));

            return;
        }

        try {
            Expense::create([
                'title' => $this->title,
                'description' => $this->description,
                'amount' => $this->amount,
                'type' => $this->activeTab,
                'expense_date' => $expense_date,
                'payment_method' => $this->payment_method,
                'created_by' => Auth::id(),
                'status' => 'pending',
            ]);

            $this->reset(['title', 'description', 'amount', 'expense_date', 'payment_method']);

            // Reset expense date to current date based on calendar type
            if ($calendar_type === 'shamsi') {
                $this->expense_date = ShamsiDateConverter::getCurrentShamsiDate();
            } else {
                $this->expense_date = now()->format('Y-m-d');
            }

            session()->flash('message', __('expense.expense_created'));

        } catch (\Exception $e) {
            // Log the actual error for debugging
            \Log::error('Expense creation failed: '.$e->getMessage());

            // Show user-friendly error message
            session()->flash('error', __('expense.creation_failed'));
        }
    }

    public function edit($id)
    {
        // Check permission
        abort_unless(auth()->user()->can('expense.edit'), 403);
        
        $expense = Expense::findOrFail($id);
        $this->editingExpenseId = $id;
        $this->title = $expense->title;
        $this->description = $expense->description;
        $this->amount = $expense->amount;

        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        if ($calendar_type === 'shamsi') {
            $this->expense_date = ShamsiDateConverter::toShamsi($expense->expense_date->format('Y-m-d'));
        } else {
            $this->expense_date = $expense->expense_date->format('Y-m-d');
        }

        $this->payment_method = $expense->payment_method;
        $this->isEditing = true;
    }

    public function update()
    {
        // Check permission
        abort_unless(auth()->user()->can('expense.edit'), 403);
        
        $this->validate();

        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        $expense_date = $this->expense_date;

        // Handle date conversion with proper error handling
        if ($calendar_type === 'shamsi') {
            $expense_date = ShamsiDateConverter::toGregorian($this->expense_date);

            // Check if date conversion failed
            if (empty($expense_date) || $expense_date === null) {
                $this->addError('expense_date', __('expense.invalid_date_format'));

                return;
            }
        }

        // Additional validation to ensure we have a valid date
        if (empty($expense_date)) {
            $this->addError('expense_date', __('expense.date_required'));

            return;
        }

        try {
            $expense = Expense::find($this->editingExpenseId);
            $expense->update([
                'title' => $this->title,
                'description' => $this->description,
                'amount' => $this->amount,
                'expense_date' => $expense_date,
                'payment_method' => $this->payment_method,
            ]);

            $this->reset(['title', 'description', 'amount', 'expense_date', 'payment_method', 'editingExpenseId', 'isEditing']);

            // Reset expense date to current date based on calendar type
            if ($calendar_type === 'shamsi') {
                $this->expense_date = ShamsiDateConverter::getCurrentShamsiDate();
            } else {
                $this->expense_date = now()->format('Y-m-d');
            }

            session()->flash('message', __('expense.expense_updated'));

        } catch (\Exception $e) {
            // Log the actual error for debugging
            \Log::error('Expense update failed: '.$e->getMessage());

            // Show user-friendly error message
            session()->flash('error', __('expense.update_failed'));
        }
    }

    public function delete($id)
    {
        // Check permission
        abort_unless(auth()->user()->can('expense.delete'), 403);
        
        Expense::find($id)->delete();
        session()->flash('message', __('expense.expense_deleted'));
    }

    public function approve($id)
    {
        $expense = Expense::find($id);
        $expense->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);
        session()->flash('message', __('expense.expense_approved'));
    }

    public function reject($id)
    {
        $expense = Expense::find($id);
        $expense->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);
        session()->flash('message', __('expense.expense_rejected'));
    }

    public function openReportModal()
    {
        $this->showReportModal = true;
        $this->reportCategories = [
            Expense::TYPE_GENERAL,
            Expense::TYPE_CLINIC_PURCHASE,
            Expense::TYPE_STAFF,
        ];

        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        if ($calendar_type === 'shamsi') {
            $this->reportFrom = ShamsiDateConverter::toShamsi(now()->startOfMonth()->toDateString());
            $this->reportTo = ShamsiDateConverter::getCurrentShamsiDate();
        } else {
            $this->reportFrom = now()->startOfMonth()->toDateString();
            $this->reportTo = now()->toDateString();
        }
    }

    public function closeReportModal()
    {
        $this->showReportModal = false;
    }

    public function downloadReport()
    {
        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        $start = $this->reportFrom;
        $end = $this->reportTo;

        // Convert Shamsi dates to Gregorian for database query
        if ($calendar_type === 'shamsi') {
            $start = ShamsiDateConverter::toGregorian($this->reportFrom);
            $end = ShamsiDateConverter::toGregorian($this->reportTo);
        }

        $expenses = Expense::query()
            ->when(! empty($this->reportCategories), function ($query) {
                $query->whereIn('type', $this->reportCategories);
            })
            ->when($start, function ($query) use ($start) {
                return $query->where('expense_date', '>=', $start);
            })
            ->when($end, function ($query) use ($end) {
                return $query->where('expense_date', '<=', $end);
            })
            ->get();

        $this->showReportModal = false;

        return PersianPdfService::streamDownload(
            'livewire.expense-report',
            [
                'expenses' => $expenses,
                'type' => 'selected',
                'dateFrom' => $this->reportFrom,
                'dateTo' => $this->reportTo,
                'calendar_type' => $calendar_type,
            ],
            'expense-report.pdf'
        );
    }

    public function render()
    {
        $calendar_type = Setting::first()->calendar_type ?? 'AD';

        // Convert filter dates if using Shamsi calendar
        $dateFrom = $this->dateFrom;
        $dateTo = $this->dateTo;

        if ($calendar_type === 'shamsi') {
            if ($this->dateFrom) {
                $dateFrom = ShamsiDateConverter::toGregorian($this->dateFrom);
            }
            if ($this->dateTo) {
                $dateTo = ShamsiDateConverter::toGregorian($this->dateTo);
            }
        }

        $expenses = Expense::query()
            ->when($this->activeTab !== 'all', function ($query) {
                return $query->where('type', $this->activeTab);
            })
            ->when($this->search, function ($query) {
                return $query->where(function ($q) {
                    $q->where('title', 'like', '%'.$this->search.'%')
                        ->orWhere('description', 'like', '%'.$this->search.'%');
                });
            })
            ->when($dateFrom, function ($query) use ($dateFrom) {
                return $query->where('expense_date', '>=', $dateFrom);
            })
            ->when($dateTo, function ($query) use ($dateTo) {
                return $query->where('expense_date', '<=', $dateTo);
            })
            ->when($this->statusFilter, function ($query) {
                return $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.expenses', [
            'expenses' => $expenses,
            'calendar_type' => $calendar_type,
            'current_shamsi_date' => ShamsiDateConverter::getCurrentShamsiDate(),
            'current_shamsi_year' => ShamsiDateConverter::getCurrentShamsiYear(),
        ]);
    }
}
