<div>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
                class="block w-full px-4 py-3 text-center bg-red-500 text-white font-semibold rounded-lg shadow-md hover:bg-red-600 focus:outline-none focus:bg-red-600">
            Logout
        </button>
    </form>
</div>