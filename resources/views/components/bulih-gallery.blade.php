@props(['eagerFirst' => false])
@php
    $galleryRows = [
        ['style' => 'pair', 'photos' => [0, 3]],
        ['style' => 'portraits', 'photos' => [6, 7, 8]],
        ['style' => 'details', 'photos' => [12, 9, 13, 1]],
        ['style' => 'activities', 'photos' => [5, 10, 2]],
    ];
@endphp
<div class="bulih-gallery">
    @foreach($galleryRows as $row)
        <div class="bulih-gallery__row bulih-gallery__row--{{ $row['style'] }}">
            @foreach($row['photos'] as $index)
                <x-bulih-photo
                    :index="$index"
                    :eager="$eagerFirst && $loop->parent->first && $loop->first"
                />
            @endforeach
        </div>
    @endforeach
</div>
