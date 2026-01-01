@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-emerald-900 to-gray-900 text-white flex flex-col items-center justify-center py-16">
    <div class="bg-gray-900 border border-gray-800 rounded-xl shadow-lg p-8 max-w-xl w-full flex flex-col items-center">
        <div class="w-32 h-32 rounded-full bg-gray-800 border-4 border-emerald-700 shadow mb-4 overflow-hidden flex items-center justify-center">
            <!-- Fotoğrafını buraya ekleyebilirsin -->
            <img src="/images/profil-fotografi.jpg" alt="Muhammet Gazi Boran" class="object-cover w-full h-full" onerror="this.style.display='none'">
        </div>
        <h1 class="text-2xl font-bold text-emerald-400 mb-2">Muhammet Gazi Boran</h1>
        <p class="text-gray-300 mb-2">Fırat Üniversitesi, Yazılım Mühendisliği 4. sınıf öğrencisi</p>
        <p class="text-gray-400 mb-4">Kripto para tutkunu, yazılım ve teknoloji meraklısı, yenilikçi projeler üretmeyi seven bir geliştiriciyim. Blockchain, web teknolojileri ve yapay zeka alanlarına özel ilgi duyuyorum. Geleceğin dijital dünyasında iz bırakmak için öğrenmeye ve üretmeye devam ediyorum.</p>
        <p class="text-gray-500 italic">“Kod yazmak, geleceği inşa etmektir. Kripto ise özgürlüğün yeni adı.”</p>
    </div>
</div>
@endsection
