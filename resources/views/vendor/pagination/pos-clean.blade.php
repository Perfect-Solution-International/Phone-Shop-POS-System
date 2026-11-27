@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="pos-pagination-nav" style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; flex-wrap: wrap; padding: 0.25rem 0;">
        <div style="font-size: 0.8rem; color: var(--text-muted, #64748b); font-weight: 500;">
            @if ($paginator->firstItem())
                Showing <strong style="color: var(--text-heading, #0f172a);">{{ $paginator->firstItem() }}</strong>
                to <strong style="color: var(--text-heading, #0f172a);">{{ $paginator->lastItem() }}</strong>
                @if (method_exists($paginator, 'total'))
                    of <strong style="color: var(--text-heading, #0f172a);">{{ $paginator->total() }}</strong> results
                @endif
            @else
                Showing {{ $paginator->count() }} results
            @endif
        </div>

        <div style="display: inline-flex; align-items: center; gap: 0.35rem; flex-wrap: wrap;">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.38rem 0.7rem; border-radius: 8px; border: 1px solid var(--surface-border, #e2e8f0); color: var(--text-muted, #94a3b8); font-size: 0.8rem; font-weight: 600; opacity: 0.55; cursor: not-allowed;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    <span>Prev</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.38rem 0.7rem; border-radius: 8px; border: 1px solid var(--surface-border, #e2e8f0); background: var(--surface-card, #ffffff); color: var(--text-heading, #0f172a); font-size: 0.8rem; font-weight: 600; text-decoration: none; transition: all 0.15s ease;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    <span>Prev</span>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @if (isset($elements) && is_array($elements))
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span style="padding: 0.38rem 0.5rem; font-size: 0.8rem; color: var(--text-muted, #94a3b8);">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" style="display: inline-flex; align-items: center; justify-content: center; min-width: 32px; height: 32px; padding: 0 0.55rem; border-radius: 8px; background: linear-gradient(135deg, #4f46e5, #6366f1); color: #ffffff; font-size: 0.8rem; font-weight: 700; box-shadow: 0 2px 8px rgba(79, 70, 229, 0.35);">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" style="display: inline-flex; align-items: center; justify-content: center; min-width: 32px; height: 32px; padding: 0 0.55rem; border-radius: 8px; border: 1px solid var(--surface-border, #e2e8f0); background: var(--surface-card, #ffffff); color: var(--text-heading, #0f172a); font-size: 0.8rem; font-weight: 600; text-decoration: none; transition: all 0.15s ease;">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            @endif

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.38rem 0.7rem; border-radius: 8px; border: 1px solid var(--surface-border, #e2e8f0); background: var(--surface-card, #ffffff); color: var(--text-heading, #0f172a); font-size: 0.8rem; font-weight: 600; text-decoration: none; transition: all 0.15s ease;">
                    <span>Next</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </a>
            @else
                <span aria-disabled="true" style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.38rem 0.7rem; border-radius: 8px; border: 1px solid var(--surface-border, #e2e8f0); color: var(--text-muted, #94a3b8); font-size: 0.8rem; font-weight: 600; opacity: 0.55; cursor: not-allowed;">
                    <span>Next</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </span>
            @endif
        </div>
    </nav>
@endif
