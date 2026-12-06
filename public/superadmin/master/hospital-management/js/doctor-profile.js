
/* ==========================================
   INITIALIZE AND LOAD REAL DOCTOR PROFILE
========================================== */

function initDoctorProfile() {
    loadDoctorProfile();
}

async function loadDoctorProfile() {
    try {
        const response = await fetch(
            '/master/api/doctor-my-profile.php',
            {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                },
                cache: 'no-store'
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || 'Unable to load profile.'
            );
        }

        const data = result.data || {};
        const user = data.user || {};
        const profile = data.profile || {};
        const related = data.related || {};

        // Return the first available field from a record.
        function field(record, names) {
            if (!record || typeof record !== 'object') {
                return '';
            }

            for (const name of names) {
                const value = record[name];

                if (
                    value !== null &&
                    value !== undefined &&
                    String(value).trim() !== ''
                ) {
                    return value;
                }
            }

            return '';
        }

        // Return the first non-empty related record field.
        function relatedField(table, names) {
            const records = related[table] || [];

            for (const record of records) {
                const value = field(record, names);

                if (value !== '') {
                    return value;
                }
            }

            return '';
        }

        function relatedRows(table) {
            return Array.isArray(related[table])
                ? related[table]
                : [];
        }

        // PERSONAL INFORMATION
        const firstName = field(profile, ['first_name']);
        const middleName = field(profile, ['middle_name']);
        const lastName = field(profile, ['last_name']);
        // PROFILE PHOTO
        const profilePhoto = field(profile, [
            'profile_photo',
            'profile_image',
            'profile_pic',
            'photo',
            'photo_url',
            'image'
        ]) || field(user, [
            'profile_photo',
            'profile_image',
            'profile_pic',
            'user_image',
            'photo',
            'image'
        ]);

        const fullName = [
            firstName,
            middleName,
            lastName
        ].filter(Boolean).join(' ');

        // AADHAAR
        const aadhaar = relatedField('user_aadhaar', [
            'aadhaar_number',
            'adhar_number',
            'aadhaar_no',
            'adhar_no',
            'user_adhar_no',
            'aadhar_number',
            'number'
        ]) || field(user, [
            'user_adhar_no',
            'aadhaar_number'
        ]);

        // ADDRESS
        
        // ADDRESS: build the current address from database fields
        const addressRecord = relatedRows('user_addressinfo')[0] || {};

        const address = [
            addressRecord.plot_no,
            addressRecord.building_name,
            addressRecord.colony,
            addressRecord.area,
            addressRecord.nearby,
            addressRecord.taluka,
            addressRecord.district,
            addressRecord.state,
            addressRecord.pincode
        ]
            .filter(value =>
                value !== null &&
                value !== undefined &&
                String(value).trim() !== ''
            )
            .join(', ') || field(user, ['per_address']) || '';


        // PAN AND OTHER DOCUMENTS
        const documents = relatedRows('user_documents');
        
        
const allDocuments = [];

function addDocument(label, number, image) {
    if (!number && !image) return;

    allDocuments.push({
        label,
        number: number || '',
        image: image || ''
    });
}

documents.forEach(record => {
    addDocument(
        'PAN Card',
        field(record, ['pan_number']),
        field(record, ['pan_image'])
    );

    addDocument(
        'Driving Licence',
        field(record, ['driving_license_number']),
        field(record, ['driving_license_image'])
    );

    addDocument(
        'Passport',
        field(record, ['passport_number']),
        field(record, ['passport_image'])
    );

    for (let i = 1; i <= 5; i++) {
        const suffix = i === 1 ? '' : String(i);

        const name = field(record, [
            'optional_document_name' + suffix
        ]);
        const number = field(record, [
            'optional_document_number' + suffix
        ]);
        const image = field(record, [
            'optional_document_image' + suffix
        ]);

        if (name || number || image) {
            addDocument(
                name || `Optional Document ${i}`,
                number,
                image
            );
        }
    }
});

// Also include Aadhaar card images from user_aadhaar.
relatedRows('user_aadhaar').forEach(record => {
    addDocument(
        'Aadhaar Front',
        '',
        field(record, ['aadhaar_front', 'aadhaar_front_image'])
    );

    addDocument(
        'Aadhaar Back',
        '',
        field(record, ['aadhaar_back', 'aadhaar_back_image'])
    );
});


        const panRecord = documents.find(record =>
            field(record, ['pan_number']) !== ''
        ) || {};

        const panNumber = field(panRecord, [
            'pan_number'
        ]);

        const panImage = field(panRecord, [
            'pan_image'
        ]);

        // LANGUAGES
        let languages = Array.isArray(data.languages_known)
            ? data.languages_known
            : [];

        if (languages.length === 0) {
            languages = relatedRows('user_languages').map(record =>
                field(record, [
                    'language_name',
                    'language',
                    'languages_known'
                ])
            ).filter(Boolean);
        }

        languages = languages.map(language => {
            if (typeof language === 'string') {
                return language;
            }

            return field(language, [
                'language_name',
                'language',
                'name'
            ]);
        }).filter(Boolean);

        // QUALIFICATIONS
        const qualifications = relatedRows('user_education')
            .map(record => ({
                qualification: field(record, [
                    'qualification',
                    'degree',
                    'education',
                    'course',
                    'qualification_name',
                    'education_name'
                ]),
                university: field(record, [
                    'board_university',
                    'university',
                    'board',
                    'institution',
                    'college_name',
                    'university_name'
                ]),
                year: field(record, [
                    'year_of_passing',
                    'passing_year',
                    'year',
                    'completion_year'
                ]),
                document: field(record, [
                    'document',
                    'document_path',
                    'certificate',
                    'certificate_path',
                    'education_document'
                ])
            }))
            .filter(item =>
                item.qualification ||
                item.university ||
                item.year
            );

        // PROFESSION
        
     
       
        // PROFESSION: read the JSON stored in the database
// PROFESSION: read latest JSON record
const professionRecords = relatedRows('user_professions');

let profession = {
    category: '',
    main: '',
    sub: ''
};

// Get latest database record
const latestProfessionRecord = [...professionRecords]
    .sort((a, b) => Number(b.id) - Number(a.id))[0];

if (latestProfessionRecord) {

    let items = latestProfessionRecord.professions;

    if (typeof items === 'string') {
        try {
            items = JSON.parse(items);
        } catch (error) {
            console.error('Invalid professions JSON:', error);
            items = [];
        }
    }

    if (Array.isArray(items)) {

        profession = {
            category: [...new Set(
                items.map(item => item.main_category).filter(Boolean)
            )].join(', '),

            main: [...new Set(
                items.map(item => item.profession).filter(Boolean)
            )].join(', '),

            sub: [...new Set(
                items.map(item =>
                    item.specialist || item.sub_category
                ).filter(Boolean)
            )].join(', ')
        };
    }
}

        // EXPERIENCE
      
        // EXPERIENCE: use actual database column names
        const experience = relatedRows('user_life_experiences')
            .map(record => ({
                type: field(record, [
                    'experience_type'
                ]),
                description: field(record, [
                    'company_description'
                ]),
                location: field(record, [
                    'county_town'
                ]),
                from: field(record, [
                    'from_date'
                ]),
                to: field(record, [
                    'to_date'
                ])
            }))
            .filter(item =>
                item.type ||
                item.description ||
                item.location ||
                item.from ||
                item.to
            );


        // CERTIFICATES: derive from actual stored documents.
        const certificates = documents
            .map(record => {
                const number = field(record, [
                    'pan_number',
                    'driving_license_number',
                    'passport_number',
                    'optional_document_number'
                ]);

                const name = field(record, [
                    'optional_document_name'
                ]);

                const image = field(record, [
                    'pan_image',
                    'driving_license_image',
                    'passport_image',
                    'optional_document_image'
                ]);

                if (!number && !name && !image) {
                    return '';
                }

                return name || (
                    number ? 'Document - ' + number : 'Document'
                );
            })
            .filter(Boolean);
            
        
        // SCHEDULE: fetch schedules from user_professions JSON
        
        // SCHEDULE: collect entries from all profession records
        let schedule = [];

        for (const record of relatedRows('user_professions')) {
            let schedules = record.schedules;

            if (typeof schedules === 'string') {
                try {
                    schedules = JSON.parse(schedules);
                } catch (error) {
                    console.error(
                        'Unable to parse schedules:',
                        error
                    );
                    continue;
                }
            }

            if (!Array.isArray(schedules)) {
                continue;
            }

            const entries = schedules.map(item => ({
                day: item.day || '',
                from: item.from_time || '',
                to: item.to_time || '',
                description: item.description || ''
            }));

            schedule.push(...entries);
        }

        // Avoid duplicate rows if multiple records contain
        // the same schedule entry.
        schedule = schedule.filter((item, index, items) =>
        
            items.findIndex(other =>
                other.day === item.day &&
                other.from === item.from &&
                other.to === item.to &&
                other.description === item.description
            ) === index
        );

    

        // Display only real data. Do not use demo schedules.
        const doctor = {
            choice_id: field(user, [
                'choice_id'
            ]) || field(profile, [
                'choice_id'
            ]),

            first_name: firstName,
            middle_name: middleName,
            last_name: lastName,
            
            profile_photo: profilePhoto,

            full_name: fullName
                ? (fullName.toLowerCase().startsWith('dr.')
                    ? fullName
                    : 'Dr. ' + fullName)
                : '',

            gender: field(profile, ['gender']),

            dob: field(profile, [
                'dob',
                'date_of_birth'
            ]),

            aadhaar: aadhaar,
            current_address: address,

            languages: languages,

            pan: {
                number: panNumber,
                image: panImage
            },
            
            documents: allDocuments,

            qualifications: qualifications,
            certificates: certificates,
            profession: profession,

            schedule: schedule,

            experience: experience
        };

        populateDoctorProfile(doctor);

        // Remove any static sample data that was left in
        // the HTML for document previews.
        const panPreview = document.querySelector(
            '#doctorPanImage'
        );

        if (panPreview && panImage) {
            panPreview.src = panImage;
        }

        console.log('Doctor profile loaded successfully.');

    } catch (error) {
        console.error('Doctor profile loading error:', error);

        const nameElement = document.getElementById(
            'doctorProfileName'
        );

        if (nameElement) {
            nameElement.textContent =
                'Unable to load profile. Please refresh.';
        }
    }
}


