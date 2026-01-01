<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-200 leading-tight">
            {{ __('Kategori Düzenle') }}
        </h2>
    </x-slot>
    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 shadow-sm sm:rounded-lg p-6 mb-6">
                <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="name" class="block font-medium text-sm text-gray-300">Kategori Adı</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white" required>
                        </div>
                        <div>
                            <label for="parent_id" class="block font-medium text-sm text-gray-300">Üst Kategori</label>
                            <select name="parent_id" id="parent_id" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white">
                                <option value="">Yok</option>
                                @foreach ($allCategories as $cat)
                                    <option value="{{ $cat->id }}" @if($cat->id == $category->parent_id) selected @endif>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="description" class="block font-medium text-sm text-gray-300">Açıklama</label>
                            <input type="text" name="description" id="description" value="{{ old('description', $category->description) }}" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white">
                        </div>
                        <div>
                            <label for="image" class="block font-medium text-sm text-gray-300">Kategori Görseli</label>
                            <input type="file" name="image" id="image" accept="image/*" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white">
                            @if($category->image)
                                <img src="{{ asset('storage/'.$category->image) }}" alt="Kategori Görseli" class="mt-2 w-32 h-32 object-cover rounded">
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center justify-end">
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Güncelle</button>
                        <a href="{{ route('admin.categories.index') }}" class="ml-4 px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">Geri Dön</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout> 