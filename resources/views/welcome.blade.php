@include("layouts.header")
@if (Auth::check())
    <div class="fixed top-0 left-0 w-full h-full flex items-center justify-center bg-gray-100 bg-opacity-50">
        <div class="bg-white rounded-lg p-8 shadow-lg flex flex-col justify-between"
             style="width: 90%; max-width: 800px; height: 90%; max-height: 600px;">
            <p class="text-xl text-gray-800 mb-6">Hello, <span class="font-semibold">{{ Auth::user()->email }}</span>
            </p>

            <div>
                @if (Auth::user()->role == "admin")
                    <a href="{{ route('admin.scrapping-email') }}"
                       class="block w-full px-4 py-3 text-center bg-blue-500 text-white font-semibold rounded-lg shadow-md hover:bg-blue-600 focus:outline-none focus:bg-blue-600 mb-4">
                        Manage Email List
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="block w-full px-4 py-3 text-center bg-red-500 text-white font-semibold rounded-lg shadow-md hover:bg-red-600 focus:outline-none focus:bg-red-600">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
@else
    <div class="flex justify-center items-center h-screen">
        <div class="w-full max-w-sm px-4 py-8 bg-white rounded-lg shadow-lg text-center">
            <h2 class="text-2xl font-semibold text-gray-800 mb-2">Welcome to Our Website!</h2>
            <p class="text-gray-600 mb-12">Sign in so the bot can read your messages</p>

            @include("layouts.error")

            <a href="{{ route('google.login') }}"
               class="block w-full px-4 py-3 bg-red-500 text-white font-semibold rounded-lg shadow-md hover:bg-red-700 focus:outline-none focus:bg-red-700">
                Sign In with Google
            </a>
        </div>
    </div>
@endif
@include("layouts.footer")
