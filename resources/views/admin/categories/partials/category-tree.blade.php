<li class="ml-{{ $level * 4 }}">
    <div class="flex items-center space-x-2">
        <span class="text-gray-100">{{ $category->name }}</span>
        @if($category->description)
            <span class="text-xs text-gray-400">({{ $category->description }})</span>
        @endif
        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Silmek istediğine emin misin?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-400 hover:text-red-600 text-xs">Sil</button>
        </form>
    </div>
    @if($category->children && $category->children->count())
        <ul class="space-y-2">
            @foreach($category->children as $child)
                @include('admin.categories.partials.category-tree', ['category' => $child, 'level' => $level + 1])
            @endforeach
        </ul>
    @endif
</li> 