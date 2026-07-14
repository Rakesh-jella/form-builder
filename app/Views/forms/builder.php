<?= $this->include('layouts/header'); ?>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-lg-10">

            <div class="card shadow">

                <div class="card-header bg-warning">

                    <h4 class="mb-0">
                        <i class="bi bi-ui-checks-grid"></i>
                        Form Builder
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

                    <h5 class="mb-3">Form Fields</h5>

                    <form>

                        <div id="fieldContainer">

                        </div>

                    </form>

                    <div class="mt-4">

                        <button class="btn btn-primary" onclick="addTextField()">
                            Text Field
                        </button>

                        <button class="btn btn-success" onclick="addEmailField()">
                            Email
                        </button>

                        <button class="btn btn-info text-white" onclick="addNumberField()">
                            Number
                        </button>

                        <button class="btn btn-secondary" onclick="addTextarea()">
                            Textarea
                        </button>

                    </div>

                    <div class="mt-4">

                        <a href="<?= base_url('forms'); ?>" class="btn btn-dark">
                            Back
                        </a>

                        <button class="btn btn-warning">
                            Save Builder
                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

let fieldCount = 0;

function createField(type, label)
{
    fieldCount++;

    let html = `
        <div class="card mb-3 p-3" id="field${fieldCount}">

            <div class="d-flex justify-content-between">

                <h6>${label}</h6>

                <button
                    type="button"
                    class="btn btn-danger btn-sm"
                    onclick="removeField(${fieldCount})">

                    Remove

                </button>

            </div>

            <div class="mt-3">

                <label class="form-label">${label}</label>

                ${generateInput(type)}

            </div>

        </div>
    `;

    document
        .getElementById("fieldContainer")
        .insertAdjacentHTML("beforeend", html);
}

function generateInput(type)
{
    if(type=="textarea")
    {
        return `<textarea class="form-control" placeholder="Enter ${type}"></textarea>`;
    }

    return `<input type="${type}" class="form-control" placeholder="Enter ${type}">`;
}

function addTextField()
{
    createField("text","Text Field");
}

function addEmailField()
{
    createField("email","Email Field");
}

function addNumberField()
{
    createField("number","Number Field");
}

function addTextarea()
{
    createField("textarea","Textarea");
}

function removeField(id)
{
    document.getElementById("field"+id).remove();
}

</script>

<?= $this->include('layouts/footer'); ?>