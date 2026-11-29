<!-- Quill CSS -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

<!-- Quill JS -->
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

{{-- @php
$pages = [
    ['id' => 1, 'title' => __('dashboard.about_us_fallback_title'), 'description' => __('dashboard.about_us_fallback_desc')],
    ['id' => 2, 'title' => __('dashboard.privacy_policy_fallback_title'), 'description' => __('dashboard.privacy_policy_fallback_desc')],
    ['id' => 3, 'title' => __('dashboard.terms_fallback_title'), 'description' => __('dashboard.terms_fallback_desc')],
    ['id' => 4, 'title' => __('dashboard.contact_us_fallback_title'), 'description' => __('dashboard.contact_us_fallback_desc')],
    ['id' => 5, 'title' => __('dashboard.faqs_fallback_title'), 'description' => __('dashboard.faqs_fallback_desc')],
    ['id' => 6, 'title' => __('dashboard.payment_methods_fallback_title'), 'description' => __('dashboard.payment_methods_fallback_desc')],
    ['id' => 7, 'title' => __('dashboard.return_policy_fallback_title'), 'description' => __('dashboard.return_policy_fallback_desc')],
    ['id' => 8, 'title' => __('dashboard.shipping_delivery_fallback_title'), 'description' => __('dashboard.shipping_delivery_fallback_desc')]
];
@endphp --}}

<script>
    const editors = {};
    document.addEventListener('DOMContentLoaded', function () {
        @foreach($pages as $page)
            const editor{{ $page['id'] }} = new Quill("#editor{{ $page['id'] }}", {
                theme: 'snow',
                textAlign : 'right',
                placeholder: '{{ __('dashboard.write_page_content_here') }}',
                modules: {
                    toolbar: [
                        [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                        // [{ 'direction': 'rtl' }],                         // text direction
                        ['blockquote'],
                        ['bold', 'italic', 'underline', 'strike'],        // toggled buttons
                        [{'align':[]}],
                        [{ 'indent': '-1'}, { 'indent': '+1' }],          // outdent/indent
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                        ['link', 'image', 'video'],
                        ['clean'],                                         // remove formatting button

                        [{ 'color': [] }, { 'background': [] }]          // dropdown with defaults from theme
                    ]
                }
            });

            // ضبط الاتجاه RTL بعد التهيئة
            editor{{ $page['id'] }}.root.setAttribute('dir', 'rtl');
            editor{{ $page['id'] }}.root.style.textAlign = 'right';

            // تأكيد الاتجاه عند التركيز
            editor{{ $page['id'] }}.root.addEventListener('focus', function () {
                this.setAttribute('dir', 'rtl');
                this.style.textAlign = 'right';
            });

            editors[{{ $page['id'] }}] = editor{{ $page['id'] }};
        @endforeach
    });

    function saveEditorContent(id) {
        const editor = editors[id];
        const content = editor.root.innerHTML;
        document.getElementById("contentInput" + id).value = content;
    }
</script>