<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-lg p-5" style="border-radius: 20px;">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div>
                    <h4 class="fw-bold mb-1"><?= esc($title) ?></h4>
                    <p class="text-muted small mb-0">Please answer all questions to complete the verification.</p>
                </div>
                <div class="text-end">
                    <span class="badge bg-primary px-3 py-2">Verified Assessment</span>
                </div>
            </div>

            <form action="<?= base_url('seeker/skill-test/submit') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="type" value="<?= esc($type) ?>">

                <?php foreach ($questions as $index => $q): ?>
                    <div class="mb-5">
                        <h6 class="fw-bold mb-3"><?= ($index + 1) ?>. <?= esc($q['q']) ?></h6>
                        <?php foreach ($q['options'] as $oIndex => $option): ?>
                            <div class="form-check mb-2 p-3 border rounded transition-all hover-bg-light">
                                <input class="form-check-input ms-0 me-3" type="radio" name="q<?= $q['id'] ?>" id="q<?= $q['id'] ?>o<?= $oIndex ?>" required>
                                <label class="form-check-label w-100 cursor-pointer" for="q<?= $q['id'] ?>o<?= $oIndex ?>">
                                    <?= esc($option) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>

                <div class="d-grid mt-5">
                    <button type="submit" class="btn btn-primary btn-lg fw-bold shadow-sm py-3">Submit Assessment</button>
                    <p class="text-center text-muted small mt-3">By submitting, you agree that your score will be visible to potential employers.</p>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .cursor-pointer { cursor: pointer; }
    .transition-all { transition: all 0.2s ease; }
    .hover-bg-light:hover { background-color: #f8f9fa; border-color: #0d6efd !important; }
</style>
<?= $this->endSection() ?>
