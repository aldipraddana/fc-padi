<div id="ModalControlEdit{{$data->id}}" class="relative z-10 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
      <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
          <h3 class="text-center p-5 font-bold">Edit Data Gejala</h3>
          <form action="{{ route('edit-gejala', $data->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
              <div class="row">
                <div class="w-full">
                  <div class="mt-3 text-center sm:text-left">
                    <div class="mb-2">
                      <label for="nama-gejala{{$data->id}}" class="block text-sm font-semibold mb-2 text-gray-600">Nama Gejala</label>
                      <input
                        name="name"
                        type="text"
                        id="nama-gejala{{$data->id}}"
                        class="py-3 px-4 block w-full border-gray-200 rounded-md text-sm focus:border-blue-600 focus:ring-0"
                        placeholder="Masukkan nama gejala"
                        value="{{ $data->name }}"
                        aria-describedby="nama-gejala-helper-text"
                      >
                    </div>
                    <div class="mb-2">
                        <label for="kategori-gejala" class="block text-sm font-semibold mb-2 text-gray-600">
                            Kategori
                        </label>
                        <select
                            name="jenis_gejala"
                            id="kategori-gejala"
                            class="py-3 px-4 block w-full border-gray-200 rounded-md text-sm focus:border-blue-600 focus:ring-0"
                            required
                        >
                            <option value="" disabled selected>Pilih kategori</option>
                            <option value="Serangga" {{  $data->jenis_gejala == 'Serangga' ? 'selected' : '' }}>Serangga</option>
                            <option value="Daun" {{  $data->jenis_gejala == 'Daun' ? 'selected' : '' }}>Daun</option>
                            <option value="Batang" {{  $data->jenis_gejala == 'Batang' ? 'selected' : '' }}>Batang</option>
                            <option value="Pelepah" {{  $data->jenis_gejala == 'Pelepah' ? 'selected' : '' }}>Pelepah</option>
                            <option value="Akar" {{  $data->jenis_gejala == 'Akar' ? 'selected' : '' }}>Akar</option>
                            <option value="Malai" {{  $data->jenis_gejala == 'Malai' ? 'selected' : '' }}>Malai</option>
                            <option value="Gabah" {{  $data->jenis_gejala == 'Gabah' ? 'selected' : '' }}>Gabah</option>
                            <option value="Kecambah" {{  $data->jenis_gejala == 'Kecambah' ? 'selected' : '' }}>Kecambah</option>
                            <option value="Tanaman" {{  $data->jenis_gejala == 'Tanaman' ? 'selected' : '' }}>Tanaman</option>
                        </select>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
              <button type="submit" class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">Update Gejala</button>
              <button id="BtnCloseEdit{{$data->id}}" type="button" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Cancel</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  