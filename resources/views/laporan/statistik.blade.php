@extends('layouts.kader')

@section('content')

<div class="bg-white p-8 rounded-xl shadow">

    <h2 class="text-2xl font-bold mb-6">
        Statistik Posyandu
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">

        <div class="bg-blue-500 text-white rounded-xl p-5">
            <h5>Balita</h5>
            <h1 class="text-3xl font-bold">{{ $totalAnak }}</h1>
        </div>

        <div class="bg-pink-500 text-white rounded-xl p-5">
            <h5>Ibu Hamil</h5>
            <h1 class="text-3xl font-bold">{{ $totalIbuHamil }}</h1>
        </div>

        <div class="bg-green-500 text-white rounded-xl p-5">
            <h5>Penimbangan</h5>
            <h1 class="text-3xl font-bold">{{ $totalPertumbuhan }}</h1>
        </div>

        <div class="bg-purple-500 text-white rounded-xl p-5">
            <h5>Imunisasi</h5>
            <h1 class="text-3xl font-bold">{{ $totalImunisasi }}</h1>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <div class="bg-white rounded-xl shadow p-5">
            <h3 class="font-bold mb-3">
                Grafik Batang
            </h3>

            <canvas id="barChart"></canvas>
        </div>

        <div class="bg-white rounded-xl shadow p-5">

            <h3 class="font-bold mb-3">
                Diagram Lingkaran
            </h3>

            <canvas id="pieChart"></canvas>

        </div>

    </div>

    <form
        id="pdfForm"
        action="{{ route('laporan.statistik.pdf') }}"
        method="POST"
        class="mt-8 text-end">

        @csrf

        <input
            type="hidden"
            id="barChartImage"
            name="barChart">

        <input
            type="hidden"
            id="pieChartImage"
            name="pieChart">

        <button
            type="submit"
            class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-3 rounded-lg">

            <i class="bi bi-download"></i>

            Unduh PDF

        </button>

    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

window.onload=function(){

const labels=[
'Balita',
'Ibu Hamil',
'Penimbangan',
'Imunisasi'
];

const data=[
{{ $totalAnak }},
{{ $totalIbuHamil }},
{{ $totalPertumbuhan }},
{{ $totalImunisasi }}
];

const barChart=new Chart(
document.getElementById('barChart'),
{
type:'bar',
data:{
labels:labels,
datasets:[{
label:'Jumlah',
data:data,
backgroundColor:[
'#3B82F6',
'#EC4899',
'#10B981',
'#8B5CF6'
]
}]
}
});

const pieChart=new Chart(
document.getElementById('pieChart'),
{
type:'pie',
data:{
labels:labels,
datasets:[{
data:data,
backgroundColor:[
'#3B82F6',
'#EC4899',
'#10B981',
'#8B5CF6'
]
}]
}
});

document.getElementById('pdfForm').addEventListener('submit',function(e){

document.getElementById('barChartImage').value=
barChart.toBase64Image();

document.getElementById('pieChartImage').value=
pieChart.toBase64Image();

});

}

</script>

@endsection