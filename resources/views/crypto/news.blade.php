@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-8 text-white">Kripto Haberler (Cointelegraph RSS)</h1>
    <div class="bg-gray-900 rounded-xl shadow-lg p-6">
        @foreach($items as $item)
            <div class="mb-8 border-b border-gray-700 pb-4">
                <a href="{{ $item->get_link() }}" target="_blank" class="text-emerald-400 text-lg font-semibold hover:underline">
                    {{ $item->get_title() }}
                </a>
                <div class="text-gray-400 text-xs mb-2">{{ $item->get_date('d.m.Y H:i') }}</div>
                <div class="text-gray-200 text-sm">{{ $item->get_content() }}</div>
            </div>
        @endforeach
    </div>
</div>
@endsection 