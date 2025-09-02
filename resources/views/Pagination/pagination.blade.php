<div>
  @if ($paginator->hasPages())
    <nav class="mt-3">
      <ul class="pagination justify-content-center">

        {{-- Previous Page Link --}}
        <li class="page-item {{ ($paginator->currentPage() == 1) ? 'disabled' : '' }}">
          <a class="page-link" href="{{ $paginator->url(1) }}">Previous</a>
        </li>

        {{-- Page Number Links --}}
        @for ($i = 1; $i <= $paginator->lastPage(); $i++)
          <li class="page-item {{ ($paginator->currentPage() == $i) ? 'active' : '' }}">
            <a class="page-link" href="{{ $paginator->url($i) }}">{{ $i }}</a>
          </li>
        @endfor

        {{-- Next Page Link --}}
        <li class="page-item {{ ($paginator->currentPage() == $paginator->lastPage()) ? 'disabled' : '' }}">
          <a class="page-link" href="{{ $paginator->url($paginator->currentPage() + 1) }}">Next</a>
        </li>

      </ul>
    </nav>
  @endif
</div>
