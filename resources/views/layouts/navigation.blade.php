<header class="bg-white shadow-md">
    <nav class="container mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
            <a class="text-xl font-bold text-gray-800" href="{{ route('posts.index') }}">Gene6</a>
            <div class="flex items-center">
                <a class="text-gray-800 hover:text-gray-600 px-3" href="{{ route('posts.index') }}">Home</a>
                @guest
                    <a class="text-gray-800 hover:text-gray-600 px-3" href="{{ route('login') }}">Login</a>
                     <a class="text-gray-800 hover:text-gray-600 px-3" href="{{ route('register') }}">Register</a>
                    
                @else
                    <a class="text-gray-800 hover:text-gray-600 px-3" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="text-gray-800 hover:text-gray-600 px-3" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                @endguest
            </div>
        </div>
    </nav>
</header>  