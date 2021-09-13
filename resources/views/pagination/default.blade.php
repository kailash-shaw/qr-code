@if ($paginator->lastPage() > 1)
<nav class="pagination">
    <ul>
        @if ($paginator->currentPage() != 1)
        <li class="{{ ($paginator->currentPage() == 1) ? ' disabled' : ' pagination-arrow' }}">
            <a href="{{ $paginator->url(1) }}">
                <i class="icon-material-outline-keyboard-arrow-left"></i>
            </a>
        </li>
        @endif



        @for ($i = 1; $i <= $paginator->lastPage(); $i++)
            <li>
                <a href="{{ $paginator->url($i) }}"
                    class="{{ ($paginator->currentPage() == $i) ? ' current-page' : '' }}">{{ $i }}</a>
            </li>
            @endfor

            @if ($paginator->currentPage() != $paginator->lastPage())
            <li class="{{ ($paginator->currentPage() == $paginator->lastPage()) ? ' disabled' : 'pagination-arrow' }}">
                <a href="{{ $paginator->url($paginator->currentPage()+1) }}">
                    <i class="icon-material-outline-keyboard-arrow-right"></i>
                </a>
            </li>
            @endif

    </ul>
</nav>


@endif
