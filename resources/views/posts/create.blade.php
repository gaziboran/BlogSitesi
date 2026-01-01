@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto py-10">
    <h1 class="text-2xl font-bold mb-6">Yeni Yazı Ekle</h1>
    @php
        $categories = \App\Models\Category::with('children')->whereNull('parent_id')->get();
        function renderCategoryOptions($categories, $prefix = '') {
            foreach ($categories as $cat) {
                echo '<option value="'.$cat->id.'">'.$prefix.$cat->name.'</option>';
                if ($cat->children && $cat->children->count()) {
                    renderCategoryOptions($cat->children, $prefix.'— ');
                }
            }
        }
    @endphp
    <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <div>
            <label for="title" class="block text-sm font-medium text-gray-700">Başlık</label>
            <input id="title" name="title" type="text" required class="mt-1 block w-full rounded-md border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 text-gray-900">
        </div>
        <div>
            <label for="content" class="block text-sm font-medium text-gray-700">İçerik</label>
            <textarea id="content" name="content" rows="6" required class="mt-1 block w-full rounded-md border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 text-gray-900"></textarea>
        </div>
        <div>
            <label for="image" class="block text-sm font-medium text-gray-700">Fotoğraf (isteğe bağlı)</label>
            <input id="image" name="image" type="file" accept="image/*" class="mt-1 block w-full rounded-md border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 text-gray-900">
        </div>
        <div>
            <label for="category_id" class="block text-sm font-medium text-gray-700">Kategori</label>
            <select id="category_id" name="category_id" required class="mt-1 block w-full rounded-md border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 text-gray-900">
                <option value="">Kategori Seçiniz</option>
                @php renderCategoryOptions($categories); @endphp
            </select>
        </div>
        <button type="submit" class="w-full bg-emerald-600 text-white font-semibold py-2 px-4 rounded hover:bg-emerald-700 transition">Gönder</button>
    </form>
</div>
@endsection 