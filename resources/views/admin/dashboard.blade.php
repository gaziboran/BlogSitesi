<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">
            Admin Paneli
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-white">
                    Hoş geldin admin!
                </div>
            </div>
            <div class="flex justify-center mt-10 gap-6">
                <a href="{{ route('admin.posts.index') }}" class="bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold shadow hover:bg-emerald-700 transition text-lg">Post Yönetimi</a>
                <a href="{{ route('admin.users.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold shadow hover:bg-blue-700 transition text-lg">Kullanıcı Yönetimi</a>
            </div>
        </div>
    </div>
</x-app-layout>
