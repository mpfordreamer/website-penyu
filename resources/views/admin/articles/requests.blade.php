<section class="admin-topic" aria-labelledby="admin-topic-title">
    <h2 id="admin-topic-title">Tulis artikel dengan AI</h2>
    <p id="admin-topic-help" class="admin-help">Ketik topiknya saja. Artikelnya ditulis dalam bahasa Inggris dan Indonesia. Bila lolos pemeriksaan otomatis, artikel langsung terbit. Bila masih ada masalah, artikel menunggu di sini sebagai draf.</p>
    <form action="{{ route('admin.article-requests.store') }}" method="post" class="admin-topic__form">
        @csrf
        <label for="topic">Topik artikel<input type="text" id="topic" name="topic" value="{{ old('topic') }}" required minlength="3" maxlength="500" autocomplete="off" aria-describedby="admin-topic-help" @error('topic') aria-invalid="true" @enderror></label>
        <button class="button" type="submit">Tulis artikel</button>
    </form>
    @if($articleRequests->isNotEmpty())
        <details class="admin-requests" @if($articleRequests->contains(fn ($item) => $item->needsAttention())) open @endif>
            <summary>Permintaan terakhir ({{ $articleRequests->count() }})</summary>
            @if($articleRequests->contains(fn ($item) => in_array($item->status, ['queued', 'processing'], true)))
                <p class="admin-help">Status diperbarui sekitar satu menit sekali. <a href="{{ route('admin.articles.index') }}">Muat ulang status</a></p>
            @endif
            <ul>
                @foreach($articleRequests as $item)
                    <li class="admin-request">
                        <h3>{{ $item->topic }}</h3>
                        <p class="admin-help"><time datetime="{{ $item->created_at->toIso8601String() }}">{{ $item->created_at->timezone('Asia/Makassar')->format('d M Y H:i') }} WITA</time></p>
                        @if($item->status === 'failed')
                            <p><strong>Gagal.</strong> {{ $item->error }}</p>
                            <form action="{{ route('admin.article-requests.retry', $item) }}" method="post">@csrf<button class="button button-secondary" type="submit" aria-label="Coba lagi: {{ $item->topic }}">Coba lagi</button></form>
                        @elseif($item->status === 'done')
                            @if($item->article)
                                <p><strong>{{ $item->needsAttention() ? 'Draf siap.' : 'Terbit.' }}</strong> <a href="{{ route('admin.articles.edit', ['article' => $item->article, 'locale' => 'en']) }}" aria-label="{{ $item->needsAttention() ? 'Buka draf' : 'Buka artikel' }}: {{ $item->topic }}">{{ $item->needsAttention() ? 'Buka draf' : 'Buka artikel' }}</a></p>
                            @else
                                <p>Draf sudah dihapus.</p>
                            @endif
                        @else
                            <ol class="admin-steps">
                                @foreach(\App\Models\ArticleRequest::STAGES as $key => $label)
                                    <li @if($item->stage === $key) aria-current="step" @endif>{{ $label }}</li>
                                @endforeach
                            </ol>
                            @if($item->error)<p>{{ $item->error }}</p>@endif
                        @endif
                        @if($warnings = $item->generation['warnings'] ?? [])
                            <details>
                                <summary>Perlu diperiksa ({{ count($warnings) }})</summary>
                                <ul class="admin-notes">@foreach($warnings as $warning)<li>{{ $warning }}</li>@endforeach</ul>
                            </details>
                        @endif
                        @if($evidence = $item->generation['evidence'] ?? [])
                            <details>
                                <summary>Bukti dari sumber ({{ count($evidence) }})</summary>
                                <ul class="admin-notes">
                                    @foreach($evidence as $fact)
                                        <li>{{ $fact['claim'] }} <q>{{ $fact['quote'] }}</q> @if(preg_match('~^https?://~i', $fact['url']))<a href="{{ $fact['url'] }}" target="_blank" rel="noopener noreferrer">{{ parse_url($fact['url'], PHP_URL_HOST) }}</a>@endif</li>
                                    @endforeach
                                </ul>
                            </details>
                        @endif
                    </li>
                @endforeach
            </ul>
        </details>
    @endif
</section>
