<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <div class="mr-4">
                    <svg class="w-10 h-10 animate-waving-flag" viewBox="0 0 60 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="60" height="40" rx="6" fill="#E30A17"/>
                        <circle cx="23" cy="20" r="9" fill="white"/>
                        <circle cx="25.5" cy="20" r="7" fill="#E30A17"/>
                        <circle cx="29" cy="20" r="3" fill="white"/>
                    </svg>
                </div>
                <nav class="flex space-x-4">
                    <a href="/" class="text-gray-900 hover:text-emerald-600">Anasayfa</a>
                    <div class="relative group">
                        <a href="{{ route('categories.public') }}" class="text-gray-900 hover:text-emerald-600">Kategoriler</a>
                        <div class="hidden group-hover:block absolute left-0 top-full min-w-[220px] bg-gray-900 rounded-lg shadow-lg p-3 z-50">
                            <ul class="space-y-1">
                                @php($navCategories = \App\Models\Category::with('children')->whereNull('parent_id')->get())
                                @foreach($navCategories as $cat)
                                    <li class="relative group/nav">
                                        <a href="{{ route('categories.show', $cat->slug) }}" class="block text-emerald-400 font-semibold px-2 py-1 rounded hover:bg-emerald-800 transition">{{ $cat->name }}</a>
                                        @if($cat->children && $cat->children->count())
                                            <ul class="hidden group-hover/nav:block bg-gray-800 rounded-lg shadow-lg p-2 mt-1 absolute left-0 top-full min-w-[200px] z-50">
                                                @foreach($cat->children as $child)
                                                    <li><a href="{{ route('categories.show', $child->slug) }}" class="block text-emerald-300 px-2 py-1 rounded hover:bg-emerald-900 transition">{{ $child->name }}</a></li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                </div>
                </div>
                    <a href="{{ url('/cryptos') }}" class="text-gray-900 hover:text-emerald-600">Kripto Paralar</a>
                    @auth
                        <a href="{{ route('profile.edit') }}" class="text-gray-900 hover:text-emerald-600">Hesap</a>
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.categories.index') }}" class="text-indigo-600 hover:text-indigo-800 font-semibold">Kategori Yönetimi</a>
                            <a href="{{ route('admin.users.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold">Kullanıcı Yönetimi</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="text-gray-900 hover:text-emerald-600">Hesap</a>
                    @endauth
                    <a href="{{ url('/hakkimda') }}" class="text-gray-900 hover:text-emerald-600 font-semibold">Hakkımda</a>
                </nav>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>
                                {{ Auth::check() && Auth::user() ? Auth::user()->name : 'Misafir' }}
                            </div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @if(Auth::check() && Auth::user())
                        <x-dropdown-link :href="route('profile.edit')">
                                Profil
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                    Çıkış Yap
                                </x-dropdown-link>
                            </form>
                        @else
                            <x-dropdown-link :href="route('login')">
                                Giriş Yap
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('register')">
                                Kayıt Ol
                            </x-dropdown-link>
                        @endif
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">
                    {{ Auth::check() && Auth::user() ? Auth::user()->name : 'Misafir' }}
                </div>
                <div class="font-medium text-sm text-gray-500">
                    {{ Auth::check() && Auth::user() ? Auth::user()->email : '' }}
                </div>
            </div>

            <div class="mt-3 space-y-1">
                @if(Auth::check() && Auth::user())
                <x-responsive-nav-link :href="route('profile.edit')">
                        Profil
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                            Çıkış Yap
                        </x-responsive-nav-link>
                    </form>
                @else
                    <x-responsive-nav-link :href="route('login')">
                        Giriş Yap
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('register')">
                        Kayıt Ol
                    </x-responsive-nav-link>
                @endif
            </div>
        </div>
    </div>
</nav>

@push('styles')
<style>
@keyframes waving {
  0% { transform: rotateZ(0deg) scaleY(1); }
  20% { transform: rotateZ(-2deg) scaleY(1.04); }
  40% { transform: rotateZ(2deg) scaleY(0.98); }
  60% { transform: rotateZ(-1deg) scaleY(1.02); }
  80% { transform: rotateZ(1deg) scaleY(0.99); }
  100% { transform: rotateZ(0deg) scaleY(1); }
}
.animate-waving-flag {
  animation: waving 2.5s infinite ease-in-out;
  transform-origin: left center;
}
nav.flex.space-x-4 > a, nav.flex.space-x-4 > div > a {
  padding: 0.5rem 1.1rem;
  border-radius: 0.5rem;
  font-weight: 500;
  color: #222;
  transition: background 0.2s, color 0.2s;
}
nav.flex.space-x-4 > a:hover, nav.flex.space-x-4 > div > a:hover {
  background: #10b98122;
  color: #10b981;
}
.group:hover > .group-hover\:block {
  display: block !important;
}
.group-hover\:block {
  display: none;
}
/* Kategori dropdown */
.group .group-hover\:block {
  min-width: 220px;
  background: #181f2a;
  border-radius: 0.75rem;
  box-shadow: 0 8px 32px #0004;
  padding: 0.75rem 0.5rem;
  margin-top: 0.5rem;
  animation: fadeInMenu 0.25s;
}
@keyframes fadeInMenu {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}
.group/nav > a {
  color: #10b981;
  background: transparent;
  font-weight: 600;
  border-radius: 0.4rem;
  padding: 0.35rem 0.9rem;
  transition: background 0.2s, color 0.2s;
}
.group/nav > a:hover {
  background: #10b98133;
  color: #fff;
}
.group-hover\/nav\:block {
  display: none;
}
.group\/nav:hover > .group-hover\/nav\:block {
  display: block !important;
}
.bg-gray-900, .bg-gray-800 {
  background: #181f2a !important;
}
</style>
@endpush
