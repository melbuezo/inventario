<x-filament-widgets::widget>
    <x-filament::section heading="¿Qué quieres hacer?">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,14rem),1fr));gap:1rem">
            @foreach ($actions as $label => $links)
                <x-filament::section :heading="$label">
                    <div style="display:grid;gap:.6rem">
                        @foreach ($links as $text => $url)
                            <x-filament::button tag="a" :href="$url" size="lg">
                                {{ $text }}
                            </x-filament::button>
                        @endforeach
                    </div>
                </x-filament::section>
            @endforeach
        </div>
    </x-filament::section>

    <div style="margin-top:1rem">
        <x-filament::section heading="Productos con foto">
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,10rem),1fr));gap:1rem">
                @forelse ($products as $product)
                    <a href="{{ \App\Filament\Resources\Products\ProductResource::getUrl('index', ['search' => $product->code]) }}"
                       style="display:grid;gap:.35rem;color:inherit;text-decoration:none">
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->photo) }}"
                             alt="" loading="lazy"
                             style="display:block;width:100%;height:145px;object-fit:contain;background:#e8eef5;border-radius:.75rem">
                        <strong>{{ $product->name }}</strong>
                        <small>{{ $product->code }}</small>
                    </a>
                @empty
                    <p>Las fotos aparecerán aquí cuando el administrador las agregue en Productos.</p>
                @endforelse
            </div>
        </x-filament::section>
    </div>
</x-filament-widgets::widget>
