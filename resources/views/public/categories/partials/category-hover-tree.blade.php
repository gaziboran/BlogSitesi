<li class="relative group {{ $category->children && $category->children->count() ? 'category-has-children' : '' }} ml-{{ $level * 4 }}">
    <a href="{{ route('categories.show', $category->slug) }}" class="inline-block text-emerald-400 font-semibold px-2 py-1 rounded hover:bg-emerald-800 transition">
        {{ $category->name }}
    </a>
    @if($category->description)
        <span class="text-xs text-gray-400">({{ $category->description }})</span>
    @endif
    @if($category->children && $category->children->count())
        <ul class="category-children hidden absolute left-0 top-full min-w-[200px] bg-gray-800 rounded-lg shadow-lg p-2 z-10 group-hover:block">
            @foreach($category->children as $child)
                @include('public.categories.partials.category-hover-tree', ['category' => $child, 'level' => 0])
            @endforeach
        </ul>
    @endif
</li> 