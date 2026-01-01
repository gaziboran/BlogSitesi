@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-8 text-white">Kripto Kategorileri</h1>
    <div class="bg-gray-900 rounded-xl shadow-lg p-6">
        <ul class="space-y-2">
            @foreach($categories as $category)
                @include('public.categories.partials.category-hover-tree', ['category' => $category, 'level' => 0])
            @endforeach
        </ul>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Alt kategori açılır menü için toggle (mobilde de çalışır)
document.querySelectorAll('.category-has-children').forEach(function(el) {
    el.addEventListener('mouseenter', function() {
        this.querySelector('.category-children').classList.remove('hidden');
    });
    el.addEventListener('mouseleave', function() {
        this.querySelector('.category-children').classList.add('hidden');
    });
});
</script>
@endpush 