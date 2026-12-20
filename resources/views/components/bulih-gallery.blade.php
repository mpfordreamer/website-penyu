@props(['eagerFirst' => false])
@php
    $galleryOrder = [0, 3, 5, 10, 12, 1, 2, 9, 13, 11, 6, 7, 8];
    $galleryRatios = [
        0 => 'pair',
        2 => 'wide-triple',
        9 => 'wide-triple',
        13 => 'wide-triple',
        11 => 'portrait',
        6 => 'portrait',
        7 => 'portrait',
        8 => 'portrait',
    ];
@endphp
<div class="bulih-gallery">
    @foreach($galleryOrder as $index)
        <x-bulih-photo
            :index="$index"
            :eager="$eagerFirst && $loop->first"
            :ratio="$galleryRatios[$index] ?? 'triple'"
        />
    @endforeach
</div>
