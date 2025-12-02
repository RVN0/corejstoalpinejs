<!-- CoreJs version of the add user button from all_users.php -->
<button id="addUserBtn" class="btn btn-primary">
    <i class="bi bi-person-plus me-1"></i>Add New User
</button>

<script type="module">
import { $, on, showModal } from 'https://cdn.jsdelivr.net/npm/core-js@latest/dist/core.min.js';

on('click', '#addUserBtn', () => {
    $('#modalTitle').textContent = 'Add New User';
    $('#formAction').value = 'create';
    $('#userId').value = '';
    $('#username').value = '';
    $('#firstname').value = '';
    $('#lastname').value = '';
    $('#password').value = '';
    $('#is_admin').checked = false;
    $('#password').required = true;
    $('#submitBtn').textContent = 'Save User';
    
    showModal('#addUserModal');
});
</script>

<!-- AlpineJs version of the add user button from all_users.php -->

<div x-data="userModal()" x-init="init()">
    <button @click="openModal()" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>Add New User
    </button>

    <!-- Modal -->
    <div x-show="show" class="modal d-block" style="display:none;">
        <div class="modal-dialog">
            <div class="modal-content p-3">
                <h5 x-text="title"></h5>
                <input type="hidden" x-model="form.id">
                <input x-model="form.username" placeholder="Username" class="form-control mb-2">
                <input x-model="form.firstname" placeholder="First Name" class="form-control mb-2">
                <input x-model="form.lastname" placeholder="Last Name" class="form-control mb-2">
                <input x-model="form.password" placeholder="Password" class="form-control mb-2" :required="form.passwordRequired">
                <label><input type="checkbox" x-model="form.is_admin"> Super Admin</label>
                <button @click="submit()">Save User</button>
                <button @click="closeModal()">Cancel</button>
            </div>
        </div>
    </div>
</div>

<script>
function userModal() {
    return {
        show: false,
        title: 'Add New User',
        form: { id: '', username: '', firstname: '', lastname: '', password: '', is_admin: false },
        formPasswordRequired: true,
        openModal() {
            this.show = true;
            this.title = 'Add New User';
            this.form = { id: '', username: '', firstname: '', lastname: '', password: '', is_admin: false };
            this.formPasswordRequired = true;
        },
        closeModal() {
            this.show = false;
        },
        submit() {
            console.log('Form submitted', this.form);
            this.closeModal();
        }
    }
}
</script>

