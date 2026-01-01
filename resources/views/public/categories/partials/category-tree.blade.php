<li class="ml-{{ $level * 4 }}">
    <div class="flex items-center space-x-2">
        <span class="text-emerald-400 font-semibold">{{ $category->name }}</span>
        @if($category->description)
            <span class="text-xs text-gray-400">({{ $category->description }})</span>
        @endif
    </div>
    @if($category->children && $category->children->count())
        <ul class="space-y-2">
            @foreach($category->children as $child)
                @include('public.categories.partials.category-tree', ['category' => $child, 'level' => $level + 1])
            @endforeach
        </ul>
    @endif
</li> 