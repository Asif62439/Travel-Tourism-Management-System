// AJAX + JSON live search, following XMLHttpRequest from the course slides.
const searchBox = document.getElementById("search");
const searchNote = document.getElementById("search-note");
let searchTimer;
let activeRequest;

function showSearchError() {
    searchNote.textContent = "Search could not be loaded. Use the Search button.";
    searchNote.hidden = false;
}

function displaySearchResults(results) {
    let slugs = [];
    for (let i = 0; i < results.length; i++) {
        slugs.push(results[i].slug);
    }
    // Show only matching destination cards, and hide any empty region.
    for (const region of ["bangladesh", "international"]) {
        const section = document.getElementById(region);
        let count = 0;
        for (const card of section.querySelectorAll(".card")) {
            card.hidden = !slugs.includes(card.id);
            if (!card.hidden) { count++; }
        }
        section.hidden = count === 0;
    }
    searchNote.textContent = "No matching packages found.";
    searchNote.hidden = results.length > 0;
}

function searchPackages() {
    const xhr = new XMLHttpRequest();
    activeRequest = xhr;
    xhr.open("GET", "index.php?action=search&search=" + encodeURIComponent(searchBox.value), true);
    xhr.timeout = 10000;
    xhr.onreadystatechange = function () {
        // A newer search may have started: ignore old responses.
        if (xhr.readyState !== 4 || activeRequest !== xhr) { return; }
        activeRequest = null;
        if (xhr.status !== 200) {
            showSearchError();
            return;
        }
        try {
            const results = JSON.parse(xhr.responseText);
            if (!Array.isArray(results)) {
                showSearchError();
                return;
            }
            for (let i = 0; i < results.length; i++) {
                if (!results[i] || typeof results[i].slug !== "string") {
                    showSearchError();
                    return;
                }
            }
            displaySearchResults(results);
        } catch (error) {
            showSearchError();
        }
    };
    xhr.send();
}

searchBox.addEventListener("input", function () {
    clearTimeout(searchTimer);
    if (activeRequest) {
        const oldRequest = activeRequest;
        activeRequest = null;
        oldRequest.abort();
    }
    searchTimer = setTimeout(searchPackages, 250);
});

