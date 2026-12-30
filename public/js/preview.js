const hideSpinner = () => {
    $(document).find('#preview-records-spinner').addClass('d-none');
}

const getPreviewComponent = (file) => {
    const ext = file.split('.').pop().toLowerCase();
    const bust = `?t=${Date.now()}`;

    if (ext === 'pdf') {
        return `<iframe src="/files/${file}${bust}" style="width:100%;height:100vh"
                        onload="hideSpinner()"></iframe>`;
    }

    if (['png', 'jpg', 'jpeg', 'webp'].includes(ext)) {
        return `<img class="w-100" src="/files/${file}${bust}"
                     onload="hideSpinner()" />`;
    }

    if (ext === 'docx') {
        fetch('/files/' + file, { cache: 'no-store' })
            .then(r => r.blob())
            .then(blob => {
                const container = document.getElementById("preview-record-box");
                return docx.renderAsync(blob, container, null, {
                    ignoreWidth: true,
                    ignoreHeight: true,
                    breakPages: false,
                }).then(() => {
                    hideSpinner();
                });
            });
        return ''; // content injected by renderAsync
    }

    return false;
};


$(document).on('click', '.download-record', function () {
    const filePath = $(this).data('record-file-path');
    const bust = `?t=${Date.now()}`;

    if (!filePath) {
        return;
    }
    
    window.location = `/download/${filePath}${bust}`;
    // const link = document.createElement('a');
    // link.href = `/download/${filePath}`;
    // // link.download = '';           // optional: set a filename here
    // link.style.display = 'none';
    // document.body.appendChild(link);

    // console.log('anchor', link);
    // link.click();
    // document.body.removeChild(link);
});

$(document).on('click', '.preview-record', function () {
    const filePath = $(this).data('record-file-path');
    const previewRecordModal = $(document).find('#previewRecordModal');
    const previewRecordBox = previewRecordModal.find('#preview-record-box');

    if (filePath == undefined) {
        return;
    }

    // parse the file content
    const previewComponent = getPreviewComponent(filePath);
    previewRecordBox.html(previewComponent);

    // open the preview modal
    bootstrap.Modal.getOrCreateInstance(previewRecordModal).show();
});

$(document).find('#previewRecordModal').on('hidden.bs.modal', function () {
    appointmentHistoryLoaded = false;
    const previewRecordModal = $(document).find('#previewRecordModal');

    // remove the content on modal hide
    $(previewRecordModal).find('#preview-record-box').html('');
    // display the spinner for next load
    $(previewRecordModal).find('#preview-records-spinner').removeClass('d-none');
});