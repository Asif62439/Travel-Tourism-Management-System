// A QR scan opens the existing verification page; verify using the same POST form.
(function () {
    const rawCode = new URLSearchParams(window.location.hash.slice(1)).get("code");
    const code = (rawCode || "").replace(/[- ]/g, "").toUpperCase();
    // Support short new codes and existing PDF receipts.
    if (!/^(?:[A-HJ-NP-Z2-9]{12}|[A-F0-9]{32})$/.test(code)) { return; }
    const input = document.getElementById("receipt-code");
    if (!input || !input.form) { return; }
    const groups = code.length === 12 ? code.match(/.{4}/g) : code.match(/.{8}/g);
    input.value = groups.join("-");
    // Remove the fragment before submitting to avoid resubmitting after navigation.
    window.history.replaceState(null, "", window.location.pathname + window.location.search);
    input.form.requestSubmit();
})();
