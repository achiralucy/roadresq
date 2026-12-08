{{-- Form filter dipakai bersama di daftar pengawas & dinas. Parameter yang sama dikirim ke ekspor. --}}
<form method="GET" class="card grid grid-cols-2 md:grid-cols-6 gap-3 items-end mb-4">
    <div class="col-span-2"><label class="label">Cari</label><input name="q" value="{{ request('q') }}" class="input" placeholder="Nomor, judul, alamat"></div>
    <div><label class="label">Status</label>
        <select name="status" class="input"><option value="">Semua</option>
            @foreach(\App\Models\Report::STATUSES as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach
        </select></div>
    <div><label class="label">Urgensi</label>
        <select name="urgency" class="input"><option value="">Semua</option>
            @foreach(\App\Models\Report::URGENCIES as $k => $v)<option value="{{ $k }}" @selected(request('urgency') === $k)>{{ $v }}</option>@endforeach
        </select></div>
    <div><label class="label">Kategori</label>
        <select name="category" class="input"><option value="">Semua</option>
            @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
        </select></div>
    @isset($extra){!! $extra !!}@endisset
    <div><label class="label">Dari tanggal</label><input type="date" name="from" value="{{ request('from') }}" class="input"></div>
    <div><label class="label">Sampai</label><input type="date" name="to" value="{{ request('to') }}" class="input"></div>
    <div class="flex gap-2"><button class="btn btn-primary">Terapkan</button><a href="{{ url()->current() }}" class="btn">Reset</a></div>
    @isset($exportRoute)
        <div class="col-span-2 md:col-span-3 flex gap-2 md:justify-end">
            <a class="btn" href="{{ route($exportRoute, ['format' => 'pdf'] + request()->query()) }}">Ekspor PDF</a>
            <a class="btn" href="{{ route($exportRoute, ['format' => 'xlsx'] + request()->query()) }}">Ekspor XLSX</a>
        </div>
    @endisset
</form>
