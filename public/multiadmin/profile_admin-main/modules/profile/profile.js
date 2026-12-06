/* ===================================
   PAGINATION VARIABLES
=================================== */

let currentPage = 1;
const pageSize = 20;

let filteredUsers = [];

/* ===================================
   DUMMY DATA
=================================== */

let profileUsers = [];

// for(let i = 1; i <= 1000; i++){

// profileUsers.push({

//     id: `USR${String(i).padStart(3,"0")}`,

//     aadhaar: `12345678${String(i).padStart(4,"0")}`,

//     firstName: `First${i}`,

//     middleName: `Middle${i}`,

//     lastName: `Last${i}`,

//     email: `user${i}@mail.com`,

//     contact: `987654${String(i).padStart(4,"0")}`,

//     fatherName: `Father ${i}`,

//     motherName: `Mother ${i}`,

//     husbandName:
//         i % 2 === 1 && i % 3 === 0
//             ? `Husband ${i}`
//             : "-",

//     wifeName:
//         i % 2 === 0 && i % 3 === 0
//             ? `Wife ${i}`
//             : "-",

//     gender:
//         i % 2 === 0
//             ? "Male"
//             : "Female",

//     age: 25 + (i % 10),

//     dob: "15-Jan-1998",

//     timeOfBirth: "08:30 AM",

//     placeOfBirth: "Nagpur",

//     hospitalName: "City Hospital",

//     maritalStatus:
//         i % 3 === 0
//             ? "Married"
//             : "Single",

//     marriageDate:
//         i % 3 === 0
//             ? "12-Feb-2022"
//             : "Not Applicable"

// });

// }
// filteredUsers = [...profileUsers];
// function initializeProfileModule(){

//     showLoader();

//     setTimeout(
//         () => {

//             renderProfileTable();

//             hideLoader();

//         },
//         500
//     );

//     attachFilterEvents();

//     attachPaginationEvents();

//     attachModalEvents();

// }
filteredUsers = [...profileUsers];

async function loadUsers(){

    const response =
        await fetch("get_users.php");

    profileUsers =
        await response.json();

    filteredUsers =
        [...profileUsers];

    renderProfileTable();

    hideLoader();

}

function initializeProfileModule(){

    showLoader();

    loadUsers();

    attachFilterEvents();

    attachPaginationEvents();

    attachModalEvents();

}

/* ===================================
   CLOSE MODAL
=================================== */

function closeProfileModal(){
    document.body.style.overflow = "";

    const modal =
        document.getElementById(
            "profileModal"
        );

    modal.style.display =
        "none";
        

}
document.addEventListener(
    "DOMContentLoaded",
    () => {

        initializeProfileModule();

    }
);
function renderProfileTable(){

    const tableBody =
        document.getElementById(
            "profileTableBody"
        );

    if(!tableBody) return;

    tableBody.innerHTML = "";

    const startIndex =
        (currentPage - 1) * pageSize;

    const endIndex =
        startIndex + pageSize;

    const users =
        filteredUsers.slice(
            startIndex,
            endIndex
        );

    if(users.length === 0){

        tableBody.innerHTML = `
            <tr>
                <td colspan="9"
                    class="empty-state">

                    No Users Found

                </td>
            </tr>
        `;

        return;
    }

    users.forEach(
        (user,index) => {

            tableBody.innerHTML += `

                <tr data-user-id="${user.id}">

                    <td>
                        ${startIndex + index + 1}
                    </td>

                    <td>${user.id}</td>

                    <td>${user.firstName}</td>

                    <td>${user.middleName}</td>

                    <td>${user.lastName}</td>

                    <td>${user.email}</td>

                    <td>${user.aadhaar}</td>

                    <td>${user.contact}</td>
                        <td>

                            <button
                                class="view-btn"
                                data-user-id="${user.id}">

                                View

                            </button>

                        </td>

                </tr>

            `;
        }
    );
attachViewButtonEvents();

attachRowSelectionEvents();

updatePaginationInfo();

renderPaginationNumbers();

}
function attachViewButtonEvents(){

    const viewButtons =
        document.querySelectorAll(
            ".view-btn"
        );

    viewButtons.forEach(
        button => {

            button.addEventListener(
                "click",
                () => {

                    const userId =
                        button.dataset.userId;

                    openProfileModal(
                        userId
                    );

                }
            );

        }
    );

}
/* ===================================
   ROW SELECTION
=================================== */

