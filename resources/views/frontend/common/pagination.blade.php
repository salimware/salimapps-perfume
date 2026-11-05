@if ($paginator->total() > 0)
<section id="pagination-2" class="pagination-2 section">
	<div class="container">
		<div class="d-flex flex-column align-items-center justify-content-center">
			<ul class="mb-2">
				{{-- Previous Page Link --}}
				@if ($paginator->onFirstPage())
				<li class="disabled"><span class="disabled"><i class="bi bi-chevron-left"></i></span></li>
				@else
				<li><a href="{{ $paginator->previousPageUrl() }}"><i class="bi bi-chevron-left"></i></a></li>
				@endif

				{{-- Pagination Elements --}}
				@if ($paginator->hasPages())
					@foreach ($elements as $element)
					{{-- Dots --}}
					@if (is_string($element))
					<li><span class="dots">{{ $element }}</span></li>
					@endif

					{{-- Page Numbers --}}
					@if (is_array($element))
					@foreach ($element as $page => $url)
					@if ($page == $paginator->currentPage())
					<li><a href="#" class="active">{{ $page }}</a></li>
					@else
					<li><a href="{{ $url }}">{{ $page }}</a></li>
					@endif
					@endforeach
					@endif
					@endforeach
				@else
					<li><a href="#" class="active">1</a></li>
				@endif

				{{-- Next Page Link --}}
				@if ($paginator->hasMorePages())
				<li><a href="{{ $paginator->nextPageUrl() }}"><i class="bi bi-chevron-right"></i></a></li>
				@else
				<li class="disabled"><span class="disabled"><i class="bi bi-chevron-right"></i></span></li>
				@endif
			</ul>
			<div class="pagination-info text-muted small">
				Menampilkan {{ $paginator->firstItem() ?? 0 }} - {{ $paginator->lastItem() ?? 0 }} dari {{ $paginator->total() }} artikel
			</div>
		</div>
	</div>
</section>
@endif
