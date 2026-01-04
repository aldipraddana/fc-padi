@extends('layouts.dblayouts')

@section('title', 'Data Aturan')

@section('content')
    {{-- alert success --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Success!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
            <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                <svg class="fill-current h-6 w-6 text-green-500" role="button" onclick="this.parentElement.parentElement.style.display='none';" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Close</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.03a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/></svg>
            </span>
        </div>
    @endif
    {{-- alert error --}}
    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Error!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
            <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                <svg class="fill-current h-6 w-6 text-red-500" role="button" onclick="this.parentElement.parentElement.style.display='none';" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Close</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.03a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/></svg>
            </span>
        </div>
    @endif
    <div class="card h-full">
        <div class="card-header flex items-center justify-between p-4 bg-gray-100">
            <h5 class="font-semibold text-lg">Data Aturan</h5>
            @include('components.Admin.button.AddModal')
        </div>
        <div class="card-body">
            
                @include('components.Admin.Aturan.ModalAdd')
                @foreach ($rules as $data)
                    @include('components.Admin.Aturan.ModalEdit',  ['data' => $data])
                @endforeach                
            
            <div class="relative overflow-x-auto">
                <!-- table -->
                <table class="text-center w-full whitespace-nowrap text-sm">
                    <thead class="text-gray-700 bg-gray-100">
                        <tr class="font-semibold text-gray-600">
                            <th scope="col" class="p-1">No</th>
                            <th scope="col" class="p-2">Penyakit</th>
                            <th scope="col" class="p-2">Gejala</th>
                            <th scope="col" class="p-4">Tanggal Dibuat/DiUbah</th>
                            <th scope="col" class="p-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rules as $data)
                        <tr class="overflow-hidden border-b border-gray-300">
                            <td class="p-4 font-semibold text-gray-600 ">
                                {{ ($rules->currentPage() - 1) * $rules->perPage() + $loop->iteration }}
                            </td>
                            <td class="p-4">
                                @foreach ($dataPenyakit as $penyakit)
                                    @if ($data->KdPenyakit == $penyakit->id)
                                        <span>{{$penyakit->NamaPenyakit}}</span>
                                    @endif
                                @endforeach
                            </td>
                            <td class="p-4">
                                @foreach ($dataGejala as $gejala)
                                    @if ($data->KdGejala == $gejala->id)
                                        <span>{{$gejala->name}}</span>
                                    @endif
                                @endforeach
                            </td>                           
                            <td class="p-2">
                                <span class="font-semibold text-base text-gray-600">
                                    {{ \Carbon\Carbon::parse($data->updated_at)->format('D M Y') }}
                                </span> 
                            </td>
                            <td class="p-4">
                                <div class="flex gap-2 flex-auto justify-center">
                                    @include('components.Admin.button.EditModal', ['data' => $data])
                                    @include('components.Admin.Aturan.DeleteAturan', ['data' => $data])
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Data Kosong</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="flex justify-between mt-3">
                @if ($rules->onFirstPage())
                    <span class="material-symbols-outlined text-gray-600">
                        arrow_back
                    </span>
                @else
                    <a href="{{ $rules->previousPageUrl() }}">
                        <button>
                            <span class="material-symbols-outlined">
                                arrow_back
                            </span>
                        </button>
                    </a>
                @endif
                @if ($rules->hasMorePages())
                    <a href="{{ $rules->nextPageUrl() }}">
                        <button>
                            <span class="material-symbols-outlined">
                                arrow_forward
                            </span>
                        </button>
                    </a>
                @else
                    <span class="material-symbols-outlined text-gray-600">
                        arrow_forward
                    </span>
                @endif
            </div>									
        </div>
    </div>
@endsection
