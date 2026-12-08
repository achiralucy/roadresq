@extends('layouts.app', ['title' => 'Buat Laporan'])
@section('content')
<h1 class="text-xl font-bold mb-4">Buat Laporan Kerusakan</h1>
<form method="POST" action="{{ route('citizen.reports.store') }}" enctype="multipart/form-data" class="card space-y-4">
    @csrf
    <div class="grid md:grid-cols-2 gap-4">
        <div><label class="label">Kategori infrastruktur *</label>
            <select name="infrastructure_category_id" class="input" required data-infra-select="#damage">
                <option value="">Pilih kategori</option>
                @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('infrastructure_category_id') == $c->id)>{{ $c->name }}</option>@endforeach
            </select></div>
        <div><label class="label">Jenis kerusakan *</label>
            <select name="damage_category_id" id="damage" class="input" required>
                <option value="">Pilih jenis kerusakan</option>
                @foreach($categories as $c)
                    @foreach($c->damageCategories as $d)<option value="{{ $d->id }}" data-infra="{{ $c->id }}" @selected(old('damage_category_id') == $d->id)>{{ $d->name }}</option>@endforeach
                @endforeach
            </select></div>
    </div>
    <div><label class="label">Judul laporan *</label><input name="title" value="{{ old('title') }}" class="input" maxlength="150" required placeholder="Contoh: Jalan berlubang di depan pasar"></div>
    <div><label class="label">Deskripsi *</label><textarea name="description" rows="4" class="input" required placeholder="Jelaskan kondisi kerusakan, ukuran kira-kira, dan dampaknya">{{ old('description') }}</textarea></div>
    <div><label class="label">Tingkat urgensi menurut Anda *</label>
        <div class="flex gap-4 text-sm">
            @foreach(\App\Models\Report::URGENCIES as $k => $v)
                <label class="flex items-center gap-1"><input type="radio" name="urgency" value="{{ $k }}" @checked(old('urgency', 'sedang') === $k)> {{ $v }}</label>
            @endforeach
        </div></div>

    <fieldset class="border border-slate-200 rounded-md p-4">
        <legend class="text-sm font-medium px-1">Lokasi</legend>
        <div class="rounded-md border border-dashed border-slate-300 bg-slate-50 p-3 text-xs text-slate-500 mb-3">[Area pemilihan titik di peta - penyedia peta belum ditentukan. Untuk sementara gunakan GPS atau isi koordinat manual.]</div>
        <div class="grid md:grid-cols-3 gap-3 items-end">
            <div><label class="label">Latitude *</label><input id="latitude" name="latitude" value="{{ old('latitude') }}" class="input" required inputmode="decimal" placeholder="-5.3971"></div>
            <div><label class="label">Longitude *</label><input id="longitude" name="longitude" value="{{ old('longitude') }}" class="input" required inputmode="decimal" placeholder="105.2668"></div>
            <button type="button" class="btn" data-geolocate>Pakai lokasi saya</button>
        </div>
        <p id="geo-info" class="text-xs text-slate-500 mt-1"></p>
        <div class="mt-3"><label class="label">Alamat / keterangan lokasi (opsional)</label><input name="address" value="{{ old('address') }}" class="input" placeholder="Nama jalan, patokan, RT/RW"></div>
    </fieldset>

    <div><label class="label">Foto kerusakan * (JPEG/WebP, maks. 15 foto, maks. 1 MB per foto)</label>
        <input type="file" name="photos[]" multiple accept="image/jpeg,image/webp" class="input" required data-max-files="15" data-error-box="#photo-error">
        <p id="photo-error" class="text-xs text-red-600 mt-1"></p></div>

    <div class="flex gap-2"><button class="btn btn-primary">Kirim laporan</button><a href="{{ route('citizen.reports.index') }}" class="btn">Batal</a></div>
</form>
@endsection
