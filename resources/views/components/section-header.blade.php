@props(['title', 'badge' => null, 'description' => null])

<div class="section-header">
    <div>
        @if($badge)<p class="section-header-badge">{{ $badge }}</p>@endif
        <h1 class="section-header-title">{{ $title }}</h1>
        @if($description)<p class="section-header-desc">{{ $description }}</p>@endif
    </div>
    @if(isset($action))
        <div>{!! $action !!}</div>
    @endif
</div>
