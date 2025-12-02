<!-- CoreJs version of the Choose file button from pos.php -->

<div class="col-12">
    <label class="form-label" for="image">Sample Image (optional)</label>
    <div class="d-flex align-items-center gap-2">
        <button type="button" id="chooseFileBtn" class="btn btn-outline-secondary">Choose File</button>
        <span id="fileName" class="text-muted">No file chosen</span>
    </div>
    <input type="file" class="form-control d-none" id="image" name="image" accept="image/*">
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('image');
    const button = document.getElementById('chooseFileBtn');
    const fileName = document.getElementById('fileName');

    button.addEventListener('click', () => fileInput.click());

    fileInput.addEventListener('change', () => {
        fileName.textContent = fileInput.files.length ? fileInput.files[0].name : 'No file chosen';
    });
});
</script>

<!-- AlpineJs version of the Choose file button from pos.php -->

<div x-data="fileChooser()" class="col-12">
    <label class="form-label" for="image">Sample Image (optional)</label>
    <div class="d-flex align-items-center gap-2">
        <button type="button" @click="open()" class="btn btn-outline-secondary">Choose File</button>
        <span x-text="fileName" class="text-muted">No file chosen</span>
    </div>
    <input type="file" class="form-control d-none" id="image" name="image" accept="image/*" @change="update($event)">
</div>

<script>
function fileChooser() {
    return {
        fileName: 'No file chosen',
        open() {
            document.getElementById('image').click();
        },
        update(event) {
            this.fileName = event.target.files.length ? event.target.files[0].name : 'No file chosen';
        }
    }
}
</script>

