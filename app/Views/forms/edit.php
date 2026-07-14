<?= $this->include('layouts/header'); ?>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-pencil-square"></i>
                        Edit Form
                    </h4>
                </div>

                <div class="card-body">

                    <?php if(isset($validation)): ?>

                        <div class="alert alert-danger">

                            <ul class="mb-0">

                                <?php foreach($validation->getErrors() as $error): ?>

                                    <li><?= esc($error); ?></li>

                                <?php endforeach; ?>

                            </ul>

                        </div>

                    <?php endif; ?>

                    <form action="<?= base_url('forms/update/'.$form['id']); ?>" method="post">

                        <?= csrf_field(); ?>

                        <div class="mb-3">

                            <label class="form-label">
                                Form Title
                            </label>

                            <input
                                type="text"
                                name="title"
                                class="form-control"
                                value="<?= old('title', $form['title']); ?>"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Description
                            </label>

                            <textarea
                                name="description"
                                class="form-control"
                                rows="4"><?= old('description', $form['description']); ?></textarea>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Status
                            </label>

                            <select
                                name="status"
                                class="form-select">

                                <option value="Draft"
                                    <?= old('status', $form['status']) == 'Draft' ? 'selected' : ''; ?>>
                                    Draft
                                </option>

                                <option value="Published"
                                    <?= old('status', $form['status']) == 'Published' ? 'selected' : ''; ?>>
                                    Published
                                </option>

                            </select>

                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="<?= base_url('forms'); ?>"
                               class="btn btn-secondary">

                                <i class="bi bi-arrow-left"></i>
                                Back

                            </a>

                            <button
                                type="submit"
                                class="btn btn-success">

                                <i class="bi bi-check-circle"></i>
                                Update Form

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?= $this->include('layouts/footer'); ?>