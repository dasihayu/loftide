@props([
    'schemas' => [],
])

@php
    $normalized = [];

    if (is_array($schemas)) {
        if (isset($schemas['@context'])) {
            $normalized[] = $schemas;
        } else {
            foreach ($schemas as $item) {
                if (is_array($item) && $item !== []) {
                    $normalized[] = $item;
                }
            }
        }
    }
@endphp

@foreach ($normalized as $schema)
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endforeach
