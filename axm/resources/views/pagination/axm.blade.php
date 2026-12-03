@if ($paginator->hasPages())
<nav class="pagination" role="navigation" aria-label="Paginación">
  @if ($paginator->onFirstPage())
    <span aria-disabled="true">‹</span>
  @else
    <a href="{{ $paginator->previousPageUrl() }}" rel="prev">‹</a>
  @endif

  @foreach ($elements as $element)
    @if (is_string($element))<span>{{ $element }}</span>@endif
    @if (is_array($element))
      @foreach ($element as $page => $link)
        @if ($page == $paginator->currentPage())
          <span aria-current="page">{{ $page }}</span>
        @else
          <a href="{{ $link }}">{{ $page }}</a>
        @endif
      @endforeach
    @endif
  @endforeach

  @if ($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}" rel="next">›</a>
  @else
    <span aria-disabled="true">›</span>
  @endif
</nav>
@endif
