/* ==========================================================
                    DOCTORS - SPECIALISTS JS
========================================================== */

const doctors = Array.isArray(window.doctorData) ? window.doctorData : [];

/* ==========================================================
                    DOM ELEMENTS
========================================================== */

const track = document.getElementById("carousel-track");
const gridContainer = document.getElementById("grid-container");
const specialtyFilter = document.getElementById("specialty-filter");
const doctorCount = document.getElementById("doctor-count");
const noResults = document.getElementById("no-results");
const previousButton = document.getElementById("carousel-prev");
const nextButton = document.getElementById("carousel-next");
const carouselContainer = document.getElementById("carousel-container");

let filteredDoctors = [...doctors];
let currentIndex = 0;
let autoplay = null;

/* ==========================================================
             REGISTRATION NUMBER RESOLVER
========================================================== */

function getRegistrationNumber(doctor) {
    const params = new URLSearchParams(window.location.search);

    const candidates = [
        params.get("reg"),
        params.get("registration_number"),
        window.registrationNumber,
        doctor ? doctor.reg : null,
        params.get("id")
    ];

    for (const item of candidates) {
        if (item !== null && item !== undefined && String(item).trim() !== "") {
            return String(item).trim();
        }
    }
    return "";
}

/* ==========================================================
                    CREATE DOCTOR CARD
========================================================== */

function createDoctorCard(doctor) {
    const card = document.createElement("a");
    card.className = "doctor-card";

    const doctorId = String(doctor.id ?? "").trim();
    const regNumber = getRegistrationNumber(doctor);

    // Build the profile target URL
    const targetUrl = new URL("doctor.php", window.location.href);
    if (doctorId !== "") {
        targetUrl.searchParams.set("id", doctorId);
    }
    if (regNumber !== "") {
        targetUrl.searchParams.set("reg", regNumber);
    }

    card.href = targetUrl.toString();

    // Safe navigation on click
    card.addEventListener("click", function (event) {
        const liveDocId = String(doctor.id ?? "").trim();
        const liveReg = getRegistrationNumber(doctor);

        if (!liveDocId && !liveReg) {
            event.preventDefault();
            console.warn("Cannot open doctor: both ID and registration number are missing.");
            return;
        }

        const clickTarget = new URL("doctor.php", window.location.href);
        if (liveDocId !== "") {
            clickTarget.searchParams.set("id", liveDocId);
        }
        if (liveReg !== "") {
            clickTarget.searchParams.set("reg", liveReg);
        }
        card.href = clickTarget.toString();
    });

    const docPhoto = doctor.image && doctor.image.trim() !== ""
        ? doctor.image
        : "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 24 24' fill='%2394a3b8'%3E%3Cpath d='M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z'/%3E%3C/svg%3E";

    const ratingMarkup = doctor.rating && String(doctor.rating).trim() !== ""
        ? `
            <div class="doctor-rating">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
                <span>${doctor.rating}</span>
            </div>
          `
        : "";

    // Deduplicate short_name tokens using a Set so repeated titles like "Dr." only show once, joined with ", "
    const rawShortName = String(doctor.short_name ?? "").trim();
    const seenShorts = new Set();
    const uniqueShorts = [];
    const invalidShortTokens = ["", "-", "–", "—", "none", "null", "n/a"];

    if (rawShortName !== "" && !invalidShortTokens.includes(rawShortName.toLowerCase())) {
        rawShortName.split(/[\s,]+/).forEach(token => {
            const clean = token.trim();
            const key = clean.toLowerCase();
            if (clean !== "" && !invalidShortTokens.includes(key) && !seenShorts.has(key)) {
                seenShorts.add(key);
                uniqueShorts.push(clean);
            }
        });
    }

const shortNameMarkup = uniqueShorts.length > 0
    ? `<span class="doctor-short-name" style="display: block; font-size: 16px; font-weight: 700; color: #0ea5e9; line-height: 1.3; margin-bottom: 4px;">${uniqueShorts.join(" ")}</span>`
    : "";

    const rawSpecCheck = String(doctor.specialty ?? "").trim();
    const invalidSpecs = ["", "-", "–", "—", "none", "null", "n/a", "specialist"];
    const hasSpecialty = rawSpecCheck !== "" && !invalidSpecs.includes(rawSpecCheck.toLowerCase());

    const formattedSpecialty = hasSpecialty
        ? rawSpecCheck
            .split(/\s*●\s*/)
            .map(s => s.trim())
            .filter(s => s !== "" && !invalidSpecs.includes(s.toLowerCase()))
            .join(' <span style="font-size: 12px; margin: 0 7px; vertical-align: middle; color: #ffffff;">●</span> ')
        : "";

    const specialtyBoxMarkup = formattedSpecialty !== ""
        ? `
            <div class="doctor-specialty">
                <span class="doctor-specialty-heading">SPECIALIST:</span>
                <span class="doctor-specialty-list">${formattedSpecialty}</span>
            </div>
          `
        : "";

    const topRowMarkup = (specialtyBoxMarkup !== "" || ratingMarkup !== "")
        ? `
            <div class="doctor-top-row" style="margin-top: 8px; margin-bottom: 8px;">
                ${specialtyBoxMarkup}
                ${ratingMarkup}
            </div>
          `
        : "";

    const qualificationLine = [doctor.qualification, doctor.experience]
        .filter(item => item && String(item).trim() !== "")
        .join(" • ");

    card.innerHTML = `
        <div class="doctor-main" style="display: flex; flex-direction: column; width: 100%;">
            <div class="doctor-header-flex">
                <div class="doctor-image-wrapper">
                    <img class="doctor-image" src="${docPhoto}" alt="${doctor.name || "Doctor"}" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\\'http://www.w3.org/2000/svg\\' width=\\'80\\' height=\\'80\\' viewBox=\\'0 0 24 24\\' fill=\\'%2394a3b8\\'%3E%3Cpath d=\\'M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z\\'/%3E%3C/svg%3E'">
                </div>
                <div class="doctor-header-text">
                    ${shortNameMarkup}
                    <h3 class="doctor-name" style="color: #0ea5e9;">${doctor.name || "Doctor"}</h3>
                </div>
            </div>
            <div class="doctor-information" style="min-width: 0; width: 100%;">
                ${topRowMarkup}
                <p class="doctor-qualification">${qualificationLine}</p>
            </div>
        </div>
        <div class="doctor-divider"></div>
        <div class="doctor-bottom">
            <span class="doctor-profile">
                View Profile
                <span class="material-symbols-outlined">chevron_right</span>
            </span>
        </div>
    `;

    return card;
}