/* ==========================================
   FORMAT DATE: YYYY-MM-DD TO DD-MM-YYYY
========================================== */
/* ==========================================
   FORMAT DOB: DD-MM-YYYY
========================================== */

function formatDoctorDate(dateValue) {

    if (!dateValue) {
        return '';
    }

    const value = String(dateValue).trim();

    // Handle YYYY-MM-DD or YYYY-MM-DD HH:MM:SS
    let match = value.match(/^(\d{4})-(\d{2})-(\d{2})/);

    if (match) {
        return `${match[3]}-${match[2]}-${match[1]}`;
    }

    // Handle DD/MM/YYYY
    match = value.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);

    if (match) {
        return `${match[1]}-${match[2]}-${match[3]}`;
    }

    // Handle DD-MM-YYYY (already formatted)
    match = value.match(/^(\d{2})-(\d{2})-(\d{4})$/);

    if (match) {
        return value;
    }

    // Return original value if format is unknown.
    return value;
}

/* ==========================================
   DISPLAY DOCTOR PROFILE PHOTO
========================================== */

function setDoctorProfilePhoto(photoPath) {

    const image = document.getElementById('doctorProfilePhoto');
    const placeholder = document.getElementById('doctorPhotoPlaceholder');

    if (!image || !placeholder) {
        return;
    }

    image.style.display = 'none';
    placeholder.style.display = 'flex';

    if (!photoPath) {
        return;
    }

    const path = String(photoPath).trim();

    const imageUrl = /^https?:\/\//i.test(path)
        ? path
        : new URL(
            path.replace(/^\/+/, ''),
            'https://livtara.in/'
        ).href;

    image.onload = function () {
        image.style.display = 'block';
        placeholder.style.display = 'none';
    };

    image.onerror = function () {
        image.style.display = 'none';
        placeholder.style.display = 'flex';
    };

    image.src = imageUrl;
}

