/* ==========================================================
                    INDEX / HOME JS
========================================================== */

/* =========================================
   ROW HEADINGS CONFIGURATION
========================================= */

const rowHeadings = [
    {
        title: "Top Hospitals",
        subtitle: "Featured hospitals and healthcare centers"
    },
    {
        title: "Hospitals across India",
        subtitle: "Hospitals and healthcare facilities across India"
    },
    {
        title: "Diagnostic centre and Pharmacy",
        subtitle: "Diagnosis centers and pharmacy"
    }
];

/* =========================================
   CREATE ROW HEADING ELEMENT
========================================= */

function createRowHeading(index) {
    const heading = document.createElement("div");
    heading.className = "row-heading mb-4";
    heading.innerHTML = `
        <div class=" text-headline-md font-headline-md text-primary font-bold">
            ${rowHeadings[index].title}
        </div>
        <p class="text-body-md text-on-surface-variant">
            ${rowHeadings[index].subtitle}
        </p>
    `;
    return heading;
}

/* =========================================
   BUILD ROWS & RESTRICT DATA TO MIDDLE ROW
========================================= */

const activeCarousel = document.querySelector(".carousel-wrapper");
const carouselParentRow = activeCarousel?.parentElement;

if (activeCarousel && carouselParentRow) {
    // Clean up any existing injected headings
    activeCarousel.querySelectorAll(".row-heading").forEach((el) => el.remove());

    // 1. TOP HOSPITALS (Row 0 - Heading only, no cards/scrolling)
    const topHospitalsRow = document.createElement("div");
    topHospitalsRow.className = "w-full mb-10";
    topHospitalsRow.appendChild(createRowHeading(0));
    
    const topPlaceholder = document.createElement("div");
    topPlaceholder.className = "p-6 rounded-2xl border border-dashed border-outline-variant/60 text-on-surface-variant text-label-md text-center bg-white/40";
    // topPlaceholder.textContent = "No top hospitals featured currently.";
    topHospitalsRow.appendChild(topPlaceholder);

    carouselParentRow.insertAdjacentElement("beforebegin", topHospitalsRow);

    // 2. HOSPITALS ACROSS INDIA (Row 1 - Contains the actual carousel data & slider)
    activeCarousel.prepend(createRowHeading(1));

    // 3. DIAGNOSTIC CENTRE AND PHARMACY (Row 2 - Heading only, no cards/scrolling)
    const diagnosticRow = document.createElement("div");
    diagnosticRow.className = "w-full mt-12";
    diagnosticRow.appendChild(createRowHeading(2));

    const diagPlaceholder = document.createElement("div");
    diagPlaceholder.className = "p-6 rounded-2xl border border-dashed border-outline-variant/60 text-on-surface-variant text-label-md text-center bg-white/40";
    // diagPlaceholder.textContent = "Diagnostic centres and pharmacies coming soon.";
    diagnosticRow.appendChild(diagPlaceholder);

    carouselParentRow.insertAdjacentElement("afterend", diagnosticRow);
}

/* =========================================
   ARROW SCROLLING (Hospitals across India only)
========================================= */

const cardScrollAmount = 444;

if (activeCarousel) {
    const slider = activeCarousel.querySelector(".auto-scroll");
    const nextBtn = activeCarousel.querySelector(".hospital-arrow-right");
    const prevBtn = activeCarousel.querySelector(".hospital-arrow-left");

    let manualOffset = 0;
    let moveTimer;

    function moveHospitalSlider(direction) {
        if (!slider) {
            return;
        }

        clearTimeout(moveTimer);
        slider.classList.add("is-moving");

        manualOffset += direction * cardScrollAmount;
        slider.style.setProperty("--manual-offset", `${manualOffset}px`);

        moveTimer = setTimeout(() => {
            slider.classList.remove("is-moving");
        }, 650);
    }

    /* NEXT */
    nextBtn?.addEventListener("click", () => {
        moveHospitalSlider(-1);
    });

    /* PREVIOUS */
    prevBtn?.addEventListener("click", () => {
        moveHospitalSlider(1);
    });
}

/* =========================================
   STICKY HEADER SHADOW
========================================= */

window.addEventListener("scroll", () => {
    const nav = document.querySelector("nav");
    if (!nav) {
        return;
    }

    if (window.scrollY > 20) {
        nav.classList.add("shadow-md");
        nav.classList.remove("shadow-sm");
    } else {
        nav.classList.add("shadow-sm");
        nav.classList.remove("shadow-md");
    }
});