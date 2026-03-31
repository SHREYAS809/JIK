<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-3">
        <?= view('admin/sidebar') ?>
    </div>
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0 text-danger">Manage Job Categories</h4>
            <button class="btn btn-danger btn-sm px-3" data-bs-toggle="modal" data-bs-target="#addCat">
                <i class="bi bi-plus-lg"></i> Add Category
            </button>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 15px; overflow: hidden;">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Category Name</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td class="ps-4 text-muted"><?= $cat['id'] ?></td>
                        <td><span class="fw-bold text-dark"><?= esc($cat['name']) ?></span></td>
                        <td class="text-end pe-4">
                            <button class="btn btn-light btn-sm text-primary edit-cat" 
                                    data-id="<?= $cat['id'] ?>" data-name="<?= esc($cat['name']) ?>"
                                    data-bs-toggle="modal" data-bs-target="#editCat">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <a href="<?= base_url('admin/categories/delete/'.$cat['id']) ?>" 
                               class="btn btn-light btn-sm text-danger" onclick="return confirm('Delete this category?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addCat" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/categories/save') ?>" method="post">
                <div class="modal-body">
                    <input type="text" name="name" class="form-control" placeholder="Manufacturing, IT, etc." required>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-danger w-100">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editCat" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/categories/save') ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <input type="text" name="name" id="edit_name" class="form-control" required>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-danger w-100">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.edit-cat').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('edit_id').value = btn.dataset.id;
        document.getElementById('edit_name').value = btn.dataset.name;
    });
});
</script>
<?= $this->endSection() ?>
