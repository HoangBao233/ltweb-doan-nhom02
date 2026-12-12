@push('styles')
    <link rel="stylesheet" href="{{ asset('katex/katex.min.css') }}?v={{ filemtime(public_path('katex/katex.min.css')) }}">
@endpush

@push('scripts')
    <script src="{{ asset('katex/katex.min.js') }}?v={{ filemtime(public_path('katex/katex.min.js')) }}" defer></script>
    <script src="{{ asset('katex/contrib/auto-render.min.js') }}?v={{ filemtime(public_path('katex/contrib/auto-render.min.js')) }}" defer></script>
    <script src="{{ asset('js/cong-thuc-toan.js') }}?v={{ filemtime(public_path('js/cong-thuc-toan.js')) }}" defer></script>
@endpush
