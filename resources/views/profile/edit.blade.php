@extends(
    auth()->user()->role === 'kader'
        ? 'layouts.kader'
        : 'layouts.ortu'
)

@section('title', 'Profil Saya')

@section('content')

<div class="max-w-5xl mx-auto">

    <!-- HEADER -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">
            Profil Saya
        </h1>

        <p class="text-gray-500 mt-1">
            Kelola informasi profil dan keamanan akun Anda.
        </p>
    </div>

    <!-- INFORMASI PROFIL -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mb-6">

        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl
                        flex items-center justify-center">
                <i class="bi bi-person text-xl"></i>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-800">
                    Informasi Profil
                </h2>

                <p class="text-sm text-gray-500">
                    Perbarui nama dan alamat email akun Anda.
                </p>
            </div>
        </div>

        <div class="max-w-xl">
            @include('profile.partials.update-profile-information-form')
        </div>

    </div>

    <!-- GANTI PASSWORD -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">

        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl
                        flex items-center justify-center">
                <i class="bi bi-shield-lock text-xl"></i>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-gray-800">
                    Ganti Password
                </h2>

                <p class="text-sm text-gray-500">
                    Gunakan password yang kuat untuk menjaga keamanan akun.
                </p>
            </div>
        </div>

        <div class="max-w-xl">
            @include('profile.partials.update-password-form')
        </div>

    </div>

</div>

@endsection