<?= $this->include('layouts/header'); ?>

<div class="container py-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">
                <i class="bi bi-ui-checks-grid text-primary"></i>
                Dynamic Form Builder
            </h2>

            <p class="text-muted mb-0">
                Manage all your forms from one place.
            </p>
        </div>

        <a href="<?= base_url('forms/create'); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Create Form
        </a>

    </div>

    <!-- Success Message -->
    <?php if(session()->getFlashdata('success')): ?>

        <div class="alert alert-success alert-dismissible fade show">

            <i class="bi bi-check-circle-fill"></i>

            <?= session()->getFlashdata('success'); ?>

            <button class="btn-close" data-bs-dismiss="alert"></button>

        </div>

    <?php endif; ?>

    <!-- Error Message -->
    <?php if(session()->getFlashdata('error')): ?>

        <div class="alert alert-danger alert-dismissible fade show">

            <i class="bi bi-exclamation-circle-fill"></i>

            <?= session()->getFlashdata('error'); ?>

            <button class="btn-close" data-bs-dismiss="alert"></button>

        </div>

    <?php endif; ?>

    <div class="card shadow border-0">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">
                <i class="bi bi-list-task"></i>
                Forms List
            </h5>

        </div>

        <div class="card-body">

            <?php if(!empty($forms)): ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">

                        <tr>

                            <th>#</th>

                            <th>Title</th>

                            <th>Description</th>

                            <th>Status</th>

                            <th>Created</th>

                            <th width="320">Actions</th>

                        </tr>

                        </thead>

                        <tbody>

                        <?php foreach($forms as $form): ?>

                            <tr>

                                <td><?= $form['id']; ?></td>

                                <td>

                                    <strong><?= esc($form['title']); ?></strong>

                                </td>

                                <td>

                                    <?= esc($form['description']); ?>

                                </td>

                                <td>

                                    <?php if($form['status']=="Published"): ?>

                                        <span class="badge bg-success">

                                            Published

                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-warning text-dark">

                                            Draft

                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <?= date('d M Y', strtotime($form['created_at'])); ?>

                                </td>

                                <td>

                                    <div class="btn-group" role="group">

                                        <a href="<?= base_url('forms/builder/'.$form['id']); ?>"
                                           class="btn btn-warning btn-sm"
                                           title="Builder">

                                            <i class="bi bi-ui-checks-grid"></i>

                                        </a>

                                        <a href="<?= base_url('forms/show/'.$form['id']); ?>"
                                           class="btn btn-success btn-sm"
                                           title="Preview">

                                            <i class="bi bi-eye"></i>

                                        </a>

                                        <a href="<?= base_url('forms/responses/'.$form['id']); ?>"
                                           class="btn btn-info btn-sm text-white"
                                           title="Responses">

                                            <i class="bi bi-chat-left-text"></i>

                                        </a>

                                        <a href="<?= base_url('forms/edit/'.$form['id']); ?>"
                                           class="btn btn-primary btn-sm"
                                           title="Edit">

                                            <i class="bi bi-pencil-square"></i>

                                        </a>

                                        <a href="<?= base_url('forms/delete/'.$form['id']); ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Are you sure you want to delete this form?');"
                                           title="Delete">

                                            <i class="bi bi-trash"></i>

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="text-center py-5">

                    <i class="bi bi-folder-x display-1 text-muted"></i>

                    <h3 class="mt-3">

                        No Forms Available

                    </h3>

                    <p class="text-muted">

                        Start by creating your first dynamic form.

                    </p>

                    <a href="<?= base_url('forms/create'); ?>"
                       class="btn btn-primary">

                        <i class="bi bi-plus-circle"></i>

                        Create Form

                    </a>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<?= $this->include('layouts/footer'); ?>