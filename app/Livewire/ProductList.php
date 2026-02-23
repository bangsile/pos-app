<?php

namespace App\Livewire;

use App\Models\OutletProduct;
use App\Models\Product;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts::app', ['title' => 'Product'])]
class ProductList extends Component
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
    public $sku = '';
    public $isEdit = false;


    public function openModalProduct($data = null)
    {
        if ($data) {
            $this->isEdit = true;
            $this->fill($data);
            $this->dispatch('open-modal-edit-product');
        } else {
            $this->isEdit = false;
            $this->dispatch('open-modal-add-product');
        }
    }

    public function closeModalProduct()
    {
        $this->resetErrorBag();
        $this->reset(['id', 'name', 'sku', 'isEdit']);
        $this->dispatch('close-modal-product');
    }

    public function openModalDelete($id, $name)
    {
        $this->id = $id;
        $this->name = $name;
        $this->dispatch('open-modal-delete-product');
    }

    public function closeModalDelete()
    {
        $this->resetErrorBag();
        $this->reset(['id', 'name']);
        $this->dispatch('close-modal-delete-product');
    }

    public function saveProduct()
    {
        $this->validate([
            'name' => 'required',
            'sku' => 'required',
        ], [
            'name.required' => 'Nama tidak boleh kosong',
            'sku.required' => 'SKU / Kode Produk tidak boleh kosong',
        ]);

        $type = '';
        $message = '';
        try {
            if (!$this->isEdit) {
                $product = Product::create([
                    'tenant_id' => Auth::user()->tenant_id,
                    'name' => $this->name,
                    'sku' => $this->sku,
                ]);

                $outlets = Auth::user()->tenant->outlets;
                if ($outlets->count() == 1) {
                    OutletProduct::create([
                        'outlet_id' => $outlets->first()->id,
                        'product_id' => $product->id,
                        'stock' => 0,
                        'price' => 0,
                    ]);
                }

                $message = 'Berhasil menambah produk';
            } else {
                $product = Product::findOrFail($this->id);
                $product->update([
                    'name' => $this->name,
                    'sku' => $this->sku,
                ]);
                $message = 'Berhasil menyimpan perubahan produk';
            }
            $type = 'success';
        } catch (\Throwable $th) {
            $message = !$this->isEdit ?
                'Gagal menambah produk. Terdapat error pada sistem.' :
                'Gagal menyimpan perubahan produk. Terdapat error pada sistem.';
            $type = 'error';
        }
        $this->closeModalProduct();
        $this->dispatch('toast', message: $message, type: $type);
    }

    public function submitDelete()
    {
        try {
            $product = Product::findOrFail($this->id);
            $product->delete();
            $message = 'Berhasil menghapus produk';
            $type = 'success';
        } catch (\Throwable $th) {
            $message = 'Gagal menghapus produk. Terdapat error pada sistem.';
            $type = 'success';
        }
        $this->dispatch('close-modal-delete-product');
        $this->dispatch('toast', message: $message, type: $type);
    }

    public function render()
    {
        $user = Auth::user();
        $subscription = Subscription::select(['plan', 'started_at', 'expired_at', 'status'])
            ->where('tenant_id', $user->tenant_id)
            ->first();
        $products = Product::where('tenant_id', $user->tenant_id)
            ->orderBy('name')
            ->search($this->search)
            ->paginate($this->perPage);
        return view('livewire.pages.product', compact(['products', 'subscription']));
    }
}
