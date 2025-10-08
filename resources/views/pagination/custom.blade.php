@if ($paginator->hasPages())
    <div class="pagination">
        {{-- Lien Précédent --}}
        @if ($paginator->onFirstPage())
            <span class="disabled">← Précédent</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}">← Précédent</a>
        @endif

        {{-- Liens des pages --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="dots">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Lien Suivant --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">Suivant →</a>
        @else
            <span class="disabled">Suivant →</span>
        @endif
    </div>
@endif




@if($paginator->hasPages())
    <div class="pagination">
        {{-- Précédent --}}

        @if($paginator->onFirstPage())
            <span class="disable"> < Précédent </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"> < Précédent </a>
        @endif

        {{-- Les liens des pages --}}

        @foreach($elements as $element)
            @if(is_string($element))
                <span class="dots">{{ $element }}</span>
            @endif

            @if(is_array($element))
                @foreach($element as $page => $url)
                    @if($page === $paginator->currentPage())
                       <span class="active">{{ $page }}</span>
                    @else
                       <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Suivant --}}

        @if($paginator->hasMorePages())
            <a href="{{ nextPageUrl() }}"> Suivant </a>
        @else
            <span class="disabled"> Suivant </span>
        @endif
    </div>
@endif

