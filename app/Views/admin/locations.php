<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('admin/sidebar') ?>
    </div>
    <div class="col-md-9">
        <div class="row g-4">
            <!-- Taluks -->
            <div class="col-md-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold m-0 text-danger">Taluks</h5>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#addTaluk">Add</button>
                </div>
                <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                    <ul class="list-group list-group-flush">
                        <?php foreach ($taluks as $t): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="fw-bold">
                                    <?= esc($t['name']) ?>
                                </span>
                                <span class="badge bg-light text-muted border">
                                    <?= $t['id'] ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- Areas -->
            <div class="col-md-7">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold m-0 text-danger">Areas & Pincodes</h5>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#addArea">Add
                        Area</button>
                </div>
                <div class="card border-0 shadow-sm" style="border-radius: 15px; overflow: hidden;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light px-3">
                            <tr>
                                <th class="ps-3">Area</th>
                                <th>Taluk</th>
                                <th class="text-end pe-3">Pincode</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($areas as $a): ?>
                                <tr>
                                    <td class="ps-3 fw-bold">
                                        <?= esc($a['name']) ?>
                                    </td>
                                    <td class="text-muted small">
                                        <?= esc($a['taluk_name']) ?>
                                    </td>
                                    <td class="text-end pe-3 fw-bold text-danger">
                                        <?= esc($a['pincode']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals -->
<div class="modal fade" id="addTaluk" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Add Taluk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/locations/taluk/save') ?>" method="post">
                <div class="modal-body">
                    <input type="text" name="name" class="form-control" placeholder="Kolar, Malur, etc." required>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-danger w-100">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="addArea" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Add Area</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/locations/area/save') ?>" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Select Taluk</label>
                        <select name="taluk_id" class="form-select" required>
                            <?php foreach ($taluks as $t): ?>
                                <option value="<?= $t['id'] ?>">
                                    <?= esc($t['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Area Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Pincode</label>
                        <input type="text" name="pincode" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-danger w-100">Save Area</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>