/* ==========================================================
                    POPULATE PROFILE
========================================================== */

function populateDoctorProfile(
    doctor
){

    setProfileText(
        "doctorProfileName",
        doctor.full_name
    );
    
        setDoctorProfilePhoto(
        doctor.profile_photo
    );

    setProfileText(
        "doctorProfileProfession",
        doctor.profession.main
    );


    setProfileText(
        "doctorProfileChoiceId",
        doctor.choice_id
    );


    setProfileText(
        "doctorFirstName",
        doctor.first_name
    );


    setProfileText(
        "doctorMiddleName",
        doctor.middle_name
    );


    setProfileText(
        "doctorLastName",
        doctor.last_name
    );


    setProfileText(
        "doctorGender",
        doctor.gender
    );


    setProfileText(
        "doctorDob",
        formatDoctorDate(doctor.dob)
    );


    setProfileText(
        "doctorAadhaar",
        maskDoctorAadhaar(
            doctor.aadhaar
        )
    );


    setProfileText(
        "doctorAddress",
        doctor.current_address
    );


    setProfileText(
        "doctorPanNumber",
        doctor.pan.number
    );


    setProfileText(
        "doctorProfessionCategory",
        doctor.profession.category
    );


    setProfileText(
        "doctorMainProfession",
        doctor.profession.main
    );


    setProfileText(
        "doctorSubProfession",
        doctor.profession.sub
    );


    renderLanguages(
        doctor.languages
    );


    renderQualifications(
        doctor.qualifications
    );


    renderCertificates(
        doctor.certificates
    );
    
    renderAllDocuments(
    doctor.documents
    );

    renderSchedule(
        doctor.schedule
    );


    renderExperience(
        doctor.experience
    );
    


}


