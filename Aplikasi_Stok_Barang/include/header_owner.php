<!-- Main Content -->
<main class="main-content">
<!-- Header -->
<header class="header">
    <div class="welcome">
        <h1>Welcome, Owner</h1>
        <p>Keberhasilan tidak datang sendiri, Namun dengan kerja keras serta ketekunan.</p>
    </div>
    <div class="user-profile">
    <img src="images/user.png" alt="Profile" class="user-img" id="profile-img">
    <span class="user-name" id="profile-name">Owner</span>
    <button id="edit-profile" class="edit-btn">Edit Profile</button>
</div>

<!-- Modal for Editing -->
<div class="modal" id="profile-modal">
    <div class="modal-content">
        <h2>Edit Profile</h2>
        <form id="profile-form">
            <div class="form-group">
                <label for="name-input">Name:</label>
                <input type="text" id="name-input" placeholder="Enter name">
            </div>
            <div class="form-group">
                <label for="name-input">Username:</label>
                <input type="text" id="name-input" placeholder="Enter name">
            </div>
            <div class="form-group">
                <label for="image-input">Profile Image:</label>
                <input type="file" id="image-input" accept="image/*">
            </div>
            <div class="form-actions">
                <button type="submit" class="save-btn">Save</button>
                <button type="button" id="close-modal" class="close-btn">Cancel</button>
            </div>
        </form>
    </div>
</div>
</header>
<style>
    .user-profile {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .user-img {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        object-fit: cover;
    }
    .edit-btn {
        padding: 5px 10px;
        background-color: #007bff;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    .modal {
    display: none;
    position: fixed;
    top: 10%; /* Menambahkan jarak dari atas */
    left: 50%;
    transform: translate(-50%, -10%); /* Menyesuaikan agar tetap di tengah */
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.6);
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.modal-content {
    position: relative; /* Pastikan posisi relatif terhadap modal */
    top: -20px; /* Naikkan modal 20px */
    background-color: #fff;
    padding: 10px;
    border-radius: 12px;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
    width: 50%;
    max-width: 500px;
    animation: fadeIn 0.3s ease-out;
}

h2 {
    text-align: center;
    font-size: 24px;
    margin-bottom: 20px;
    color: #333;
}

#profile-form {
    display: flex;
    flex-direction: column;
    gap: 15px; /* Jarak antar-elemen form */
    width: 100%;
    max-width: 400px; /* Batas maksimal lebar form */
    margin: -100px auto 0; /* Mengurangi jarak atas dengan nilai negatif */
    padding: 20px;
    background-color: #f9f9f9; /* Warna latar belakang yang ringan */
    border-radius: 12px; /* Sudut membulat */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Bayangan untuk efek modern */
    border: 1px solid #ddd; /* Border tipis */
    animation: fadeIn 0.3s ease-out; /* Animasi kemunculan */
}

.form-group {
    margin-bottom: 15px;
    display: flex;
    flex-direction: column;
}

label {
    font-size: 14px;
    color: #555;
    margin-bottom: 5px;
    font-weight: 500;
}

input[type="text"],
input[type="file"] {
    padding: 10px;
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 5px;
    outline: none;
    transition: border-color 0.3s;
}

input[type="text"]:focus,
input[type="file"]:focus {
    border-color: #007bff;
}

.form-actions {
    display: flex;
    justify-content: space-between;
    gap: 10px;
}

button {
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    transition: background-color 0.3s;
}

.save-btn {
    background-color: #28a745;
    color: #fff;
}

.save-btn:hover {
    background-color: #218838;
}

.close-btn {
    background-color: #dc3545;
    color: #fff;
}

.close-btn:hover {
    background-color: #c82333;
}
</style>
<Script>
document.getElementById('edit-profile').addEventListener('click', () => {
    document.getElementById('profile-modal').style.display = 'flex';
});

document.getElementById('close-modal').addEventListener('click', () => {
    document.getElementById('profile-modal').style.display = 'none';
});

document.getElementById('profile-form').addEventListener('submit', (e) => {
    e.preventDefault();

    // Update name
    const nameInput = document.getElementById('name-input').value;
    if (nameInput) {
        document.getElementById('profile-name').textContent = nameInput;
    }

    // Update profile image
    const imageInput = document.getElementById('image-input').files[0];
    if (imageInput) {
        const reader = new FileReader();
        reader.onload = (e) => {
            document.getElementById('profile-img').src = e.target.result;
        };
        reader.readAsDataURL(imageInput);
    }

    // Close modal
    document.getElementById('profile-modal').style.display = 'none';
});
</Script>
