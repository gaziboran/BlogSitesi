<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-200 leading-tight">
            {{ __('Kategoriler') }}
        </h2>
    </x-slot>
    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 shadow-sm sm:rounded-lg p-6 mb-6">
                @if (session('success'))
                    <div class="bg-green-700 border border-green-400 text-white px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
                <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4" enctype="multipart/form-data">
        @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="name" class="block font-medium text-sm text-gray-300">Kategori Adı</label>
                            <input type="text" name="name" id="name" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white" required>
                        </div>
                        <div>
                            <label for="parent_id" class="block font-medium text-sm text-gray-300">Üst Kategori</label>
                            <select name="parent_id" id="parent_id" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white">
                                <option value="">Yok</option>
                                @php
                                function renderCategoryOptions($categories, $prefix = '') {
                                    foreach ($categories as $cat) {
                                        echo '<option value="'.$cat->id.'">'.$prefix.$cat->name.'</option>';
                                        if ($cat->children && $cat->children->count()) {
                                            renderCategoryOptions($cat->children, $prefix.'— ');
                                        }
                                    }
                                }
                                renderCategoryOptions($allCategories);
                                @endphp
                            </select>
                        </div>
                        <div>
                            <label for="description" class="block font-medium text-sm text-gray-300">Açıklama</label>
                            <input type="text" name="description" id="description" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white">
                        </div>
                        <div>
                            <label for="image" class="block font-medium text-sm text-gray-300">Kategori Görseli</label>
                            <input type="file" name="image" id="image" accept="image/*" class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white">
                        </div>
                    </div>
                    <div class="flex items-center justify-end">
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Ekle</button>
        </div>
    </form>
            </div>
            <div class="bg-gray-800 shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg text-gray-200 mb-4">Kategori Ağacı</h3>
                <ul class="space-y-2">
                    @foreach ($categories as $category)
                        <li class="flex items-center space-x-4 bg-gray-700 rounded p-2">
                            @if($category->image)
                                <img src="{{ asset('storage/'.$category->image) }}" alt="Kategori Görseli" class="w-10 h-10 object-cover rounded">
                            @endif
                            <span class="text-gray-200">{{ $category->name }}</span>
                            <a href="{{ route('admin.categories.edit', $category) }}" class="ml-auto px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">Düzenle</a>
                            <a href="{{ route('categories.addContent', $category) }}" class="ml-2 px-2 py-1 bg-emerald-600 text-white rounded hover:bg-emerald-700">İçerik Ekle</a>
                        </li>
                        @include('admin.categories.partials.category-tree', ['category' => $category, 'level' => 0])
            @endforeach
                </ul>
            </div>
        </div>
</div>
</x-app-layout> 