/* ==========================================================
                    LANGUAGES
========================================================== */

function renderLanguages(
    languages
){

    const container =
        document.getElementById(
            "doctorLanguages"
        );


    if(!container){

        return;

    }


    container.innerHTML = "";


    if(
        !languages ||
        languages.length === 0
    ){

        container.innerHTML =
            `<span class="hm-profile-empty">
                No languages available
            </span>`;

        return;

    }


    languages.forEach(
        function(language){

            const tag =
                document.createElement("span");


            tag.className =
                "hm-profile-language";


            tag.textContent =
                language;


            container.appendChild(
                tag
            );

        }
    );

}


/* ==========================================================
                    QUALIFICATIONS
========================================================== */

function renderQualifications(
    qualifications
){

    const tbody =
        document.getElementById(
            "doctorQualificationTable"
        );


    if(!tbody){

        return;

    }


    tbody.innerHTML = "";


    if(
        !qualifications ||
        qualifications.length === 0
    ){

        tbody.innerHTML = `
            <tr>
                <td
                    colspan="5"
                    class="hm-profile-empty-row"
                >
                    No qualification records available.
                </td>
            </tr>
        `;

        return;

    }


    qualifications.forEach(
        function(item, index){

            const row =
                document.createElement("tr");


            row.innerHTML = `

                <td>
                    ${index + 1}
                </td>

                <td>
                    <strong>
                        ${escapeProfileHtml(
                            item.qualification
                        )}
                    </strong>
                </td>

                <td>
                    ${escapeProfileHtml(
                        item.university
                    )}
                </td>

                <td>
                    ${escapeProfileHtml(
                        item.year
                    )}
                </td>

                <td>

                    <button
                        type="button"
                        class="hm-profile-view-button"
                    >

                        <i class="fa-regular fa-eye"></i>

                        View

                    </button>

                </td>

            `;


            tbody.appendChild(
                row
            );

        }
    );

}


/* ==========================================================
                    CERTIFICATES
========================================================== */

function renderCertificates(
    certificates
){

    const container =
        document.getElementById(
            "doctorCertificates"
        );


    if(!container){

        return;

    }


    container.innerHTML = "";


    if(
        !certificates ||
        certificates.length === 0
    ){

        container.innerHTML = `
            <div class="hm-profile-empty">
                No certificates available.
            </div>
        `;

        return;

    }


    certificates.forEach(
        function(certificate){

            const card =
                document.createElement("div");


            card.className =
                "hm-profile-certificate-card";


            card.innerHTML = `

                <div class="hm-profile-certificate-icon">

                    <i class="fa-solid fa-certificate"></i>

                </div>

                <strong>
                    ${escapeProfileHtml(
                        certificate
                    )}
                </strong>

                <button
                    type="button"
                    class="hm-profile-view-button"
                >

                    <i class="fa-regular fa-eye"></i>

                    View Certificate

                </button>

            `;


            container.appendChild(
                card
            );

        }
    );

}



function renderAllDocuments(documents) {
    const container = document.getElementById('doctorAllDocuments');

    if (!container) return;

    container.replaceChildren();

    if (!Array.isArray(documents) || documents.length === 0) {
        const empty = document.createElement('p');
        empty.textContent = 'No documents available.';
        container.appendChild(empty);
        return;
    }

    const fileBase = 'https://livtara.in/';

    documents.forEach(doc => {
        const card = document.createElement('div');
        card.className = 'hm-profile-document-card';

        const header = document.createElement('div');
        header.className = 'hm-profile-section-header';

        const iconBox = document.createElement('div');
        iconBox.className = 'hm-profile-section-icon';

        const icon = document.createElement('i');
        icon.className = 'fa-regular fa-id-card';
        iconBox.appendChild(icon);

        const headingBox = document.createElement('div');

        const heading = document.createElement('h3');
        heading.textContent = doc.label || 'Document';

        const subtitle = document.createElement('p');
        subtitle.textContent = 'Uploaded document information.';

        headingBox.append(heading, subtitle);
        header.append(iconBox, headingBox);
        card.appendChild(header);

        const divider = document.createElement('div');
        divider.className = 'hm-profile-divider';
        card.appendChild(divider);

        if (doc.number) {
            const numberBox = document.createElement('div');
            numberBox.className = 'hm-profile-document-number-box';

            const label = document.createElement('span');
            label.textContent = 'DOCUMENT NUMBER';

            const number = document.createElement('strong');
            number.textContent = doc.number;

            numberBox.append(label, number);
            card.appendChild(numberBox);
        }

        const preview = document.createElement('div');
        preview.className = 'hm-profile-document-preview';

        
        if (doc.image) {
            const path = String(doc.image).trim();

            const imageUrl = /^https?:\/\//i.test(path)
                ? path
                : new URL(
                    path.replace(/^\/+/, ''),
                    'https://livtara.in/'
                  ).href;
        
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'hm-profile-view-button';
        
            const eye = document.createElement('i');
            eye.className = 'fa-regular fa-eye';
        
            button.append(eye, document.createTextNode(' View Document'));
        
           
            button.addEventListener('click', function (event) {
                event.preventDefault();
            
                console.log('1. View Document button clicked');
            
                console.log('2. Document URL:', imageUrl);
            
                console.log(
                    '3. Popup function:',
                    typeof window.showDocumentPopup
                );
            
                if (typeof window.showDocumentPopup !== 'function') {
                    alert('Popup function is not available. Please refresh the page.');
                    return;
                }
            
                window.showDocumentPopup(
                    imageUrl,
                    doc.label || 'Document'
                );
            });

        
            preview.appendChild(button);
        
        } else {
            const message = document.createElement('p');
            message.textContent = 'No document image available.';
            preview.appendChild(message);
        }


        card.appendChild(preview);
        container.appendChild(card);
    });
}



/* ==========================================================
                    SCHEDULE
========================================================== */

function renderSchedule(
    schedule
){

    const tbody =
        document.getElementById(
            "doctorScheduleTable"
        );


    if(!tbody){

        return;

    }


    tbody.innerHTML = "";


    if(
        !schedule ||
        schedule.length === 0
    ){

        tbody.innerHTML = `
            <tr>
                <td
                    colspan="5"
                    class="hm-profile-empty-row"
                >
                    No schedule records available.
                </td>
            </tr>
        `;

        return;

    }


    schedule.forEach(
        function(item, index){

            const row =
                document.createElement("tr");


            row.innerHTML = `

                <td>
                    ${index + 1}
                </td>

                <td>
                    <strong>
                        ${escapeProfileHtml(
                            item.day
                        )}
                    </strong>
                </td>

                <td>
                    ${escapeProfileHtml(
                        item.from
                    )}
                </td>

                <td>
                    ${escapeProfileHtml(
                        item.to
                    )}
                </td>

                <td>
                    ${escapeProfileHtml(
                        item.description
                    )}
                </td>

            `;


            tbody.appendChild(
                row
            );

        }
    );

}


/* ==========================================================
                    EXPERIENCE
========================================================== */

function renderExperience(
    experience
){

    const tbody =
        document.getElementById(
            "doctorExperienceTable"
        );


    if(!tbody){

        return;

    }


    tbody.innerHTML = "";


    if(
        !experience ||
        experience.length === 0
    ){

        tbody.innerHTML = `
            <tr>
                <td
                    colspan="5"
                    class="hm-profile-empty-row"
                >
                    No experience records available.
                </td>
            </tr>
        `;

        return;

    }


    experience.forEach(
        function(item, index){

            const row =
                document.createElement("tr");


            row.innerHTML = `

                <td>
                    ${index + 1}
                </td>

                <td>
                    <strong>
                        ${escapeProfileHtml(
                            item.description
                        )}
                    </strong>
                </td>

                <td>
                    ${escapeProfileHtml(
                        item.location
                    )}
                </td>

                <td>
                    ${escapeProfileHtml(
                        item.from
                    )}
                </td>

                <td>
                    ${escapeProfileHtml(
                        item.to
                    )}
                </td>

            `;


            tbody.appendChild(
                row
            );

        }
    );

}


/* ==========================================================
                    AADHAAR MASK
========================================================== */

function maskDoctorAadhaar(
    aadhaar
){

    if(!aadhaar){

        return "—";

    }


    const value =
        String(aadhaar)
            .replace(/\s/g, "");


    if(
        value.length < 4
    ){

        return "XXXX XXXX XXXX";

    }


    return (
        "XXXX XXXX " +
        value.slice(-4)
    );

}


/* ==========================================================
                    SAFE TEXT
========================================================== */

function setProfileText(
    id,
    value
){

    const element =
        document.getElementById(id);


    if(!element){

        return;

    }


    element.textContent =
        value || "—";

}


/* ==========================================================
                    HTML ESCAPE
========================================================== */

function escapeProfileHtml(
    value
){

    if(
        value === null ||
        value === undefined
    ){

        return "";

    }


    return String(value)

        .replace(
            /&/g,
            "&amp;"
        )

        .replace(
            /</g,
            "&lt;"
        )

        .replace(
            />/g,
            "&gt;"
        )

        .replace(
            /"/g,
            "&quot;"
        )

        .replace(
            /'/g,
            "&#039;"
        );

}


/* ==========================================
   START PROFILE LOADING
========================================== */

if (document.readyState === 'loading') {
    document.addEventListener(
        'DOMContentLoaded',
        initDoctorProfile
    );
} else {
    initDoctorProfile();
}



function showDocumentPopup(imageUrl, title) {
    let modal = document.getElementById('documentImageModal');

    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'documentImageModal';
        modal.className = 'hm-document-modal';

        modal.innerHTML = `
            <div class="hm-document-modal-content">
                <div class="hm-document-modal-header">
                    <h3 id="documentModalTitle">Document Preview</h3>
                    <button type="button"
                            class="hm-document-close"
                            aria-label="Close">&times;</button>
                </div>

                <div class="hm-document-modal-body">
                    <div class="hm-document-loading">Loading document...</div>
                    <img id="documentModalImage"
                         alt="Document preview"
                         style="display:none;">
                    <p id="documentModalError" style="display:none;">
                        Unable to load this image. Please check the document URL.
                    </p>
                </div>
            </div>
        `;

        document.body.appendChild(modal);

        modal.querySelector('.hm-document-close').addEventListener(
            'click',
            () => modal.style.display = 'none'
        );

        modal.addEventListener('click', event => {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                modal.style.display = 'none';
            }
        });
    }

    const image = modal.querySelector('#documentModalImage');
    const loading = modal.querySelector('.hm-document-loading');
    const error = modal.querySelector('#documentModalError');

    modal.querySelector('#documentModalTitle').textContent = title;

    image.style.display = 'none';
    error.style.display = 'none';
    loading.style.display = 'block';

    image.onload = () => {
        loading.style.display = 'none';
        error.style.display = 'none';
        image.style.display = 'block';
    };

    image.onerror = () => {
        loading.style.display = 'none';
        image.style.display = 'none';
        error.style.display = 'block';
    };


modal.style.display = 'flex';
modal.style.position = 'fixed';
modal.style.inset = '0';
modal.style.zIndex = '999999';
modal.style.background = 'rgba(0, 0, 0, 0.65)';
modal.style.alignItems = 'center';
modal.style.justifyContent = 'center';
modal.style.padding = '15px';
modal.style.boxSizing = 'border-box';

const popup = modal.querySelector('.hm-document-modal-content');

popup.style.width = 'min(500px, 92vw)';
popup.style.maxWidth = '500px';
popup.style.maxHeight = '85vh';
popup.style.overflow = 'auto';
popup.style.position = 'relative';
popup.style.margin = 'auto';

const closeBtn = modal.querySelector('.hm-document-close');

closeBtn.style.display = 'flex';
closeBtn.style.alignItems = 'center';
closeBtn.style.justifyContent = 'center';
closeBtn.style.width = '36px';
closeBtn.style.height = '36px';
closeBtn.style.flexShrink = '0';
closeBtn.style.fontSize = '30px';
closeBtn.style.color = '#222';
closeBtn.style.cursor = 'pointer';
closeBtn.style.position = 'relative';
closeBtn.style.zIndex = '10';

image.style.maxWidth = '100%';
image.style.maxHeight = '58vh';
image.style.width = 'auto';
image.style.height = 'auto';
image.style.objectFit = 'contain';

image.src = imageUrl;

}

window.showDocumentPopup = showDocumentPopup;