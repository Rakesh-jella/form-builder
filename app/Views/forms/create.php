<?= $this->include('layouts/header'); ?>


<div class="container">

<div class="row justify-content-center">

<div class="col-lg-8">


<!-- Page Header -->

<div class="row mb-4 align-items-center">


<div class="col-md-6">

<h2>
<i class="bi bi-file-earmark-plus"></i>
Create New Form
</h2>

<p class="text-muted">
Enter the form details and save it. After saving, you can add dynamic fields.
</p>

</div>


<div class="col-md-6 text-md-end">

<a href="<?= base_url('forms'); ?>" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Back to Forms

</a>

</div>


</div>



<!-- Validation Errors -->

<?php if(isset($validation)) : ?>

<div class="alert alert-danger">

<h5>Validation Errors</h5>

<?= $validation->listErrors(); ?>

</div>

<?php endif; ?>



<!-- Flash Messages -->

<?php if(session()->getFlashdata('success')) : ?>

<div class="alert alert-success">

<?= session()->getFlashdata('success'); ?>

</div>

<?php endif; ?>


<?php if(session()->getFlashdata('error')) : ?>

<div class="alert alert-danger">

<?= session()->getFlashdata('error'); ?>

</div>

<?php endif; ?>




<!-- Form Card -->

<div class="card shadow">


<div class="card-header bg-primary text-white">

<h4 class="mb-0">

Form Information

</h4>

</div>



<div class="card-body">


<form action="<?= base_url('forms/store'); ?>" method="post">


<?= csrf_field(); ?>



<div class="mb-3">


<label class="form-label">

Form Title <span class="text-danger">*</span>

</label>


<input 
type="text"
name="title"
class="form-control"
placeholder="Enter Form Title"
value="<?= old('title'); ?>"
required>


</div>




<div class="mb-3">


<label class="form-label">

Description

</label>


<textarea
name="description"
class="form-control"
rows="3"
placeholder="Enter Form Description"><?= old('description'); ?></textarea>


</div>




<div class="mb-3">


<label class="form-label">

Status

</label>


<select name="status" class="form-select">


<option value="Draft">

Draft

</option>


<option value="Published">

Published

</option>


</select>


</div>




<div class="mt-4">


<button type="submit" class="btn btn-success">

<i class="bi bi-check-circle"></i>

Save Form

</button>



<button type="reset" class="btn btn-warning">

<i class="bi bi-arrow-clockwise"></i>

Reset

</button>



<a href="<?= base_url('forms'); ?>" class="btn btn-secondary">

Cancel

</a>


</div>


</form>


</div>


</div>





<!-- Next Step Card -->


<div class="card mt-3 border-info">


<div class="card-header bg-info text-white">

Next Step

</div>



<div class="card-body">


<p>

After saving the form, you can add dynamic fields:

</p>


<ul class="mb-0">

<li>Text Fields</li>

<li>Textarea Fields</li>

<li>Email Fields</li>

<li>Number Fields</li>

<li>Date Fields</li>

<li>Select Dropdowns</li>

<li>Radio Buttons</li>

<li>Checkboxes</li>

<li>File Upload Fields</li>

<li>Publish Form</li>

</ul>


</div>


</div>



</div>

</div>

</div>



<?= $this->include('layouts/footer'); ?>