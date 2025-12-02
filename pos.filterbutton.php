<!-- CoreJs version of the filter button from pos.php -->

<form id="filterForm" class="row g-2 m-0 align-items-end">
    <div class="col-auto">
        <label for="date_start" class="form-label mb-0 small">Date start</label>
        <input type="date" id="date_start" name="date_start" class="form-control form-control-sm">
    </div>
    <div class="col-auto">
        <label for="date_end" class="form-label mb-0 small">Date end</label>
        <input type="date" id="date_end" name="date_end" class="form-control form-control-sm">
    </div>
    <div class="col-auto d-grid">
        <button type="button" id="filterBtn" class="btn btn-sm btn-primary">
            <i class="bi bi-funnel me-1"></i>Filter
        </button>
    </div>
</form>

<script>
document.getElementById('filterBtn').addEventListener('click', function() {
    // I can't think of something to do here other than submitting the form but you can put 
    // more logic if you want
    document.getElementById('filterForm').submit();
});
</script>

<!-- AlpineJs version of the filter button from pos.php -->

<form x-data @submit.prevent="applyFilter" class="row g-2 m-0 align-items-end">
    <div class="col-auto">
        <label for="date_start" class="form-label mb-0 small">Date start</label>
        <input type="date" id="date_start" name="date_start" x-model="start" class="form-control form-control-sm">
    </div>
    <div class="col-auto">
        <label for="date_end" class="form-label mb-0 small">Date end</label>
        <input type="date" id="date_end" name="date_end" x-model="end" class="form-control form-control-sm">
    </div>
    <div class="col-auto d-grid">
        <button type="submit" class="btn btn-sm btn-primary">
            <i class="bi bi-funnel me-1"></i>Filter
        </button>
    </div>

    <script>
        function applyFilter() {
            // I can't think of something to do here other than submitting the form but you can put 
            // more logic if you want
            this.$el.submit();
        }
    </script>
</form>