/* ==========================================================
                    RENDER CAROUSEL & GRID
========================================================== */

function renderDoctors() {
    if (track) {
        track.innerHTML = "";
    }
    if (gridContainer) {
        gridContainer.innerHTML = "";
    }
    currentIndex = 0;

    filteredDoctors.forEach(doctor => {
        if (track) {
            const item = document.createElement("div");
            item.className = "carousel-item";
            item.appendChild(createDoctorCard(doctor));
            track.appendChild(item);
        }

        if (gridContainer) {
            gridContainer.appendChild(createDoctorCard(doctor));
        }
    });

    updateCarousel();
}

/* ==========================================================
                    UPDATE CAROUSEL
========================================================== */

function updateCarousel() {
    if (!track) return;

    const items = Array.from(track.children);
    if (!items.length) {
        track.style.transform = "translateX(0)";
        return;
    }

    items.forEach((item, index) => {
        item.classList.remove("active", "prev-item", "next-item", "far-item");

        if (index === currentIndex) {
            item.classList.add("active");
        } else if (index === currentIndex - 1) {
            item.classList.add("prev-item");
        } else if (index === currentIndex + 1) {
            item.classList.add("next-item");
        } else {
            item.classList.add("far-item");
        }
    });

    const itemWidth = items[0].getBoundingClientRect().width || 320;
    const containerWidth = track.parentElement ? track.parentElement.getBoundingClientRect().width : window.innerWidth;
    const offset = (containerWidth / 2) - (itemWidth / 2) - (currentIndex * itemWidth);

    track.style.transform = `translateX(${offset}px)`;

    const disabled = filteredDoctors.length <= 1;
    if (previousButton) {
        previousButton.disabled = disabled;
        previousButton.style.opacity = disabled ? "0.35" : "1";
    }
    if (nextButton) {
        nextButton.disabled = disabled;
        nextButton.style.opacity = disabled ? "0.35" : "1";
    }
}

/* ==========================================================
                    CAROUSEL NAVIGATION
========================================================== */

function nextSlide() {
    if (filteredDoctors.length <= 1) return;
    currentIndex = (currentIndex + 1) % filteredDoctors.length;
    updateCarousel();
}

function previousSlide() {
    if (filteredDoctors.length <= 1) return;
    currentIndex = (currentIndex - 1 + filteredDoctors.length) % filteredDoctors.length;
    updateCarousel();
}

function startAutoplay() {
    stopAutoplay();
    if (filteredDoctors.length <= 1) return;
    autoplay = setInterval(nextSlide, 4500);
}

function stopAutoplay() {
    if (autoplay) {
        clearInterval(autoplay);
        autoplay = null;
    }
}

/* ==========================================================
                    FILTERING
========================================================== */

function applyFilters() {
    const specialty = specialtyFilter ? specialtyFilter.value : "all";

    filteredDoctors = doctors.filter(doctor => {
        const specialtyMatch = specialty === "all" ||
            String(doctor.specialty).toLowerCase().includes(specialty.toLowerCase());

        return specialtyMatch;
    });

    if (doctorCount) {
        doctorCount.textContent = `Showing ${filteredDoctors.length} Specialist${filteredDoctors.length === 1 ? "" : "s"}`;
    }

    if (filteredDoctors.length === 0) {
        if (track) track.innerHTML = "";
        if (gridContainer) gridContainer.innerHTML = "";
        if (noResults) noResults.classList.remove("hidden");
        stopAutoplay();
        return;
    }

    if (noResults) {
        noResults.classList.add("hidden");
    }

    renderDoctors();
    startAutoplay();
}

/* ==========================================================
                    EVENT BINDINGS
========================================================== */

if (nextButton) {
    nextButton.addEventListener("click", () => {
        nextSlide();
        startAutoplay();
    });
}

if (previousButton) {
    previousButton.addEventListener("click", () => {
        previousSlide();
        startAutoplay();
    });
}

if (specialtyFilter) {
    specialtyFilter.addEventListener("change", applyFilters);
}

if (carouselContainer) {
    carouselContainer.addEventListener("mouseenter", stopAutoplay);
    carouselContainer.addEventListener("mouseleave", startAutoplay);
}

window.addEventListener("resize", updateCarousel);

/* ==========================================================
                    INITIAL LOAD
========================================================== */

applyFilters();