function attachRowSelectionEvents(){

    const rows =
        document.querySelectorAll(
            "#profileTableBody tr"
        );

    rows.forEach(row=>{

        row.addEventListener(
            "click",
            function(event){

                if(
                    event.target.closest(".view-btn")
                ){
                    return;
                }

                this.classList.toggle(
                    "selected-row"
                );

            }
        );

    });

}
function updatePaginationInfo(){

    const info =
        document.querySelector(
            ".pagination-info"
        );

    const totalUsers =
        filteredUsers.length;

    const start =
        totalUsers === 0
            ? 0
            : ((currentPage - 1) * pageSize) + 1;

    const end =
        Math.min(
            currentPage * pageSize,
            totalUsers
        );

    if(info){

        info.textContent =
            `Showing ${start} - ${end} of ${totalUsers} Users`;

    }

}
function applyFilters(){

    const searchValue =
        document.getElementById(
            "profileSearch"
        ).value
        .toLowerCase()
        .trim();

    const sortBy =
        document.getElementById(
            "sortBy"
        ).value;

    const sortOrder =
        document.getElementById(
            "sortOrder"
        ).value;

    filteredUsers =
        profileUsers.filter(
            user => {

                return (

                    String(user.id || "")
                        .toLowerCase()
                        .includes(searchValue)
                
                    ||
                
                    String(user.firstName || "")
                        .toLowerCase()
                        .includes(searchValue)
                
                    ||
                
                    String(user.middleName || "")
                        .toLowerCase()
                        .includes(searchValue)
                
                    ||
                
                    String(user.lastName || "")
                        .toLowerCase()
                        .includes(searchValue)
                
                    ||
                
                    String(user.email || "")
                        .toLowerCase()
                        .includes(searchValue)
                
                    ||
                
                    String(user.contact || "")
                        .toLowerCase()
                        .includes(searchValue)
                
                    ||
                
                    String(user.aadhaar || "")
                        .toLowerCase()
                        .includes(searchValue)
                
                );

            }
        );

    if(sortBy){

        filteredUsers.sort(
            (a,b) => {

                let valueA =
                    a[sortBy] || "";

                let valueB =
                    b[sortBy] || "";

                valueA =
                    valueA
                    .toString()
                    .toLowerCase();

                valueB =
                    valueB
                    .toString()
                    .toLowerCase();

                if(sortOrder === "asc"){

                    return valueA.localeCompare(
                        valueB
                    );

                }

                return valueB.localeCompare(
                    valueA
                );

            }
        );

    }

    currentPage = 1;

    renderProfileTable();

}
function openProfileModal(userId){

    const user =
        profileUsers.find(
            item =>
            item.id === userId
        );

    if(!user) return;

    const modal =
        document.getElementById(
            "profileModal"
        );

    const modalBody =
        document.getElementById(
            "profileModalBody"
        );

        modalBody.innerHTML = `

        <div class="details-grid">

            <!-- TABLE DETAILS -->

            <div class="detail-item">
                <label>User ID</label>
                <span>${user.id}</span>
            </div>

            <div class="detail-item">
                <label>Aadhaar Number</label>
                <span>${user.aadhaar}</span>
            </div>

            <div class="detail-item">
                <label>First Name</label>
                <span>${user.firstName}</span>
            </div>

            <div class="detail-item">
                <label>Middle Name</label>
                <span>${user.middleName}</span>
            </div>

            <div class="detail-item">
                <label>Last Name</label>
                <span>${user.lastName}</span>
            </div>

            <div class="detail-item">
                <label>Email</label>
                <span>${user.email}</span>
            </div>

            <div class="detail-item">
                <label>Contact Number</label>
                <span>${user.contact}</span>
            </div>

            <!-- EXTRA DETAILS -->

            <div class="detail-item">
                <label>Father Name</label>
                <span>${user.fatherName}</span>
            </div>

            <div class="detail-item">
                <label>Mother Name</label>
                <span>${user.motherName}</span>
            </div>

            <div class="detail-item">
                <label>Husband Name</label>
                <span>${user.husbandName}</span>
            </div>

            <div class="detail-item">
                <label>Wife Name</label>
                <span>${user.wifeName}</span>
            </div>

            <div class="detail-item">
                <label>Gender</label>
                <span>${user.gender}</span>
            </div>

            <div class="detail-item">
                <label>Date Of Birth</label>
                <span>${user.dob}</span>
            </div>

            <div class="detail-item">
                <label>Age</label>
                <span>${user.age}</span>
            </div>

            <div class="detail-item">
                <label>Time Of Birth</label>
                <span>${user.timeOfBirth}</span>
            </div>

            <div class="detail-item">
                <label>Place Of Birth</label>
                <span>${user.placeOfBirth}</span>
            </div>

            <div class="detail-item">
                <label>Hospital Name</label>
                <span>${user.hospitalName}</span>
            </div>

            <div class="detail-item">
                <label>Marital Status</label>
                <span>${user.maritalStatus}</span>
            </div>

            <div class="detail-item">
                <label>Marriage Date</label>
                <span>${user.marriageDate}</span>
            </div>

        </div>

        `;

    modal.style.display = "flex";
    document.body.style.overflow = "hidden";

}
function attachFilterEvents(){

    const applyButton =
        document.getElementById(
            "applyProfileFilters"
        );

    if(applyButton){

        applyButton.addEventListener(
            "click",
            applyFilters
        );

    }

    const searchInput =
        document.getElementById(
            "profileSearch"
        );

    if(searchInput){

        searchInput.addEventListener(
            "keypress",
            event => {

                if(event.key === "Enter"){

                    applyFilters();

                }

            }
        );

    }

}
function attachPaginationEvents(){

    const previousButton =
        document.getElementById(
            "previousPage"
        );

    const nextButton =
        document.getElementById(
            "nextPage"
        );

    if(previousButton){

        previousButton.addEventListener(
            "click",
            () => {

                if(currentPage > 1){

                    currentPage--;

                    renderProfileTable();

                }

            }
        );

    }

    if(nextButton){

        nextButton.addEventListener(
            "click",
            () => {

                const totalPages =
                    Math.ceil(
                        filteredUsers.length /
                        pageSize
                    );

                if(currentPage < totalPages){

                    currentPage++;

                    renderProfileTable();

                }

            }
        );

    }

}
function attachModalEvents(){

    const closeButton =
        document.getElementById(
            "closeProfileModal"
        );

    if(closeButton){

        closeButton.addEventListener(
            "click",
            closeProfileModal
        );

    }

}

