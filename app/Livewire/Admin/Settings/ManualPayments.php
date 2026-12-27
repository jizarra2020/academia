<?php

namespace App\Livewire\Admin\Settings;

use App\Models\ManualPaymentMethod;
use App\Services\FileUploadService;
use Livewire\Component;
use Livewire\WithFileUploads;

class ManualPayments extends Component
{
    use WithFileUploads;

    public $methods;

    public $isModalOpen = false;

    public $editId = null;

    // Form fields
    public $name;

    public $beneficiary;

    public $currency;

    public $commission_type = 'none';

    public $commission_value = 0.00;

    public $instructions;

    // File uploads
    public $logo;

    public $qr;

    // Existing paths
    public $existing_logo_path;

    public $existing_qr_path;

    protected $rules = [
        'name' => 'required|string|max:255',
        'beneficiary' => 'nullable|string|max:255',
        'currency' => 'nullable|string|max:10',
        'commission_type' => 'required|in:none,fixed,percentage',
        'commission_value' => 'required|numeric|min:0',
        'instructions' => 'nullable|string',
        'logo' => 'nullable|image|max:2048',
        'qr' => 'nullable|image|max:2048',
    ];

    public function mount()
    {
        $this->loadMethods();
    }

    public function loadMethods()
    {
        $this->methods = ManualPaymentMethod::all();
    }

    public function openModal()
    {
        $this->resetForm();
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset([
            'editId', 'name', 'beneficiary', 'currency',
            'commission_type', 'commission_value', 'instructions',
            'logo', 'qr', 'existing_logo_path', 'existing_qr_path',
        ]);
        $this->resetValidation();
    }

    public function edit($id)
    {
        $method = ManualPaymentMethod::findOrFail($id);
        $this->editId = $method->id;
        $this->name = $method->name;
        $this->beneficiary = $method->beneficiary;
        $this->currency = $method->currency;
        $this->commission_type = $method->commission_type;
        $this->commission_value = $method->commission_value;
        $this->instructions = $method->instructions;
        $this->existing_logo_path = $method->logo_path;
        $this->existing_qr_path = $method->qr_path;

        $this->isModalOpen = true;
    }

    public function save(FileUploadService $fileUploadService)
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'beneficiary' => $this->beneficiary,
            'currency' => strtoupper($this->currency),
            'commission_type' => $this->commission_type,
            'commission_value' => $this->commission_value,
            'instructions' => $this->instructions,
        ];

        if ($this->logo) {
            $data['logo_path'] = $fileUploadService->upload($this->logo, 'manual_payments/logos');
        }

        if ($this->qr) {
            $data['qr_path'] = $fileUploadService->upload($this->qr, 'manual_payments/qrs');
        }

        if ($this->editId) {
            ManualPaymentMethod::findOrFail($this->editId)->update($data);
            session()->flash('message', 'Método de pago actualizado exitosamente.');
        } else {
            ManualPaymentMethod::create($data);
            session()->flash('message', 'Método de pago creado exitosamente.');
        }

        $this->closeModal();
        $this->loadMethods();
    }

    public function delete($id)
    {
        ManualPaymentMethod::findOrFail($id)->delete();
        $this->loadMethods();
        session()->flash('message', 'Método de pago eliminado exitosamente.');
    }

    public function toggleActive($id)
    {
        $method = ManualPaymentMethod::findOrFail($id);
        $method->update(['is_active' => ! $method->is_active]);
        $this->loadMethods();
    }

    public function render()
    {
        return view('livewire.admin.settings.manual-payments');
    }
}
