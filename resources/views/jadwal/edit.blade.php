@extends('layouts.kader')

@section('content')

<div class="p-6 flex justify-center">

    <div class="bg-white p-8 rounded-2xl shadow w-full max-w-lg">

        <h2 class="text-xl font-semibold mb-6 text-center">
            Edit Jadwal Imunisasi
        </h2>

        <form action="/jadwal/{{ $jadwal->id }}" method="POST">
            @csrf
            @method('PUT')

            <!-- ANAK -->
            <div class="mb-4">
                <label class="block mb-1 text-sm">Anak</label>
                <select name="anak_id" class="w-full border rounded-lg p-2">
                    @foreach($anak as $a)
                        <option value="{{ $a->id }}"
                            {{ $jadwal->anak_id == $a->id ? 'selected' : '' }}>
                            {{ $a->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- JENIS IMUNISASI -->
            <div class="mb-4">

                <label class="block mb-1 text-sm">
                    Jenis Imunisasi
                </label>

                <select
                    name="jenis_imunisasi"
                    id="jenis_imunisasi"
                    class="w-full border rounded-lg p-2">

                    <option value="">-- Pilih Imunisasi --</option>

                    <option value="HB0">HB0</option>
                    <option value="BCG">BCG</option>

                    <option value="Polio Tetes 1">Polio Tetes 1</option>
                    <option value="Polio Tetes 2">Polio Tetes 2</option>
                    <option value="Polio Tetes 3">Polio Tetes 3</option>
                    <option value="Polio Tetes 4">Polio Tetes 4</option>

                    <option value="Polio Suntik (IPV) 1">Polio Suntik (IPV) 1</option>
                    <option value="Polio Suntik (IPV) 2">Polio Suntik (IPV) 2</option>

                    <option value="DPT-HB-Hib 1">DPT-HB-Hib 1</option>
                    <option value="DPT-HB-Hib 2">DPT-HB-Hib 2</option>
                    <option value="DPT-HB-Hib 3">DPT-HB-Hib 3</option>
                    <option value="DPT-HB-Hib Lanjutan">DPT-HB-Hib Lanjutan</option>

                    <option value="PCV 1">PCV 1</option>
                    <option value="PCV 2">PCV 2</option>
                    <option value="PCV 3">PCV 3</option>

                    <option value="Rotavirus 1">Rotavirus 1</option>
                    <option value="Rotavirus 2">Rotavirus 2</option>
                    <option value="Rotavirus 3">Rotavirus 3</option>

                    <option value="Campak Rubela 1">Campak Rubela 1</option>
                    <option value="Campak Rubela 2">Campak Rubela 2</option>

                    <option value="Japanese Encephalitis (JE)">
                        Japanese Encephalitis (JE)
                    </option>

                    <option value="lainnya">Lainnya</option>

                </select>

            </div>
            <div id="imunisasi_lain_box" class="hidden mb-4">

                <label class="block mb-1 text-sm">
                    Jenis Imunisasi Lain
                </label>

                <input
                    type="text"
                    name="jenis_imunisasi_lain"
                    class="w-full border rounded-lg p-2">

                @error('jenis_imunisasi_lain')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>
            <!-- TANGGAL -->
            <div class="mb-6">
                <label class="block mb-1 text-sm">Tanggal</label>
                <input type="date" name="tanggal"
                       value="{{ $jadwal->tanggal }}"
                       class="w-full border rounded-lg p-2">
            </div>

            <!-- BUTTON -->
            <div class="flex justify-between">

                <a href="/jadwal"
                   class="px-4 py-2 bg-gray-100 rounded-lg">
                    Kembali
                </a>

                <button type="submit"
                        class="px-4 py-2 bg-blue-500 text-white rounded-lg">
                    Update
                </button>

            </div>

        </form>

    </div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function(){

    const select = document.getElementById('jenis_imunisasi');
    const box = document.getElementById('imunisasi_lain_box');

    select.addEventListener('change', function(){

        if(this.value === 'lainnya'){
            box.classList.remove('hidden');
        }else{
            box.classList.add('hidden');
        }

    });

});

</script>       
@endsection