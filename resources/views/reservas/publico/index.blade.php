<x-app-layout>
    <script>
        window.__PARKINGS__ = @json($parkings);
        window.__USER_ID__  = {{ auth()->id() }};
    </script>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div id="react-reservas-app">
            <div class="flex items-center justify-center min-h-[400px]">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
                <span class="ml-3 text-gray-600">Cargando sistema de reservas...</span>
            </div>
        </div>
    </div>

    @push('scripts')
        @viteReactRefresh
        @vite('resources/js/react/index.jsx')
    @endpush
</x-app-layout>
