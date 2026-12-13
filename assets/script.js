function previewHTML() {
    let html = document.getElementById("htmlInput").value;

    let iframe = document.getElementById("previewFrame").contentWindow.document;
    iframe.open();
    iframe.write(html);
    iframe.close();
}

