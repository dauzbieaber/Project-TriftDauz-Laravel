<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}">
                    <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                </a>
                <a href="{{ route('dashboard') }}" class="text-sm text-gray-700 hover:text-gray-900">Beranda</a>
                <a href="{{ route('profile.edit') }}" class="text-sm text-gray-700 hover:text-gray-900">Profil</a>
            </div>

            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-500">{{ Auth::user()->name }}</span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-red-600 hover:text-red-800">Logout</button>
                </form>
            </div>

        </div>
    </div>
</nav>