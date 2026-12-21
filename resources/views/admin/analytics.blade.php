@extends('layouts.admin')
@section('title', 'Analisis klik')
@section('content')
<div class="admin-heading"><div><h1>Analisis klik</h1><p>Minat reservasi berdasarkan tampilan halaman dan klik yang diterima website.</p></div></div>
<form method="get" class="admin-search">
    <label for="from">Tanggal mulai<input type="date" id="from" name="from" value="{{ $from->toDateString() }}" required></label>
    <label for="to">Tanggal akhir<input type="date" id="to" name="to" value="{{ $to->toDateString() }}" max="{{ now('Asia/Makassar')->subDay()->toDateString() }}" required></label>
    <label for="locale">Bahasa<select id="locale" name="locale"><option value="">Semua bahasa</option><option value="en" @selected(request('locale') === 'en')>Inggris</option><option value="id" @selected(request('locale') === 'id')>Indonesia</option></select></label>
    <button class="button" type="submit">Tampilkan laporan</button>
</form>
<p class="admin-help">Periode menggunakan hari lengkap dalam WITA. Data tersedia setelah pelacakan aktif dan disimpan selama 90 hari.</p>
@if($summary['views'])
<dl class="admin-summary">
    <div><dt>Tampilan halaman</dt><dd>{{ number_format($summary['views'], 0, ',', '.') }}</dd></div>
    <div><dt>Total klik CTA</dt><dd>{{ number_format($summary['clicks'], 0, ',', '.') }}</dd></div>
    <div><dt>Tampilan dengan klik</dt><dd>{{ number_format($summary['clicked_views'], 0, ',', '.') }}</dd></div>
    <div><dt>Rasio tampilan dengan klik</dt><dd>{{ number_format($summary['rate'], 2, ',', '.') }}%</dd></div>
</dl>
<p>Rasio menghitung tampilan yang menghasilkan setidaknya satu klik, dibagi seluruh tampilan dalam periode yang sama. Klik WhatsApp belum membuktikan reservasi dikonfirmasi.</p>
<section class="admin-report"><h2>Halaman yang menghasilkan klik</h2><div class="admin-table-scroll" tabindex="0" aria-label="Laporan halaman"><table class="admin-table"><thead><tr><th>Halaman</th><th>Bahasa</th><th>Tampilan</th><th>Klik</th><th>Tampilan dengan klik</th></tr></thead><tbody>
@foreach($pages as $page)@php($click = $pageClicks->get($page->locale.' '.$page->path))<tr><td>{{ $page->path }}</td><td>{{ strtoupper($page->locale) }}</td><td>{{ $page->views }}</td><td>{{ $click?->clicks ?? 0 }}</td><td>{{ $click?->clicked_views ?? 0 }}</td></tr>@endforeach
</tbody></table></div>@if($pages->hasPages())<nav class="admin-pagination" aria-label="Halaman laporan">@if($pages->previousPageUrl())<a href="{{ $pages->previousPageUrl() }}">Sebelumnya</a>@endif<span>Halaman {{ $pages->currentPage() }} dari {{ $pages->lastPage() }}</span>@if($pages->nextPageUrl())<a href="{{ $pages->nextPageUrl() }}">Berikutnya</a>@endif</nav>@endif</section>
<section class="admin-report"><h2>Penempatan CTA</h2><p>Jumlah klik tidak menunjukkan rasio per tombol karena impresi tombol belum diukur.</p><div class="admin-table-scroll" tabindex="0" aria-label="Laporan penempatan"><table class="admin-table"><thead><tr><th>Tindakan</th><th>Penempatan</th><th>Klik</th></tr></thead><tbody>
@forelse($placements as $placement)<tr><td>{{ $placement->action === 'reservation_clicked' ? 'Reservasi' : 'WhatsApp' }}</td><td>{{ ['header_desktop' => 'Header desktop', 'header_mobile' => 'Menu ponsel', 'hero' => 'Hero', 'closing' => 'Penutup', 'article' => 'Artikel', 'floating_chat' => 'Chat mengambang', 'contact' => 'Contact'][$placement->placement] }}</td><td>{{ $placement->clicks }}</td></tr>@empty<tr><td colspan="3">Belum ada klik pada periode ini.</td></tr>@endforelse
</tbody></table></div></section>
<section class="admin-report"><h2>Ringkasan harian</h2><div class="admin-table-scroll" tabindex="0" aria-label="Laporan harian"><table class="admin-table"><thead><tr><th>Tanggal WITA</th><th>Tampilan</th><th>Klik</th></tr></thead><tbody>@foreach($daily as $day)<tr><td>{{ $day['date'] }}</td><td>{{ $day['views'] }}</td><td>{{ $day['clicks'] }}</td></tr>@endforeach</tbody></table></div></section>
@else
<p class="admin-empty">Belum ada tampilan halaman pada periode yang dipilih. Data historis tidak tersedia sebelum pelacakan aktif.</p>
@endif
@endsection

