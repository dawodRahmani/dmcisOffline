<?php

namespace App\Livewire;

use App\Models\Expense;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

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

    protected $rules = [
        'title' => 'required|min:3',
        'amount' => 'required|numeric|min:0',
        'expense_date' => 'required|date',
        'payment_method' => 'required',
    ];

    public function mount()
    {
        $this->expense_date = now()->format('Y-m-d');
    }

    public function create()
    {
        $this->validate();
        
        Expense::create([
            'title' => $this->title,
            'description' => $this->description,
            'amount' => $this->amount,
            'type' => $this->activeTab,
            'expense_date' => $this->expense_date,
            'payment_method' => $this->payment_method,
            'created_by' => Auth::id(),
            'status' => 'pending'
        ]);

        $this->reset(['title', 'description', 'amount', 'expense_date', 'payment_method']);
        session()->flash('message', 'Expense created successfully.');
    }

    public function edit($id)
    {
        $expense = Expense::findOrFail($id);
        $this->editingExpenseId = $id;
        $this->title = $expense->title;
        $this->description = $expense->description;
        $this->amount = $expense->amount;
        $this->expense_date = $expense->expense_date->format('Y-m-d');
        $this->payment_method = $expense->payment_method;
        $this->isEditing = true;
    }

    public function update()
    {
        $this->validate();
        
        $expense = Expense::find($this->editingExpenseId);
        $expense->update([
            'title' => $this->title,
            'description' => $this->description,
            'amount' => $this->amount,
            'expense_date' => $this->expense_date,
            'payment_method' => $this->payment_method,
        ]);

        $this->reset(['title', 'description', 'amount', 'expense_date', 'payment_method', 'editingExpenseId', 'isEditing']);
        session()->flash('message', 'Expense updated successfully.');
    }

    public function delete($id)
    {
        Expense::find($id)->delete();
        session()->flash('message', 'Expense deleted successfully.');
    }

    public function approve($id)
    {
        $expense = Expense::find($id);
        $expense->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now()
        ]);
        session()->flash('message', 'Expense approved successfully.');
    }

    public function reject($id)
    {
        $expense = Expense::find($id);
        $expense->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now()
        ]);
        session()->flash('message', 'Expense rejected successfully.');
    }

    public function downloadReport()
    {
        $expenses = Expense::query()
            ->when($this->activeTab !== 'all', function ($query) {
                return $query->where('type', $this->activeTab);
            })
            ->when($this->dateFrom, function ($query) {
                return $query->where('expense_date', '>=', $this->dateFrom);
            })
            ->when($this->dateTo, function ($query) {
                return $query->where('expense_date', '<=', $this->dateTo);
            })
            ->when($this->statusFilter, function ($query) {
                return $query->where('status', $this->statusFilter);
            })
            ->get();

        $pdf = PDF::loadView('livewire.expense-report', [
            'expenses' => $expenses,
            'type' => $this->activeTab,
            'dateFrom' => $this->dateFrom,
            'dateTo' => $this->dateTo
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'expense-report.pdf');
    }

    public function render()
    {
        $expenses = Expense::query()
            ->when($this->activeTab !== 'all', function ($query) {
                return $query->where('type', $this->activeTab);
            })
            ->when($this->search, function ($query) {
                return $query->where(function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->dateFrom, function ($query) {
                return $query->where('expense_date', '>=', $this->dateFrom);
            })
            ->when($this->dateTo, function ($query) {
                return $query->where('expense_date', '<=', $this->dateTo);
            })
            ->when($this->statusFilter, function ($query) {
                return $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.expenses', [
            'expenses' => $expenses
        ]);
    }
}
