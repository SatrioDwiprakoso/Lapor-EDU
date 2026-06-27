<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Peta Kota Bogor') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6 border border-[#E7EFDA]">
                <p class="text-gray-700 mb-4">
                    Jelajahi lokasi strategis di Kota Bogor melalui peta interaktif berikut.
                </p>
                <div class="rounded-lg overflow-hidden border border-gray-200">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.304303882348!2d106.80138887511614!3d-6.59711799343023!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c5d5f1e5e5e5%3A0x5e5e5e5e5e5e5e5e!2sKota%20Bogor!5e0!3m2!1sid!2sid!4v1705150000000!5m2!1sid!2sid" 
                        width="100%" 
                        height="600" 
                        style="border:0; border-radius: 0.5rem;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>