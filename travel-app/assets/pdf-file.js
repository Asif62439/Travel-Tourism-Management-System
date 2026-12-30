// A PDF stores one image on one A4 page. Blob.size counts the exact bytes,
// including the JPEG; the offsets tell a PDF reader where each object starts.
function receiptPdf(jpeg, width, height) {
    const drawing = "q\n595 0 0 842 0 0 cm\n/Im0 Do\nQ\n";
    const objects = [
        "<< /Type /Catalog /Pages 2 0 R >>",
        "<< /Type /Pages /Kids [3 0 R] /Count 1 >>",
        "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /XObject << /Im0 4 0 R >> >> /Contents 5 0 R >>",
        new Blob([
            "<< /Type /XObject /Subtype /Image /Width " + width + " /Height " + height +
            " /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length " + jpeg.size + " >>\nstream\n",
            jpeg, "\nendstream"
        ]),
        "<< /Length " + drawing.length + " >>\nstream\n" + drawing + "endstream"
    ];

    const parts = ["%PDF-1.4\n"];
    let offset = parts[0].length;
    let index = "xref\n0 6\n0000000000 65535 f \n";
    for (let i = 0; i < objects.length; i++) {
        index += String(offset).padStart(10, "0") + " 00000 n \n";
        const object = new Blob([i + 1 + " 0 obj\n", objects[i], "\nendobj\n"]);
        parts.push(object);
        offset += object.size;
    }
    parts.push(index + "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n" + offset + "\n%%EOF\n");
    return new Blob(parts, {type: "application/pdf"});
}

// Browser canvas can create the JPEG directly; no Base64 conversion is needed.
function canvasToPdf(canvas) {
    return new Promise(function (resolve, reject) {
        canvas.toBlob(function (jpeg) {
            if (!jpeg) { reject(new Error("Could not create receipt image.")); return; }
            resolve(receiptPdf(jpeg, canvas.width, canvas.height));
        }, "image/jpeg", 0.96);
    });
}

// Download the PDF from the main page, including when the request uses an iframe.
function savePdf(pdf, filename) {
    const target = window.parent;
    const url = target.URL.createObjectURL(pdf);
    const link = target.document.createElement("a");
    link.href = url;
    link.download = filename;
    link.hidden = true;
    target.document.body.appendChild(link);
    link.click();
    link.remove();
    target.setTimeout(function () { target.URL.revokeObjectURL(url); }, 60000);
}
