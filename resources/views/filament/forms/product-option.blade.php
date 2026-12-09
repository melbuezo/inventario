<span style="display:inline-flex;align-items:center;gap:.65rem">
    @if ($product?->photo)
        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->photo) }}"
             alt="" width="40" height="40" loading="lazy"
             style="width:40px;height:40px;object-fit:contain;border-radius:.4rem;background:#eef2f7">
    @endif
    <span>{{ $product?->name }} · {{ $serial ?? $product?->code }}</span>
</span>
