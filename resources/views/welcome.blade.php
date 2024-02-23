@include("layouts.header")
@if (Auth::check())
    <div class="fixed top-0 left-0 w-full h-full flex items-center justify-center bg-gray-100 bg-opacity-50">
        @if (Auth::user()->role == "admin")
            <div class="bg-white rounded-lg p-8 shadow-lg flex flex-col justify-between"
                 style="width: 90%; max-width: 800px; height: 320px;">
                <p class="text-3xl text-gray-800 mb-6">
                    <span class="font-semibold">Mail scrapper</span>
                </p>


                <p class="text-xl text-gray-800 mb-6">
                    Hello, <span class="font-semibold">{{ Auth::user()->email }}</span>!<br/>
                    Manage the emails that the bot will scrape!
                </p>

                <a href="{{ route('admin.scrapping-email') }}"
                   class="block w-full px-4 py-3 text-center bg-blue-500 text-white font-semibold rounded-lg shadow-md hover:bg-blue-600 focus:outline-none focus:bg-blue-600 mb-4">
                    Manage Email List
                </a>

                @include("layouts.logout")
            </div>
        @else
            <div class="bg-white rounded-lg p-8 shadow-lg flex flex-col justify-between"
                 style="width: 90%; max-width: 800px; height: 300px;">
                <p class="text-3xl text-gray-800 mb-12">
                    <span class="font-semibold">Mail scrapper</span>
                </p>


                <p class="text-xl text-gray-800 mb-6">
                    Hello, <span class="font-semibold">{{ Auth::user()->email }}</span>!<br/>
                    We will scrap the letters that come to your mail. Thank you!
                </p>

                @include("layouts.logout")
            </div>
        @endif;

    </div>
@else
    <div class="flex justify-center items-center h-screen">
        <div class="w-full max-w-sm px-4 py-8 bg-white rounded-lg shadow-lg text-center">
            <h2 class="text-2xl font-semibold text-gray-800 mb-2">Welcome to Our Website!</h2>
            <p class="text-gray-600 @if(session('error')) mb-4 @else mb-12 @endif">Sign in so the bot can read your
                messages</p>

            @include("layouts.error")

            <a href="{{ route('google.login') }}"
               class="block w-full px-4 py-3 bg-red-500 text-white font-semibold rounded-lg shadow-md hover:bg-red-700 focus:outline-none focus:bg-red-700">
                Sign In with Google
            </a>
        </div>
    </div>
@endif
@include("layouts.footer")
