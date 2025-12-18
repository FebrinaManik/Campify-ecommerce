{{-- resources/views/vendor/pagination/campify.blade.php --}}
@if ($paginator->hasPages())
  <nav class="campify-pag" role="navigation" aria-label="Pagination Navigation">
    <div class="campify-pag__inner">

      {{-- Info --}}
      <div class="campify-pag__info">
        Menampilkan <b>{{ $paginator->firstItem() }}</b>–<b>{{ $paginator->lastItem() }}</b>
        dari <b>{{ $paginator->total() }}</b> data
      </div>

      {{-- Controls --}}
      <div class="campify-pag__controls">

        {{-- Prev --}}
        @if ($paginator->onFirstPage())
          <span class="campify-pag__btn is-disabled" aria-disabled="true">
            <i class="bi bi-chevron-left"></i>
            <span>Sebelumnya</span>
          </span>
        @else
          <a class="campify-pag__btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">
            <i class="bi bi-chevron-left"></i>
            <span>Sebelumnya</span>
          </a>
        @endif

        {{-- Pages --}}
        <div class="campify-pag__pages" aria-label="Pagination Pages">
          @foreach ($elements as $element)
            {{-- "..." --}}
            @if (is_string($element))
              <span class="campify-pag__dot">{{ $element }}</span>
            @endif

            {{-- Links --}}
            @if (is_array($element))
              @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                  <span class="campify-pag__page is-active" aria-current="page">{{ $page }}</span>
                @else
                  <a class="campify-pag__page" href="{{ $url }}">{{ $page }}</a>
                @endif
              @endforeach
            @endif
          @endforeach
        </div>

        {{-- Next --}}
        @if ($paginator->hasMorePages())
          <a class="campify-pag__btn" href="{{ $paginator->nextPageUrl() }}" rel="next">
            <span>Berikutnya</span>
            <i class="bi bi-chevron-right"></i>
          </a>
        @else
          <span class="campify-pag__btn is-disabled" aria-disabled="true">
            <span>Berikutnya</span>
            <i class="bi bi-chevron-right"></i>
          </span>
        @endif

      </div>
    </div>
  </nav>
@endif
