@if($showAddKriteria)

<div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">

    <div class="bg-white p-6 rounded-2xl w-full max-w-md">

        <h2 class="text-xl font-bold mb-4">
            Tambah Kriteria
        </h2>

        <form wire:submit.prevent="saveKriteria">

            <div class="mb-4">
                <label>Nama Kriteria</label>

                <input
                    type="text"
                    wire:model="nama_kriteria"
                    class="w-full border rounded-xl px-3 py-2">
            </div>

            <div class="mb-4">
                <label>Bobot</label>

                <input
                    type="number"
                    wire:model="bobot"
                    class="w-full border rounded-xl px-3 py-2">
            </div>

            <div class="flex justify-end gap-2">

                <button
                    type="button"
                    wire:click="closeAddKriteria"
                    class="bg-gray-300 px-4 py-2 rounded-xl">

                    Batal
                </button>

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-xl">

                    Simpan
                </button>

            </div>

        </form>

    </div>

</div>

@endif