function renderPaginationNumbers(){

    const container =
        document.getElementById(
            "paginationNumbers"
        );

    if(!container) return;

    container.innerHTML = "";

    const totalPages =
        Math.ceil(
            filteredUsers.length /
            pageSize
        );

        const visiblePages = 3;

        let startPage = currentPage;

        let endPage =
            startPage + visiblePages - 1;

        /* Adjust when reaching the end */

        if(endPage > totalPages){

            endPage = totalPages;

            startPage =
                Math.max(
                    1,
                    endPage - visiblePages + 1
                );

        }

        for(
            let page = startPage;
            page <= endPage;
            page++
        ){

        const button =
            document.createElement(
                "button"
            );

        button.className =
            "page-number";

        if(page === currentPage){

            button.classList.add(
                "active"
            );

        }

        button.textContent =
            page;

        button.addEventListener(
            "click",
            ()=>{

                currentPage = page;

                renderProfileTable();

            }
        );

        container.appendChild(
            button
        );

    }

    if(endPage < totalPages){

        const dots =
            document.createElement(
                "span"
            );

        dots.className =
            "pagination-dots";

        dots.textContent =
            "...";

        container.appendChild(
            dots
        );

        const lastButton =
            document.createElement(
                "button"
            );

        lastButton.className =
            "page-number";

        lastButton.textContent =
            totalPages;

        lastButton.addEventListener(
            "click",
            ()=>{

                currentPage =
                    totalPages;

                renderProfileTable();

            }
        );

        container.appendChild(
            lastButton
        );

    }

}
function showLoader(){

    const loader =
        document.getElementById(
            "profileLoader"
        );

    if(loader){

        loader.style.display =
            "block";

    }

}

function hideLoader(){

    const loader =
        document.getElementById(
            "profileLoader"
        );

    if(loader){

        loader.style.display =
            "none";

    }

}