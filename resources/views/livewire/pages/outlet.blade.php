<div x-data="{
    modalAddUpdateOutlet: false,
    modalDeleteOutlet: false,
    modalTitle: ''
}"
    x-on:open-modal-add-outlet.window = "() => { modalTitle = 'Tambah Outlet'; modalAddUpdateOutlet = true}"
    x-on:open-modal-edit-outlet.window = "() => { modalTitle = 'Edit Outlet'; modalAddUpdateOutlet = true}"
    x-on:close-modal-outlet = "modalAddUpdateOutlet = false" x-on:open-modal-delete-outlet = "modalDeleteOutlet = true"
    x-on:close-modal-delete-outlet = "modalDeleteOutlet = false">
    <h3 class="text-lg font-semibold text-gray-800 mb-5">
        Daftar Outlet
    </h3>
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white px-4 pb-3 pt-4 sm:px-6">
        @if (($subscription->isBasic() && $outlets->count() == 0) || $subscription->isPro())
            <button wire:click="openModalOutlet"
                class="flex px-4 py-2 text-sm font-medium text-white transition rounded-lg bg-brand-500 shadow-theme-xs hover:bg-brand-600">
                Tambah Outlet
            </button>
        @else
            <p class="text-error-500 mb-3">Tingkatkan berlangganan anda ke <b>PRO</b> untuk menambah lebih dari satu
                outlet!</p>
        @endif
        <div class="mt-5 flex justify-between items-center">
            <div>
                <div class="flex flex-row-reverse items-center gap-2">
                    <p class="text-gray-600">per halaman</p>
                    <div x-data="{ isOptionSelected: false }" class="relative z-20 bg-transparent">
                        <select wire:model.live="perPage"
                            class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 h-10 appearance-none rounded-lg border border-gray-300 bg-transparent bg-none px-4 py-2.5 pr-11 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden "
                            :class="isOptionSelected && 'text-gray-800 dark:text-white/90'"
                            @change="isOptionSelected = true">
                            <option value="10" class="text-gray-700">
                                10
                            </option>
                            <option value="20" class="text-gray-700">
                                20
                            </option>
                            <option value="50" class="text-gray-700">
                                50
                            </option>
                            <option value="100" class="text-gray-700">
                                100
                            </option>
                        </select>
                        <span
                            class="pointer-events-none absolute top-1/2 right-4 z-30 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                            <svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.79175 7.396L10.0001 12.6043L15.2084 7.396" stroke="" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </div>
                </div>
            </div>
            <div class="relative">
                <span class="absolute top-1/2 left-4 -translate-y-1/2">
                    <svg class="fill-gray-500 dark:fill-gray-400" width="20" height="20" viewBox="0 0 20 20"
                        fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M3.04175 9.37363C3.04175 5.87693 5.87711 3.04199 9.37508 3.04199C12.8731 3.04199 15.7084 5.87693 15.7084 9.37363C15.7084 12.8703 12.8731 15.7053 9.37508 15.7053C5.87711 15.7053 3.04175 12.8703 3.04175 9.37363ZM9.37508 1.54199C5.04902 1.54199 1.54175 5.04817 1.54175 9.37363C1.54175 13.6991 5.04902 17.2053 9.37508 17.2053C11.2674 17.2053 13.003 16.5344 14.357 15.4176L17.177 18.238C17.4699 18.5309 17.9448 18.5309 18.2377 18.238C18.5306 17.9451 18.5306 17.4703 18.2377 17.1774L15.418 14.3573C16.5365 13.0033 17.2084 11.2669 17.2084 9.37363C17.2084 5.04817 13.7011 1.54199 9.37508 1.54199Z"
                            fill="" />
                    </svg>
                </span>
                <input wire:model.live="search" type="text" placeholder="Cari outlet..." id="search-input"
                    class="shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-10 w-full rounded-lg border border-gray-200 bg-transparent py-2.5 pr-14 pl-12 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden xl:w-70" />
            </div>
        </div>
        <div class="w-full overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-gray-100 border-b">
                        <th class="py-3">
                            <div class="flex items-center">
                                <p class="font-medium text-gray-500 text-theme-sm">
                                    #
                                </p>
                            </div>
                        </th>
                        <th class="py-3">
                            <div class="flex items-center">
                                <p class="font-medium text-gray-500 text-theme-sm">
                                    Nama Outlet
                                </p>
                            </div>
                        </th>
                        <th class="py-3">
                            <div class="flex items-center">
                                <p class="font-medium text-gray-500 text-theme-sm">
                                    Alamat
                                </p>
                            </div>
                        </th class="py-3">
                        <th class="py-3">
                            <div class="flex items-center">
                                <p class="font-medium text-gray-500 text-theme-sm">
                                    Telepon
                                </p>
                            </div>
                        </th>
                        <th class="py-3">
                            <div class="flex items-center col-span-2">
                                <p class="font-medium text-gray-500 text-theme-sm">
                                    Aksi
                                </p>
                            </div>
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($outlets as $index => $outlet)
                        <tr>
                            <td class="py-3">
                                <div class="flex items-center">
                                    <p class="text-gray-700 text-theme-sm">
                                        {{ $outlets->firstItem() + $index }}
                                    </p>
                                </div>
                            </td>
                            <td class="py-3">
                                <div class="flex items-center">
                                    <p class="text-gray-700 text-theme-sm">
                                        {{ $outlet->name }}
                                    </p>
                                </div>
                            </td>
                            <td class="py-3">
                                <div class="flex items-center">
                                    <p class="text-gray-700 text-theme-sm">
                                        {{ $outlet->address }}
                                    </p>
                                </div>
                            </td>
                            <td class="py-3">
                                <div class="flex items-center">
                                    <p class="text-gray-700 text-theme-sm">
                                        {{ $outlet->phone ?? '-' }}
                                    </p>
                                </div>
                            </td>
                            <td class="py-3">
                                <div class="flex items-center gap-1">
                                    <!-- Success Badge-->
                                    <button wire:click="openModalOutlet(@js($outlet))"
                                        class="inline-flex items-center justify-center gap-1 rounded-sm bg-success-500 hover:bg-success-600 p-1 text-sm font-medium text-white">
                                        <i class="ph-fill ph-pencil-simple text-lg"></i>
                                    </button>

                                    <!-- Error Badge-->
                                    <button wire:click="openModalDelete('{{ $outlet->id }}', '{{ $outlet->name }}')"
                                        class="inline-flex items-center justify-center gap-1 rounded-sm bg-error-500 hover:bg-error-600 p-1 text-sm font-medium text-white">
                                        <i class="ph-fill ph-trash-simple text-lg"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-sm pt-5">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-5">
            {{ $outlets->links('components.pagination.custom') }}
        </div>
    </div>

    {{-- Modal Add / Edit Outlet --}}
    <div x-show="modalAddUpdateOutlet" x-cloak x-transition.opacity.duration.100ms
        class="fixed flex inset-0 items-start sm:items-center justify-center p-5 overflow-y-auto modal z-99985"
        id="modalAddUpdateOutlet">
        <div x-cloak class="modal-close-btn fixed inset-0 h-full w-full bg-gray-400/30 backdrop-blur-[2px]"></div>
        <div
            class="modal-dialog modal-dialog-scrollable modal-lg no-scrollbar relative flex w-full max-w-lg flex-col overflow-y-auto rounded-3xl bg-white p-6 lg:p-11">
            <!-- close btn -->
            <button x-on:click="closeModalOutlet"
                class="modal-close-btn transition-color absolute right-5 top-5 z-999 flex h-8 w-8 items-center justify-center rounded-full bg-gray-100 text-gray-400 hover:bg-gray-200 hover:text-gray-600  sm:h-11 sm:w-11">
                <svg class="fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M6.04289 16.5418C5.65237 16.9323 5.65237 17.5655 6.04289 17.956C6.43342 18.3465 7.06658 18.3465 7.45711 17.956L11.9987 13.4144L16.5408 17.9565C16.9313 18.347 17.5645 18.347 17.955 17.9565C18.3455 17.566 18.3455 16.9328 17.955 16.5423L13.4129 12.0002L17.955 7.45808C18.3455 7.06756 18.3455 6.43439 17.955 6.04387C17.5645 5.65335 16.9313 5.65335 16.5408 6.04387L11.9987 10.586L7.45711 6.04439C7.06658 5.65386 6.43342 5.65386 6.04289 6.04439C5.65237 6.43491 5.65237 7.06808 6.04289 7.4586L10.5845 12.0002L6.04289 16.5418Z"
                        fill="" />
                </svg>
            </button>

            <div x-on:click.outside="$dispatch('close-modal-outlet')"
                class="flex flex-col px-2 overflow-y-auto modal-content custom-scrollbar">
                <div class="modal-header">
                    <h5 class="mb-2 font-semibold text-gray-800 modal-title text-theme-xl dark:text-white/90 lg:text-2xl"
                        id="modalAddUpdateOutletLabel" x-text="modalTitle">
                    </h5>
                </div>
                <form wire:submit="saveOutlet">
                    <div class="mt-8 modal-body">
                        <div class="flex flex-col gap-3">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Nama Outlet
                                </label>
                                <input wire:model="name" type="text"
                                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800" />
                                @error('name')
                                    <p class="pt-1.5 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Alamat
                                </label>
                                <input wire:model="address" type="text"
                                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800" />
                                @error('address')
                                    <p class="pt-1.5 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-gray-700">
                                    Telepon
                                </label>
                                <input wire:model="phone" type="text"
                                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800" />
                                @error('phone')
                                    <p class="pt-1.5 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 mt-5 modal-footer text- text-gray-500">
                        <button type="button" wire:target="saveOutlet" wire:loading disabled
                            class="disabled inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white transition rounded-lg bg-brand-400 shadow-theme-xs">
                            Loading...
                        </button>
                        <button type="submit" wire:loading.remove
                            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white transition rounded-lg bg-brand-500 shadow-theme-xs hover:bg-brand-600">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Delete Outlet --}}
    <div x-show="modalDeleteOutlet" x-cloak x-transition.opacity.duration.100ms
        class="fixed flex inset-0 items-start sm:items-center justify-center p-5 overflow-y-auto modal z-99985"
        id="modalUbahFoto">
        <div x-cloak class="modal-close-btn fixed inset-0 h-full w-full bg-gray-25/50 backdrop-blur-[2px]"></div>
        <div
            class="modal-dialog modal-dialog-scrollable modal-lg no-scrollbar relative flex w-full max-w-160 flex-col overflow-y-auto rounded-3xl bg-white p-6 lg:p-11 shadow">
            <!-- close btn -->
            <button wire:click="closeModalDelete"
                class="modal-close-btn transition-color absolute right-5 top-5 z-999 flex h-5 w-5 items-center justify-center rounded-full bg-gray-100 text-gray-400 hover:bg-gray-200 hover:text-gray-600  sm:h-11 sm:w-11">
                <svg class="fill-current" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M6.04289 16.5418C5.65237 16.9323 5.65237 17.5655 6.04289 17.956C6.43342 18.3465 7.06658 18.3465 7.45711 17.956L11.9987 13.4144L16.5408 17.9565C16.9313 18.347 17.5645 18.347 17.955 17.9565C18.3455 17.566 18.3455 16.9328 17.955 16.5423L13.4129 12.0002L17.955 7.45808C18.3455 7.06756 18.3455 6.43439 17.955 6.04387C17.5645 5.65335 16.9313 5.65335 16.5408 6.04387L11.9987 10.586L7.45711 6.04439C7.06658 5.65386 6.43342 5.65386 6.04289 6.04439C5.65237 6.43491 5.65237 7.06808 6.04289 7.4586L10.5845 12.0002L6.04289 16.5418Z"
                        fill="" />
                </svg>
            </button>

            <div wire:click.outside="closeModalDelete"
                class="flex flex-col px-2 overflow-y-auto modal-content custom-scrollbar">
                <div class="modal-body mt-5">
                    <p class="text-center font-light">Apakah anda yakin ingin menghapus outlet <span
                            class="font-normal">{{ $name }}</span>? <br />
                        <span class="text-error-600">Semua data terkait outlet ini juga akan dihapus!</span>
                    </p>
                </div>
                <div class="mt-3 flex gap-2 items-center justify-center">
                    <form action="" wire:submit="submitDelete">
                        <button type="submitDe"
                            class="inline-flex items-center gap-2 rounded-lg bg-error-500 px-4 py-2 text-sm font-medium text-white shadow-theme-xs transition hover:bg-error-600">
                            Hapus
                        </button>
                    </form>
                    <button wire:click="closeModalDelete"
                        class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-theme-xs ring-1 ring-inset ring-gray-300 transition hover:bg-gray-50">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
