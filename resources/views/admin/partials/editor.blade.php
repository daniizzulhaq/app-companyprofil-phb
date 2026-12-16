@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => window.initEditors(@json(route('admin.uploads.editor')), @json(csrf_token())));
    </script>
@endpush
