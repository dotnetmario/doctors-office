const getPreviewComponent = (file) => {
    const ext = file.split('.').pop().toLowerCase();
    const bust = `?t=${Date.now()}`;

    console.log({
        'getPreviewComponent ext': ext,
        'getPreviewComponent file': file,
    });

    if (ext === 'pdf') {
        return `<iframe src="/files/${file}${bust}" style="width: 100%; height: 100vh" />`;
    }

    if (ext === 'docx') {
        fetch('/files/' + file, { cache: 'no-store' })
            .then(r => r.blob())
            // .then(blob => docx.renderAsync(blob, document.getElementById('preview-record-box')))
            .then(blob => {
                const container = document.getElementById("preview-record-box");

                docx.renderAsync(blob, container, null, {
                    ignoreWidth: true,   // no fixed page width — content flows like a webpage
                    ignoreHeight: true,  // no fixed page height
                    breakPages: false,   // optional: no page break dividers
                });

            });
    }

    if (['png', 'jpg', 'jpeg', 'webp'].includes(ext)) {
        return `<img class="w-100" src="/files/${file}${bust}" />`;
    }

    return false;
}


$(document).on('click', '.preview-record', function () {
    const filePath = $(this).data('record-file-path');
    const previewRecordModal = $(document).find('#previewRecordModal');
    const previewRecordBox = previewRecordModal.find('#preview-record-box');

    console.log(filePath);


    if (filePath == undefined) {
        return;
    }

    const previewComponent = getPreviewComponent(filePath);

    console.log('event', previewComponent);

    previewRecordBox.html(previewComponent);

    bootstrap.Modal.getOrCreateInstance(previewRecordModal).show();

});