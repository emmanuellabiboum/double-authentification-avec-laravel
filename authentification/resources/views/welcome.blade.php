<header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6 not-has-[nav]:hidden mx-auto">

    @if (Route::has('login'))
        <nav class="flex items-center justify-end gap-3">

            @auth

                <a href="{{ url('/dashboard') }}"
                    class="inline-block px-4 py-1.5 text-sm leading-normal
                           text-gray-700 dark:text-gray-200
                           border border-gray-300 dark:border-gray-600
                           rounded-md shadow-sm
                           hover:bg-gray-100 dark:hover:bg-gray-700
                           transition duration-150">
                    Dashboard
                </a>

                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit"
                        class="inline-block px-4 py-1.5 text-sm leading-normal
                               text-gray-700 dark:text-gray-200
                               border border-gray-300 dark:border-gray-600
                               rounded-md shadow-sm
                               hover:bg-gray-100 dark:hover:bg-gray-700
                               transition duration-150">
                        Log out
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                    class="inline-block px-4 py-1.5 text-sm leading-normal
                           text-gray-700 dark:text-gray-200
                           hover:text-indigo-600 dark:hover:text-indigo-400
                           transition duration-150">
                    Log in
                </a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                        class="inline-block px-4 py-1.5 text-sm leading-normal
                               bg-indigo-600 text-white
                               rounded-md shadow-md
                               hover:bg-indigo-700
                               focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                               transition duration-150">
                        Register
                    </a>
                @endif
            @endauth
        </nav>
    @endif
</header>
