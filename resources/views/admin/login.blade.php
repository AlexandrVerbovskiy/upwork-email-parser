@include("layouts.header")
<div class="flex justify-center items-center h-screen">
    <div class="bg-white rounded-lg p-8 shadow-lg w-full max-w-sm mx-auto">
        <form class="w-full max-w-sm mx-auto"
          novalidate="novalidate"
          id="kt_sign_in_form"
          method="POST"
          action="{{ route('admin.login') }}"
          onsubmit="document.querySelector('#kt_sign_in_submit').disabled = true;"
    >

        {{ csrf_field() }}

        <div class="text-center mb-8">
            <h1 class="text-3xl text-gray-900 font-bold mb-2">Sign In</h1>
            <div class="text-gray-500 font-semibold text-sm">Enter your login for quick access</div>
        </div>

        <div class="mb-4">
            <input type="text" {{ old('email') }} placeholder="Email" name="email" autocomplete="off"
                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500"/>
        </div>

        <div class="mb-4">
            <input type="password" placeholder="Password" name="password" autocomplete="off"
                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-blue-500"/>
        </div>

        <div class="mb-4">
            <label class="flex items-center">
                <input class="form-checkbox rounded" type="checkbox" name="remember" value="1"/>
                <span class="ml-2 font-semibold text-gray-700 cursor-pointer">Remember me</span>
            </label>
        </div>

        @if (session('error'))
            <div class="mb-4">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative"
                     role="alert">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        <div class="mb-4">
            <button type="submit" id="kt_sign_in_submit"
                    class="w-full px-4 py-2 bg-blue-500 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:bg-blue-700">
                <span class="indicator-label">Sign In</span>
            </button>
        </div>
    </form>
    </div>
</div>
@include("layouts.footer")
