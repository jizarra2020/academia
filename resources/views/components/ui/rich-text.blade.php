<div {{ $attributes->merge(['class' => 'rich-content']) }} x-data="richTextFormatter()">
    {{ $slot }}
</div>


