<?= $this->include('layouts/header'); ?>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-lg-10">

            <div class="card shadow">

                <div class="card-header bg-info text-white">

                    <h4 class="mb-0">
                        <i class="bi bi-chat-left-text"></i>
                        Form Responses
                    </h4>

                </div>

                <div class="card-body">

                    <div class="mb-4">

                        <h3><?= esc($form['title']); ?></h3>

                        <p class="text-muted">
                            <?= esc($form['description']); ?>
                        </p>

                    </div>

                    <hr>

                    <?php if (!empty($responses)): ?>

                        <div class="table-responsive">

                            <table class="table table-bordered table-hover">

                                <thead class="table-dark">

                                    <tr>

                                        <th>ID</th>

                                        <th>Submitted Data</th>

                                        <th>Submitted At</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <?php foreach($responses as $response): ?>

                                        <tr>

                                            <td><?= $response['id']; ?></td>

                                            <td>

                                                <pre class="mb-0"><?= esc($response['response_data']); ?></pre>

                                            </td>

                                            <td>

                                                <?= date('d M Y h:i A', strtotime($response['created_at'])); ?>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                    <?php else: ?>

                        <div class="text-center py-5">

                            <i class="bi bi-inbox display-1 text-muted"></i>

                            <h4 class="mt-3">
                                No Responses Found
                            </h4>

                            <p class="text-muted">
                                No one has submitted this form yet.
                            </p>

                        </div>

                    <?php endif; ?>

                    <div class="mt-4">

                        <a href="<?= base_url('forms'); ?>" class="btn btn-secondary">

                            <i class="bi bi-arrow-left"></i>

                            Back to Forms

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?= $this->include('layouts/footer'); ?>