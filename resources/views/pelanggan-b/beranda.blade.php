<x-layouts.pelanggan-b title="Pesan di Kedai"
                       description="Pesan menu Kedai Kopi Varya langsung dari meja. Pilih menu, atur jumlah, dan bayar dengan QRIS.">
    <span id="beranda" class="block"></span>

    <div data-landing-animations>
        <x-public.ticker :store="$store" />

        <x-pelanggan-a.partials.hero :promos="$promos" :store="$store" />

        <x-pelanggan-a.partials.tentang :store="$store" />

        <x-pelanggan-b.menu-section :menus="$menus" :preview-limit="4" />

        <div class="pb-4">
            <x-pelanggan-a.partials.lokasi :store="$store" :hours="$hours" />
        </div>
    </div>
</x-layouts.pelanggan-b>
