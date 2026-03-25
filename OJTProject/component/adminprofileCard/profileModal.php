<div id="settingsModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Account Settings</h3>
            <span class="close-modal" onclick="closeModal()">&times;</span>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label>Display Name</label>
                <input type="text" id="edit-name" value="<?php echo htmlspecialchars($user['full_name']); ?>">
            </div>
            <div class="form-group" style="margin-top:15px;">
                <label>New Password</label>
                <input type="password" id="edit-password" placeholder="Leave blank to keep current">
            </div>
            <button class="btn-save" onclick="saveChanges()" id="saveBtn">Save Changes</button>
        </div>
    </div>
</div>
