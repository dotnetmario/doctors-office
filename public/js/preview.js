const getPreviewComponent = (file) => {
    const ext = file.split('.').pop().toLowerCase();
    const bust = `?t=${Date.now()}`;

    console.log({
        'getPreviewComponent ext': ext,
        'getPreviewComponent file': file,
    });

    if (['png', 'jpg', 'jpeg', 'gif', 'webp', 'svg'].includes(ext)) {
        // return `<img src="${URL.createObjectURL(file)}" />`;
        return `<img class="w-100" src="/files/${file}${bust}" />`;
    }

    if (ext === 'pdf') {
        // return `<iframe src="${URL.createObjectURL(file)}" style="width: 100%, height: 600px" />`;
        return `<iframe src="/files/${file}${bust}" style="width: 100%; height: 100vh" />`;
    }

    if (ext === 'docx') {
        // return `<DocxPreview file="/files/${file}" />`;  // wraps docx-preview
        // fetch('/files/' + file)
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

            })
            .then(() => console.log('done'));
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