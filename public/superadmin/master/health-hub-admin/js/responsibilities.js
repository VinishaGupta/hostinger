/* HOSPITAL RESPONSIBILITIES: registration-number based save/load */
const RESPONSIBILITIES_API = 'https://superadmin.livtara.in/master/health-hub-admin/api/Responsiblities';

async function initializeResponsibilities() {
    setupResponsibilityEditor('responsibilityEnglish');
    setupResponsibilityEditor('responsibilityHindi');
    setupResponsibilityEditor('responsibilityRegional');
    await loadSavedResponsibilities();
}

async function loadSavedResponsibilities() {
    const english = document.getElementById('responsibilityEnglish');
    const hindi = document.getElementById('responsibilityHindi');
    const regional = document.getElementById('responsibilityRegional');
    if (!english || !hindi || !regional) return;

    try {
        const response = await fetch(`${RESPONSIBILITIES_API}/get.php`, {
            method: 'GET', credentials: 'include', cache: 'no-store'
        });
        const result = await response.json();
        if (!response.ok || result.success !== true) {
            console.error('Failed to load responsibilities:', result);
            return;
        }
        if (!result.data) return;
        english.innerHTML = result.data.english ?? '';
        hindi.innerHTML = result.data.hindi ?? '';
        regional.innerHTML = result.data.regional ?? '';
        console.log('Responsibilities loaded for registration number:', result.registration_number);
    } catch (error) {
        console.error('Error loading responsibilities:', error);
    }
}

function addResponsibilitySection(editorId, language) {
    const editor = document.getElementById(editorId);
    if (!editor) return;
    const defaults = {
        en: ['New Heading', 'Write responsibility here'],
        hi: ['नया शीर्षक', 'यहाँ जिम्मेदारी लिखें'],
        mr: ['नवीन शीर्षक / ಹೊಸ ಶೀರ್ಷಿಕೆ / নতুন শিরোনাম', 'येथे जबाबदारी लिहा / ಇಲ್ಲಿ ಜವಾಬ್ದಾರಿಯನ್ನು ಬರೆಯಿರಿ / এখানে দায়িত্ব লিখুন']
    };
    const [heading, responsibility] = defaults[language] || defaults.en;
    editor.focus();
    editor.insertAdjacentHTML('beforeend', `<h3>${heading}</h3><ul><li>${responsibility}</li></ul><br>`);
}

function setupResponsibilityEditor(id) {
    const editor = document.getElementById(id);
    if (!editor || editor.dataset.responsibilitySetup === '1') return;
    editor.dataset.responsibilitySetup = '1';
    editor.addEventListener('keydown', function(e) {
        if (e.key !== 'Enter') return;
        const selection = window.getSelection();
        const node = selection && selection.anchorNode;
        const parent = node && (node.nodeType === 1 ? node : node.parentElement);
        if (parent && parent.closest && parent.closest('li') && editor.contains(parent)) {
            e.preventDefault();
            document.execCommand('insertHTML', false, '</li><li>');
        }
    });
}

document.addEventListener('click', async function(e) {
    const resetButton = e.target.closest('.responsibility-reset');
    if (resetButton) {
        if (!confirm('Clear all responsibilities?')) return;
        ['responsibilityEnglish', 'responsibilityHindi', 'responsibilityRegional'].forEach(id => {
            const editor = document.getElementById(id);
            if (editor) editor.innerHTML = '';
        });
        return;
    }

    const saveButton = e.target.closest('.save-responsibilities');
    if (!saveButton) return;

    const englishEditor = document.getElementById('responsibilityEnglish');
    const hindiEditor = document.getElementById('responsibilityHindi');
    const regionalEditor = document.getElementById('responsibilityRegional');
    if (!englishEditor || !hindiEditor || !regionalEditor) {
        alert('Responsibilities editor not found.');
        return;
    }

    const data = {
        english: englishEditor.innerHTML.trim(),
        hindi: hindiEditor.innerHTML.trim(),
        regional: regionalEditor.innerHTML.trim()
    };

    saveButton.disabled = true;
    try {
        const response = await fetch(`${RESPONSIBILITIES_API}/save.php`, {
            method: 'POST',
            credentials: 'include',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        const text = await response.text();
        let result;
        try { result = JSON.parse(text); }
        catch { throw new Error('API returned a non-JSON response: ' + text.slice(0, 250)); }

        if (!response.ok || result.success !== true) {
            console.error('Responsibilities save failed:', result);
            alert('Failed to save responsibilities: ' + (result.message || `HTTP ${response.status}`));
            return;
        }

        ['responsibilityEnglishData', 'responsibilityHindiData', 'responsibilityRegionalData'].forEach((id, i) => {
            const hidden = document.getElementById(id);
            if (hidden) hidden.value = [data.english, data.hindi, data.regional][i];
        });

        if (typeof showSuccessModal === 'function') {
            showSuccessModal([
                'Hospital responsibilities saved successfully.',
                `Saved for registration number ${result.registration_number}.`,
                'All three language versions have been stored.'
            ]);
        } else {
            alert('Hospital responsibilities saved successfully.');
        }
        console.log('Responsibilities saved:', result);
    } catch (error) {
        console.error('Responsibilities API error:', error);
        alert('Could not save responsibilities. Check the browser Console and Network tabs.');
    } finally {
        saveButton.disabled = false;
    }
});

console.log('RESPONSIBILITIES JS LOADED');
