@extends('layouts.app', ['title' => 'Laporan Ditugaskan'])
@section('content')
<h1 class="text-xl font-bold mb-4">Laporan yang Ditugaskan kepada Saya</h1>
@include('partials.filters', ['exportRoute' => 'supervisor.reports.export'])
<div class="card">@include('supervisor._table')</div>
<div class="mt-4">{{ $reports->links() }}</div>
@endsection
