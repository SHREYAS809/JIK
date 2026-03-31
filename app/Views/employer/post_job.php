<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('employer/sidebar') ?>
    </div>
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold border-start border-primary border-4 ps-3">Post a New Job Opening</h4>
            <a href="<?= base_url('employer/dashboard') ?>" class="btn btn-outline-secondary btn-sm fw-bold">Back to
                Dashboard</a>
        </div>

        <div class="card border-0 shadow-sm p-5" style="border-radius: 16px;">
            <form action="<?= base_url('employer/save-job') ?>" method="post">
                <?= csrf_field() ?>

                <div class="row g-3 mb-4">
                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-muted text-uppercase">Job Title</label>
                        <input type="text" name="title" class="form-control form-control-lg border-0 bg-light"
                            placeholder="e.g. Senior Accountant, Production Manager" required>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Category</label>
                        <select name="category_id" class="form-select border-0 bg-light" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= esc($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Job type</label>
                        <select name="type" class="form-select border-0 bg-light" required>
                            <option value="full-time">Full-time</option>
                            <option value="part-time">Part-time</option>
                            <option value="contract">Contract</option>
                            <option value="internship">Internship</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted text-uppercase">Taluk (Location)</label>
                        <select name="taluk_id" id="taluk_id" class="form-select border-0 bg-light" required>
                            <option value="">Select Taluk</option>
                            <?php foreach ($taluks as $t): ?>
                                <option value="<?= $t['id'] ?>"><?= esc($t['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted text-uppercase">Area</label>
                        <div class="input-group">
                            <select name="area_id" id="area_id" class="form-select border-0 bg-light" required>
                                <option value="">Select Area</option>
                            </select>
                            <button class="btn btn-light btn-sm border-0 bg-light border-start text-danger fw-bold"
                                type="button" data-bs-toggle="modal" data-bs-target="#addAreaModal">+</button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted text-uppercase">Pincode</label>
                        <input type="text" name="pincode" id="pincode" class="form-control border-0 bg-light text-muted"
                            placeholder="663101" readonly>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-muted text-uppercase">Specific Location /
                            Landmark</label>
                        <input type="text" name="location" class="form-control border-0 bg-light"
                            placeholder="e.g. Near Bus Stand, MG Road" required>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted text-uppercase">Salary Range</label>
                        <input type="text" name="salary" class="form-control border-0 bg-light"
                            placeholder="e.g. ₹20,000 - ₹30,000">
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="is_women_friendly" id="womenFriendly">
                            <label class="form-check-label fw-bold text-muted" for="womenFriendly">
                                <i class="bi bi-gender-female text-danger me-1"></i> Women Friendly Job?
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted text-uppercase">Job Description</label>
                    <textarea name="description" class="form-control border-0 bg-light" rows="6"
                        placeholder="Describe the responsibilities, requirements, and benefits..." required></textarea>
                </div>

                <div class="d-grid mt-5">
                    <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold shadow-sm"
                        style="border-radius: 12px;">Publish Job Listing</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Area Modal -->
<div class="modal fade" id="addAreaModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-danger">Add New Area</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Area Name</label>
                    <input type="text" id="new_area_name" class="form-control" placeholder="e.g. Someshwara Layout">
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-bold text-muted">Pincode</label>
                    <input type="text" id="new_area_pincode" class="form-control" placeholder="663101">
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" id="saveNewArea" class="btn btn-danger w-100 py-2 fw-bold">Save Area</button>
            </div>
        </div>
    </div>
</div>

<script>
    const talukSelect = document.getElementById('taluk_id');
    const areaSelect = document.getElementById('area_id');
    const pincodeInput = document.getElementById('pincode');

    talukSelect.addEventListener('change', function () {
        const talukId = this.value;
        areaSelect.innerHTML = '<option value="">Loading...</option>';
        pincodeInput.value = '';

        if (!talukId) {
            areaSelect.innerHTML = '<option value="">Select Taluk First</option>';
            return;
        }

        fetch('<?= base_url('api/areas') ?>/' + talukId)
            .then(response => response.json())
            .then(data => {
                areaSelect.innerHTML = '<option value="">Select Area</option>';
                data.forEach(area => {
                    const opt = document.createElement('option');
                    opt.value = area.id;
                    opt.textContent = area.name;
                    opt.dataset.pincode = area.pincode;
                    areaSelect.appendChild(opt);
                });
            });
    });

    areaSelect.addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        pincodeInput.value = selectedOption.dataset.pincode || '';
    });

    // Save New Area Logic (AJAX)
    document.getElementById('saveNewArea').addEventListener('click', function () {
        const talukId = talukSelect.value;
        const name = document.getElementById('new_area_name').value;
        const pincode = document.getElementById('new_area_pincode').value;

        if (!talukId) { alert('Please select a Taluk first'); return; }
        if (!name || !pincode) { alert('Please fill all fields'); return; }

        const formData = new FormData();
        formData.append('taluk_id', talukId);
        formData.append('name', name);
        formData.append('pincode', pincode);

        fetch('<?= base_url('admin/locations/area/save') ?>', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).then(res => {
            if (res.ok) {
                // Re-fetch areas
                talukSelect.dispatchEvent(new Event('change'));
                bootstrap.Modal.getInstance(document.getElementById('addAreaModal')).hide();
            }
        });
    });
</script>
<?= $this->endSection() ?>