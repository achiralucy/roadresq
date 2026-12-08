@if($images->isEmpty())
    <p class="text-sm text-slate-500">Belum ada foto.</p>
@else
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
        @foreach($images as $img)
            <a href="{{ route('image.show', $img) }}" target="_blank"><img src="{{ route('image.show', $img) }}" alt="Foto laporan" class="h-28 w-full object-cover rounded border border-slate-200" loading="lazy"></a>
        @endforeach
    </div>
@endif
