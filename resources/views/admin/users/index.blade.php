@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-10">
    <h1 class="text-2xl font-bold mb-6 text-white">Kullanıcılar</h1>
    <table class="min-w-full rounded shadow overflow-hidden">
        <thead class="bg-gray-800 text-white">
            <tr>
                <th class="px-4 py-2 font-semibold">Ad</th>
                <th class="px-4 py-2 font-semibold">E-posta</th>
                <th class="px-4 py-2 font-semibold text-center">Yazı</th>
                <th class="px-4 py-2 font-semibold text-center">Yorum</th>
                <th class="px-4 py-2 font-semibold text-center">Beğeni</th>
                <th class="px-4 py-2 font-semibold text-center">İşlem</th>
            </tr>
        </thead>
        <tbody class="bg-gray-900 divide-y divide-gray-800 text-gray-100">
            @foreach($users as $user)
                <tr class="hover:bg-gray-700 transition">
                    <td class="px-4 py-2">{{ $user->name }}</td>
                    <td class="px-4 py-2">{{ $user->email }}</td>
                    <td class="px-4 py-2 text-center">{{ $user->posts_count }}</td>
                    <td class="px-4 py-2 text-center">{{ $user->comments_count }}</td>
                    <td class="px-4 py-2 text-center">{{ $user->likes_count }}</td>
                    <td class="px-4 py-2 text-center">
                        <a href="{{ route('admin.users.show', $user) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded font-semibold transition">Detay</a>
                        @if(!$user->is_admin)
                        <form action="{{ route('admin.users.makeAdmin', $user) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-semibold transition ml-2" onclick="return confirm('Bu kullanıcıyı admin yapmak istediğinize emin misiniz?')">Admin Yap</button>
                        </form>
                        @else
                        <form action="{{ route('admin.users.removeAdmin', $user) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded font-semibold transition ml-2" onclick="return confirm('Bu kullanıcının adminliğini kaldırmak istediğinize emin misiniz?')">Adminliği Kaldır</button>
                        </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection 