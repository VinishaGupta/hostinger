function showResponsibilities(language) {

    document.querySelectorAll('.responsibilities-content').forEach(section => {
        section.classList.remove('active');
    });

    document.querySelectorAll('.language-btn').forEach(button => {
        button.classList.remove('active-tab');
    });

    const selectedSection = document.getElementById(language);

    if (selectedSection) {
        selectedSection.classList.add('active');
    }

    const selectedButton = document.getElementById(language + 'Btn');

    if (selectedButton) {
        selectedButton.classList.add('active-tab');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    showResponsibilities('english');
});