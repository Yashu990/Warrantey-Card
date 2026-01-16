document.addEventListener('DOMContentLoaded', () => {
    initVideoValidation();
});

// --- Enrolment Form Logic ---
function handleEnrolmentSubmit(event) {
    event.preventDefault();
    const form = event.target;
    const btn = form.querySelector('button[type="submit"]');
    
    // Basic validation check
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    // Additional custom validation if needed (e.g. regex for mobile)
    const mobile = form.querySelector('input[name="mobile"]').value;
    if (mobile.length !== 10) {
        alert("Mobile number must be exactly 10 digits.");
        return;
    }

    // Simulate API call
    setLoading(btn, true);
    
    setTimeout(() => {
        setLoading(btn, false);
        form.classList.add('hidden');
        document.getElementById('successMessage').classList.remove('hidden');
        window.scrollTo(0,0);
    }, 2000);
}

function toggleSubmit(checkbox) {
    const btn = document.getElementById('submitBtn');
    btn.disabled = !checkbox.checked;
}

// --- Claim Instruction Video Logic ---
function initVideoValidation() {
    const video = document.getElementById('instructionVideo');
    const continueBtn = document.getElementById('continueBtn');
    const progressBar = document.getElementById('videoProgress');

    if (!video) return;

    let hasWatched = false;

    video.addEventListener('timeupdate', () => {
        const percentage = (video.currentTime / video.duration) * 100;
        if(progressBar) progressBar.style.width = `${percentage}%`;
        
        // Allow a small buffer (e.g., last 0.5s) to count as finished
        if (video.duration - video.currentTime < 0.5 || percentage > 99) {
            if (!hasWatched) {
                hasWatched = true;
                continueBtn.disabled = false;
                // Optional: visual cue
                continueBtn.classList.add('pulse');
            }
        }
    });

    video.addEventListener('ended', () => {
        continueBtn.disabled = false;
        if(progressBar) progressBar.style.width = '100%';
    });
}

// --- Claim Submission Logic ---
function handleFileSelect(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const preview = document.getElementById('filePreview');
        const fileName = document.getElementById('fileName');
        
        // Validate type (redundant with accept attr but good for UX)
        if (!file.type.startsWith('video/')) {
            alert('Please upload a valid video file.');
            input.value = ''; // Reset
            preview.classList.add('hidden');
            return;
        }

        // Validate size (50MB = 50 * 1024 * 1024)
        if (file.size > 50 * 1024 * 1024) {
            alert('File size exceeds 50MB limit.');
            input.value = '';
            preview.classList.add('hidden');
            return;
        }

        preview.classList.remove('hidden');
        fileName.textContent = file.name;
    }
}

function handleClaimSubmit(event) {
    event.preventDefault();
    const form = event.target;
    const btn = form.querySelector('button[type="submit"]');

    // Check video
    const videoInput = document.getElementById('videoFile');
    if (!videoInput.files || videoInput.files.length === 0) {
        alert("Please upload the issue video first.");
        return;
    }

    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    setLoading(btn, true);

    setTimeout(() => {
        setLoading(btn, false);
        form.classList.add('hidden');
        document.getElementById('successMessage').classList.remove('hidden');
        window.scrollTo(0,0);
    }, 2000);
}

// --- Utility ---
function setLoading(btn, isLoading) {
    if (isLoading) {
        btn.classList.add('loading');
        btn.disabled = true;
    } else {
        btn.classList.remove('loading');
        btn.disabled = false;
    }
}
