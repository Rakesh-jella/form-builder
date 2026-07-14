<?= $this->include('layouts/header'); ?>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow">

                <div class="card-header bg-success text-white">

                    <h4 class="mb-0">
                        <i class="bi bi-eye"></i>
                        Form Preview
                    </h4>

                </div>

                <div class="card-body">

                    <div class="mb-4">

                        <label class="fw-bold">Form Title</label>

                        <div class="form-control bg-light">
                            <?= esc($form['title']); ?>
                        </div>

                    </div>

                    <div class="mb-4">

                        <label class="fw-bold">Description</label>

                        <div class="form-control bg-light" style="min-height:100px;">
                            <?= esc($form['description']); ?>
                        </div>

                    </div>

                    <div class="mb-4">

                        <label class="fw-bold">Status</label>

                        <div>

                            <?php if($form['status'] == 'Published'): ?>

                                <span class="badge bg-success">
                                    Published
                                </span>

                            <?php else: ?>

                                <span class="badge bg-secondary">
                                    Draft
                                </span>

                            <?php endif; ?>

                        </div>

                    </div>

                    <div class="mb-4">

                        <label class="fw-bold">Created At</label>

                        <div class="form-control bg-light">
                            <?= date('d M Y h:i A', strtotime($form['created_at'])); ?>
                        </div>

                    </div>

                    <div class="d-flex justify-content-between">

                        <a href="<?= base_url('forms'); ?>"
                           class="btn btn-secondary">

                            <i class="bi bi-arrow-left"></i>
                            Back

                        </a>

                        <a href="<?= base_url('forms/edit/'.$form['id']); ?>"
                           class="btn btn-primary">

                            <i class="bi bi-pencil-square"></i>
                            Edit Form

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?= $this->include('layouts/footer'); ?>