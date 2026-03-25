function openModal() {
    document.getElementById('settingsModal').classList.add('active');
}

function closeModal() {
    document.getElementById('settingsModal').classList.remove('active');
}
// Toggle Mata Icon Logic
const eyeToggle = document.querySelector('#eye-toggle');
const passInput = document.querySelector('#new-pass-input');

eyeToggle.addEventListener('click', function() {
    const isPassword = passInput.getAttribute('type') === 'password';
    passInput.setAttribute('type', isPassword ? 'text' : 'password');
    this.classList.toggle('fa-eye-slash');
});

// Modal Controls
function openAdminReset(id, username) {
    document.getElementById('target-user-display').innerText = username;
    document.getElementById('target-id-input').value = id;
    document.getElementById('adminViewModal').classList.add('active');
}

function closeAdminViewModal() {
    document.getElementById('adminViewModal').classList.remove('active');
    passInput.value = "";
}

// AJAX Update
function processAdminUpdate() {
    const id = document.getElementById('target-id-input').value;
    const pass = passInput.value;

    if(!pass) return alert("Mag-input ka ng bagong password!");

    const fd = new FormData();
    fd.append('action', 'reset_password');
    fd.append('user_id', id);
    fd.append('new_password', pass);

    fetch('manage_users_action.php', { method: 'POST', body: fd })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        closeAdminViewModal();
    });
}
function deleteUser(id, username) {
    if (confirm(`Are you sure you want to delete ${username}?`)) {
        const formData = new FormData();
        formData.append('action', 'delete');
        formData.append('user_id', id);

        fetch('manageUserActions.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const row = document.getElementById(`user-row-${id}`);
                row.style.transition = "0.3s";
                row.style.opacity = "0";
                setTimeout(() => row.remove(), 300);
                alert(data.message);
            } else {
                alert("Error: " + data.message);
            }
        })
        .catch(error => console.error('Error:', error));
    }
}

function resetPassword(id) {
    if (confirm("Reset Password?")) {
        const formData = new FormData();
        formData.append('action', 'reset_password');
        formData.append('user_id', id);

        fetch('manage_users_action.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);
        })
        .catch(error => console.error('Error:', error));
    }
}
function saveChanges() {
    const newName = document.getElementById('edit-name').value;
    const newPass = document.querySelector('input[type="password"]').value;

    const formData = new FormData();
    formData.append('full_name', newName);
    formData.append('password', newPass);

    fetch('updateProfile.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success') {
            document.getElementById('display-name').innerText = newName;
            alert('Profile Updated!');
            closeModal();
        }
    })
    .catch(error => console.error('Error:', error));
} 
function uploadPFP(input) {
    if (input.files && input.files[0]) {
        const formData = new FormData();
        formData.append('profile_pic', input.files[0]);
        formData.append('action', 'update_pfp');

        // Instant Preview sa UI
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('pfp-preview');
            preview.innerHTML = `<img src="${e.target.result}" style="width:100%; height:100%; object-fit:cover;">`;
        };
        reader.readAsDataURL(input.files[0]);

        // AJAX Upload sa Server
        fetch('upload_pfp_action.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if(data.status !== 'success') {
                alert("Upload failed: " + data.message);
            }
        })
        .catch(err => console.error("Error uploading:", err));
    }
}