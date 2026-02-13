<?php

namespace App\Livewire;

use App\Models\Outlet;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts::app', ['title' => 'Outlet'])]
class OutletList extends Component
{
    use WithPagination;

    public $perPage = 10;
    public $search = '';
    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
    ];

    public $id = '';
    public $name = '';
    public $address = '';
    public $phone = '';
    public $isEdit = false;

    public function updated($property)
    {
        if (in_array($property, ['search', 'perPage'])) {
            $this->resetPage();
        }
    }

    public function openModalOutlet($data = null)
    {
        if ($data) {
            $this->isEdit = true;
            $this->fill($data);
            $this->dispatch('open-modal-edit-outlet');
        } else {
            $this->isEdit = false;
            $this->dispatch('open-modal-add-outlet');
        }
    }

    public function closeModalOutlet()
    {
        $this->resetErrorBag();
        $this->reset(['id', 'name', 'address', 'phone', 'isEdit']);
        $this->dispatch('close-modal-oultet');
    }

    public function openModalDelete($id, $name)
    {
        $this->id = $id;
        $this->name = $name;
        $this->dispatch('open-modal-delete-outlet');
    }

    public function closeModalDelete()
    {
        $this->resetErrorBag();
        $this->reset(['id', 'name']);
        $this->dispatch('close-modal-delete-outlet');
    }

    public function saveOutlet()
    {
        $this->validate([
            'name' => 'required',
            'address' => 'required',
            'phone' => 'nullable|numeric',
        ], [
            'name.required' => 'Nama tidak boleh kosong',
            'address.required' => 'Alamat tidak boleh kosong',
            'phone.numeric' => 'Telepon harus berupa angka',
        ]);

        $type = '';
        $message = '';
        try {
            if (!$this->isEdit) {
                Outlet::create([
                    'tenant_id' => Auth::user()->tenant_id,
                    'name' => $this->name,
                    'address' => $this->address,
                    'phone' => $this->phone ?: null
                ]);
                $message = 'Berhasil menambah outlet';
            } else {
                $outlet = Outlet::findOrFail($this->id);
                $outlet->update([
                    'name' => $this->name,
                    'address' => $this->address,
                    'phone' => $this->phone ?: null
                ]);
                $message = 'Berhasil menyimpan perubahan outlet';
            }
            $type = 'success';
        } catch (\Throwable $th) {
            $message = !$this->isEdit ?
                'Gagal menambah outlet. Terdapat error pada sistem.' :
                'Gagal menyimpan perubahan outlet. Terdapat error pada sistem.';
            $type = 'error';
        }
        $this->dispatch('close-modal-outlet');
        $this->dispatch('toast', message: $message, type: $type);
    }

    public function submitDelete()
    {
        try {
            $outlet = Outlet::findOrFail($this->id);
            $outlet->delete();
            $message = 'Berhasil menghapus outlet';
            $type = 'success';
        } catch (\Throwable $th) {
            $message = 'Gagal menghapus outlet. Terdapat error pada sistem.';
            $type = 'success';
        }
        $this->dispatch('close-modal-delete-outlet');
        $this->dispatch('toast', message: $message, type: $type);
    }

    public function render()
    {
        $user = Auth::user();
        $subscription = Subscription::select(['plan', 'started_at', 'expired_at', 'status'])
            ->where('tenant_id', $user->tenant_id)
            ->first();
        $outlets = Outlet::where('tenant_id', $user->tenant_id)
            ->orderBy('created_at', 'desc')
            ->search($this->search)
            ->paginate($this->perPage);
        return view('livewire.pages.outlet', compact(['outlets', 'subscription']));
    }
}
