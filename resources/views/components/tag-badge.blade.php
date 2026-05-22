@props(['tag', 'small' => false])

<span class="tag-badge @if($small) tag-badge--sm @endif"
      style="background:{{ $tag->color }}18;border-color:{{ $tag->color }}30;color:{{ $tag->color }}">
    {{ $tag->name }}
</span>
