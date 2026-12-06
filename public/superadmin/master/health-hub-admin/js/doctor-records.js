async function initializeDoctorRecordsSection() {
    const tbody =
        document.getElementById("doctorRecordsTableBody") ||
        document.querySelector(".section-card .table-wrapper table tbody");

    if (!tbody) {
        console.error("Doctor Records: table body not found.");
        return;
    }

    const searchInput =
        document.getElementById("doctorRecordsSearch") ||
        document.querySelector(".section-card .search-wrapper input");

    const searchButton =
        document.getElementById("searchDoctorRecordsBtn") ||
        document.querySelector(".section-card .search-wrapper button");

    function escapeHtml(value) {
        return String(value ?? "").replace(/[&<>"']/g, function (char) {
            return {
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#039;"
            }[char];
        });
    }

    function photoUrl(path) {
        if (!path) return "images/doctor.png";

        if (
            /^(https?:)?\/\//i.test(path) ||
            path.startsWith("/") ||
            path.startsWith("../")
        ) {
            return path;
        }

        return "../" + path.replace(/^\/+/, "");
    }

    let doctors = [];

    function renderDoctors() {
        const query = (searchInput?.value || "").trim().toLowerCase();

        const filtered = doctors.filter(function (doctor) {
            return [
                doctor.doctor_name,
                doctor.choice_id,
                doctor.mobile_number,
                doctor.medical_registration_number,
                doctor.department
            ].some(function (value) {
                return String(value || "").toLowerCase().includes(query);
            });
        });

        if (filtered.length === 0) {
            tbody.innerHTML =
                '<tr><td colspan="8" style="text-align:center;padding:24px;">No doctors found.</td></tr>';
            return;
        }

        tbody.innerHTML = filtered.map(function (doctor, index) {
            const status = doctor.availability || "Available";

            let badgeClass = "";

            if (status === "Available") {
                badgeClass = "success";
            } else if (status === "On Leave") {
                badgeClass = "warning";
            }

            const experience =
                doctor.experience_years !== null &&
                doctor.experience_years !== undefined &&
                doctor.experience_years !== ""
                    ? doctor.experience_years + " Years"
                    : "—";

            const associationId = doctor.association_id;

            return `
                <tr>
                    <td>${index + 1}</td>
                    <td>
                        <img
                            src="${escapeHtml(photoUrl(doctor.profile_photo))}"
                            class="table-image"
                            alt="Doctor"
                            onerror="this.onerror=null;this.style.display='none'">
                    </td>
                    <td>${escapeHtml(doctor.doctor_name || "Name not provided")}</td>
                    <td>${escapeHtml(doctor.department || "—")}</td>
                    <td>${escapeHtml(doctor.qualification || "—")}</td>
                    <td>${escapeHtml(experience)}</td>
                    <td>
                        <span class="badge ${badgeClass}">
                            ${escapeHtml(status)}
                        </span>
                    </td>
                    <td>
                        <button
                            type="button"
                            class="action-btn delete"
                            data-delete-doctor="${escapeHtml(associationId ?? "")}"
                            title="Remove doctor"
                            ${associationId == null ? "disabled" : ""}>
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>`;
        }).join("");
    }

async function parseJsonResponse(response, apiName) {
    const responseText = await response.text();
    const cleanedText = responseText
        .replace(/^\uFEFF/, "")
        .trim();

    try {
        return JSON.parse(cleanedText);
    } catch (error) {
        console.error(apiName + " raw response:", responseText);
        console.error("JSON parsing error:", error);
        throw new Error(apiName + " returned invalid JSON. Check its PHP file.");
    }
}

    async function loadDoctors() {
        tbody.innerHTML =
            '<tr><td colspan="8" style="text-align:center;padding:24px;">Loading doctor records...</td></tr>';

        try {
            if (typeof getHospitalRegistrationNumber !== "function") {
                throw new Error(
                    "getHospitalRegistrationNumber() is unavailable."
                );
            }

            const registrationNumber =
                await getHospitalRegistrationNumber();

            if (!registrationNumber) {
                throw new Error(
                    "Hospital registration number is unavailable."
                );
            }

            const url = new URL(
                "api/doctors/list.php",
                window.location.href
            );

            url.searchParams.set(
                "registration_number",
                String(registrationNumber).trim()
            );

            const response = await fetch(url.toString(), {
                method: "GET",
                credentials: "same-origin",
                cache: "no-store",
                headers: {
                    Accept: "application/json"
                }
            });

            const result = await parseJsonResponse(
                response,
                "Doctor list API"
            );

            if (!response.ok || result.success !== true) {
                throw new Error(
                    result.message || "Could not load doctor records."
                );
            }

            doctors = Array.isArray(result.data) ? result.data : [];
            renderDoctors();

            console.log("Doctor Records loaded:", doctors.length);
        } catch (error) {
            console.error("Doctor Records loading failed:", error);

            tbody.innerHTML =
                '<tr><td colspan="8" style="text-align:center;padding:24px;">' +
                escapeHtml(error.message || "Failed to load doctor records.") +
                "</td></tr>";
        }
    }

    if (searchButton && searchButton.dataset.searchBound !== "true") {
        searchButton.dataset.searchBound = "true";
        searchButton.addEventListener("click", renderDoctors);
    }

    if (searchInput && searchInput.dataset.searchBound !== "true") {
        searchInput.dataset.searchBound = "true";
        searchInput.addEventListener("input", renderDoctors);
    }

    if (tbody.dataset.doctorRecordsClickBound !== "true") {
        tbody.dataset.doctorRecordsClickBound = "true";

        tbody.addEventListener("click", async function (event) {
            const button = event.target.closest("[data-delete-doctor]");

            if (!button || button.disabled) return;

            const associationId = button.dataset.deleteDoctor;

            if (!associationId) {
                alert("Association ID is missing. Cannot remove this doctor.");
                return;
            }

            if (!confirm("Are you sure you want to remove this doctor from your hospital?")) {
                return;
            }

            button.disabled = true;

            try {
                const apiUrl = new URL(
                    "api/doctors/delete.php",
                    window.location.href
                );

                const response = await fetch(apiUrl.toString(), {
                    method: "POST",
                    credentials: "same-origin",
                    headers: {
                        "Content-Type": "application/json",
                        Accept: "application/json"
                    },
                    body: JSON.stringify({
                        association_id: associationId
                    })
                });

                const result = await parseJsonResponse(
                    response,
                    "Doctor delete API"
                );

                if (!response.ok || result.success !== true) {
                    throw new Error(
                        result.message || "Failed to remove doctor."
                    );
                }

                await loadDoctors();

                alert(result.message || "Doctor removed successfully.");
            } catch (error) {
                console.error("Delete doctor error:", error);

                alert(error.message || "Could not connect to the delete API.");

                button.disabled = false;
            }
        });
    }

    await loadDoctors();
}

document.addEventListener("DOMContentLoaded", function () {
    initializeDoctorRecordsSection();
});
