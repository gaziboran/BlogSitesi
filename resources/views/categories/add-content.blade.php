<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-200 leading-tight">
            {{ $category->name }} - İçerik Ekle
        </h2>
    </x-slot>
    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 shadow-sm sm:rounded-lg p-6 mb-6">
                <form action="{{ route('categories.storeContent', $category) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <div>
                        <label for="title" class="block font-medium text-sm text-gray-300">Başlık</label>
                        <input type="text" name="title" id="title" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white" required>
                    </div>
                    <div>
                        <label for="content" class="block font-medium text-sm text-gray-300">İçerik</label>
                        <textarea name="content" id="content" rows="6" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white" required></textarea>
                    </div>
                    <div>
                        <label for="image" class="block font-medium text-sm text-gray-300">Görsel (isteğe bağlı)</label>
                        <input type="file" name="image" id="image" accept="image/*" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white">
                    </div>
                    <div class="flex items-center justify-end">
                        <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700">Kaydet</button>
                        <a href="{{ route('categories.show', $category) }}" class="ml-4 px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">Geri Dön</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout> 