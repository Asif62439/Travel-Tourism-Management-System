// Draw an image-based confirmation so a text editor cannot directly change its text.
// The database remains authoritative: a downloaded PDF is not tamper-proof.
// Keep long names and package titles readable. Break only at word boundaries
// unless a word itself is wider than the page; preserve Bengali graphemes.
function wrapReceiptLines(ctx, value, width) {
    const lines = [];
    let line = "";
    for (const word of String(value).split(/\s+/)) {
        const next = line ? line + " " + word : word;
        if (ctx.measureText(next).width <= width) {
            line = next;
            continue;
        }
        if (line) { lines.push(line); }
        line = "";
        if (ctx.measureText(word).width <= width) {
            line = word;
            continue;
        }
        const chars = typeof Intl.Segmenter === "function"
            ? Array.from(new Intl.Segmenter(undefined, {granularity: "grapheme"}).segment(word), part => part.segment)
            : Array.from(word);
        for (const char of chars) {
            if (line && ctx.measureText(line + char).width > width) {
                lines.push(line);
                line = "";
            }
            line += char;
        }
    }
    lines.push(line);
    return lines;
}

function receiptCanvas(data) {
    const canvas = document.createElement("canvas");
    canvas.width = 1240;
    canvas.height = 1754;
    const ctx = canvas.getContext("2d");
    if (!ctx) { throw new Error("Canvas is unavailable."); }

    const left = 104;
    const width = canvas.width - left * 2;
    ctx.fillStyle = "#ffffff";
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    ctx.fillStyle = "#172945";
    ctx.fillRect(0, 0, canvas.width, 18);

    // All labels and values use the same local fonts and left margin.
    function write(text, y, size, bold, maxWidth = width) {
        ctx.fillStyle = bold ? "#172945" : "#52647a";
        ctx.font = (bold ? "bold " : "") + size + "px ReceiptLatin, ReceiptBengali, Arial, sans-serif";
        ctx.fillText(text, left, y, maxWidth);
    }

    write("SHORELINE TOURS", 112, 39, true);
    write("Booking confirmation", 195, 56, true);

    function line(y) {
        ctx.fillStyle = "#d8e0eb";
        ctx.fillRect(left, y, width, 2);
    }
    line(236);

    let y = 294;
    const rows = [
        ["Booking ID", "#" + data.id],
        ["Traveler", data.traveler],
        ["Package", data.package],
        ["Travel date", data.date],
        ["Number of travelers", String(data.guests)],
        ["Selected payment method", data.method]
    ];
    for (const [label, value] of rows) {
        write(label, y, 25, false);
        ctx.font = "bold 35px ReceiptLatin, ReceiptBengali, Arial, sans-serif";
        const lines = wrapReceiptLines(ctx, value, width);
        for (let i = 0; i < lines.length; i++) {
            write(lines[i], y + 46 + i * 48, 35, true);
        }
        y += 126 + (lines.length - 1) * 48;
    }

    line(y - 35);
    write("Booking total", y + 22, 30, true);
    write(data.total, y + 90, 53, true);
    write("Payment status: " + data.paymentStatus, y + 145, 28, false);

    line(y + 190);
    const qrSpace = 246;
    const qrBottom = drawVerificationQr(ctx, data.code, data.qrHost, left + width - qrSpace, y + 210, qrSpace);
    const textWidth = width - qrSpace - 30;
    write("Verification code", y + 238, 29, true, textWidth);
    write(data.code, y + 288, data.code.length <= 14 ? 36 : 28, true, textWidth);
    write("Scan the QR code or enter this code on", y + 335, 25, false, textWidth);
    write("Verify Booking. Compare all booking details.", y + 372, 25, false, textWidth);
    write("No real payment has been processed.", y + 409, 25, false, textWidth);

    if (Math.max(y + 409, qrBottom) > canvas.height - 48) {
        throw new Error("Receipt content is too tall.");
    }
    return canvas;
}

// Add the QR to the confirmation; the local library calculates its modules.
function drawVerificationQr(ctx, code, qrHost, x, top, qrSpace) {
    // Keep the module path and port of the current website.
    // Only replace localhost with the LAN address detected for this receipt.
    const verifyUrl = new URL("index.php?action=verify", window.location.href);
    if (qrHost && ["localhost", "127.0.0.1", "[::1]"].includes(verifyUrl.hostname)) {
        verifyUrl.hostname = qrHost;
    }
    // A fragment keeps the verification code out of the HTTP GET request.
    verifyUrl.hash = "code=" + encodeURIComponent(code.replace(/-/g, ""));
    const qr = window.ShorelineQRCode(verifyUrl.href);
    const modules = qr.getModuleCount();
    const cell = Math.floor(qrSpace / (modules + 8));
    if (cell < 2) { throw new Error("Verification URL is too long."); }
    const qrSize = (modules + 8) * cell;
    const qrX = x + Math.floor((qrSpace - qrSize) / 2);
    ctx.fillStyle = "#ffffff";
    ctx.fillRect(qrX, top, qrSize, qrSize);
    ctx.fillStyle = "#000000";
    for (let row = 0; row < modules; row++) {
        for (let col = 0; col < modules; col++) {
            if (qr.isDark(row, col)) {
                ctx.fillRect(qrX + (col + 4) * cell, top + (row + 4) * cell, cell, cell);
            }
        }
    }

    return top + qrSize;
}

async function loadReceiptFonts() {
    const fonts = [
        new FontFace("ReceiptLatin", "url(assets/fonts/NotoSans-Regular.ttf)", {weight: "400"}),
        new FontFace("ReceiptLatin", "url(assets/fonts/NotoSans-Bold.ttf)", {weight: "700"}),
        new FontFace("ReceiptBengali", "url(assets/fonts/NotoSansBengali-Regular.ttf)", {weight: "400"}),
        new FontFace("ReceiptBengali", "url(assets/fonts/NotoSansBengali-Bold.ttf)", {weight: "700"})
    ];
    for (const font of fonts) {
        document.fonts.add(await font.load());
    }
}

async function downloadBookingPdf() {
    await loadReceiptFonts();
    const data = JSON.parse(document.getElementById("receipt-data").textContent);
    const canvas = receiptCanvas(data);
    const pdf = await canvasToPdf(canvas);
    savePdf(pdf, "shoreline-booking-" + data.id + ".pdf");
}

downloadBookingPdf().catch(function (error) {
    console.error("Booking PDF download failed:", error);
    const section = window.parent.document.getElementById("my-bookings");
    if (section) {
        const message = window.parent.document.createElement("p");
        message.className = "field-error";
        message.setAttribute("role", "status");
        message.textContent = "Booking saved, but the PDF could not be generated. Check your browser and try the receipt again.";
        section.insertBefore(message, section.children[1] || null);
    }
});
