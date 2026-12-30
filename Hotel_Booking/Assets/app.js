// Theme: saved in a cookie so PHP can apply it on the next page load
document.getElementById("themeToggle").addEventListener("click", function () {
  const theme = document.body.classList.contains("dark") ? "light" : "dark";
  document.body.className = theme;
  document.cookie = "theme=" + theme + "; path=/; max-age=2592000; SameSite=Lax";
});

// A reusable AJAX GET request that expects JSON.
function requestJSON(url, onSuccess, onError) {
  let xhr = new XMLHttpRequest();
  xhr.open("GET", url, true);
  xhr.onload = function () {
    if (xhr.status !== 200) { onError(); return; }
    let data;
    try { data = JSON.parse(xhr.responseText); }
    catch (error) { onError(); return; }
    onSuccess(data);
  };
  xhr.onerror = onError;
  xhr.send();
}

// Live search
const searchBox = document.getElementById("search");
if (searchBox) {
  const status = document.getElementById("searchStatus");
  let timer;
  let requestNumber = 0;

  searchBox.addEventListener("input", function () {
    const current = ++requestNumber;
    clearTimeout(timer);
    timer = setTimeout(function () {
      const url = "index.php?action=search&search=" +
        encodeURIComponent(searchBox.value.trim());
      requestJSON(url, function (hotels) {
        if (current !== requestNumber) return;
        const ids = hotels.map(function (hotel) { return String(hotel.id); });
        document.querySelectorAll("#hotel-list > article").forEach(function (card) {
          card.style.display = ids.includes(card.dataset.id) ? "" : "none";
        });
        status.textContent = hotels.length + " hotel(s) found";
      }, function () {
        if (current === requestNumber) status.textContent = "Search failed.";
      });
    }, 250);
  });
}

// Connect the new hotels and the booking form to script.js
const bookingForm = document.getElementById("bookingForm");
if (bookingForm) {
  for (const option of document.getElementById("hotel").options) {
    if (option.value) hotelNames[option.value] = option.text;
  }
  for (const option of document.getElementById("room_type").options) {
    if (option.value) {
      roomNames[option.value] = option.dataset.name;
      maxGuests[option.value] = Number(option.dataset.max);
    }
  }
  bookingForm.addEventListener("reset", clearAllErrors);
}
