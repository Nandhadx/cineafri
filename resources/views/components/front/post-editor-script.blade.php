<script>
    ClassicEditor
    .create(document.querySelector('#{{ $target }}'), {
        plugins: [ 'Essentials', 'List', 'Paragraph', 'Bold', 'Italic', 'Underline', 'Alignment' ],
        toolbar: {
            items: [ 'bold', 'italic', 'underline', '|', 'alignment', '|', 'bulletedList', 'numberedList' ]
        }
    })
    .catch(error => {
        console.error(error);
    });
</script>