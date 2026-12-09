@if ($paginator->hasPages())
    <nav class="saas-pagination" aria-label="Pagination">

        {{-- Mobile pagination --}}
        <div class="saas-pagination-mobile">
            <ul class="saas-pagination-list">

                {{-- Previous --}}
                @if ($paginator->onFirstPage())
                    <li class="disabled" aria-disabled="true">
                        <span class="saas-page-link">
                            <i class="bi bi-chevron-left"></i>
                            @lang('pagination.previous')
                        </span>
                    </li>
                @else
                    <li>
                        <a class="saas-page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                            <i class="bi bi-chevron-left"></i>
                            @lang('pagination.previous')
                        </a>
                    </li>
                @endif

                {{-- Next --}}
                @if ($paginator->hasMorePages())
                    <li>
                        <a class="saas-page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">
                            @lang('pagination.next')
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                @else
                    <li class="disabled" aria-disabled="true">
                        <span class="saas-page-link">
                            @lang('pagination.next')
                            <i class="bi bi-chevron-right"></i>
                        </span>
                    </li>
                @endif

            </ul>
        </div>

        {{-- Desktop pagination --}}
        <div class="saas-pagination-desktop">

            {{-- Results information --}}
            <div class="saas-pagination-info">
                {!! __('pagination.showing') !!}

                <span class="fw-semibold">
                    {{ $paginator->firstItem() ?? 0 }}
                </span>

                {!! __('pagination.to') !!}

                <span class="fw-semibold">
                    {{ $paginator->lastItem() ?? 0 }}
                </span>

                {!! __('pagination.of') !!}

                <span class="fw-semibold">
                    {{ $paginator->total() }}
                </span>

                {!! __('pagination.results') !!}
            </div>

            {{-- Page navigation --}}
            <ul class="saas-pagination-list">

                {{-- Previous --}}
                @if ($paginator->onFirstPage())
                    <li class="disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                        <span class="saas-page-link saas-page-arrow">
                            <i class="bi bi-chevron-left"></i>
                        </span>
                    </li>
                @else
                    <li>
                        <a class="saas-page-link saas-page-arrow" href="{{ $paginator->previousPageUrl() }}" rel="prev"
                            aria-label="@lang('pagination.previous')">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>
                @endif

                {{-- Pagination elements --}}
                @foreach ($elements as $element)

                    {{-- Three dots --}}
                    @if (is_string($element))
                        <li class="disabled" aria-disabled="true">
                            <span class="saas-page-dots">
                                {{ $element }}
                            </span>
                        </li>
                    @endif

                    {{-- Page links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)

                            @if ($page == $paginator->currentPage())
                                <li class="active" aria-current="page">
                                    <span class="saas-page-link active">
                                        {{ $page }}
                                    </span>
                                </li>
                            @else
                                <li>
                                    <a class="saas-page-link" href="{{ $url }}">
                                        {{ $page }}
                                    </a>
                                </li>
                            @endif

                        @endforeach
                    @endif

                @endforeach

                {{-- Next --}}
                @if ($paginator->hasMorePages())
                    <li>
                        <a class="saas-page-link saas-page-arrow" href="{{ $paginator->nextPageUrl() }}" rel="next"
                            aria-label="@lang('pagination.next')">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                @else
                    <li class="disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                        <span class="saas-page-link saas-page-arrow">
                            <i class="bi bi-chevron-right"></i>
                        </span>
                    </li>
                @endif

            </ul>
        </div>
    </nav>
@endif