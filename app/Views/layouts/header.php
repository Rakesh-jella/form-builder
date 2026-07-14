<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Dynamic Form Builder</title>

<meta name="viewport" content="width=device-width, initial-scale=1">


<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


<style>

html, body {

    height:100%;

    margin:0;

}


body {

    min-height:100vh;

    display:flex;

    flex-direction:column;

}



/* Navbar */

.navbar {

    flex-shrink:0;

}



/* Main content area */

.main-content {

    flex:1;

    display:flex;

    align-items:center;

    justify-content:center;

    padding:20px 0;

    overflow:auto;

}



/* Cards */

.card {

    border:none;

    box-shadow:0 5px 20px rgba(0,0,0,0.15);

}



</style>


</head>


<body>


<!-- Navigation Bar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">


<div class="container">


<a class="navbar-brand" href="<?= base_url('forms'); ?>">

<i class="bi bi-ui-checks-grid"></i>

Dynamic Form Builder

</a>



<button class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navbarMenu">


<span class="navbar-toggler-icon"></span>


</button>




<div class="collapse navbar-collapse" id="navbarMenu">


<ul class="navbar-nav ms-auto">


<li class="nav-item">

<a class="nav-link" href="<?= base_url('forms'); ?>">

<i class="bi bi-list"></i>

Forms

</a>

</li>



<li class="nav-item">

<a class="nav-link" href="<?= base_url('forms/create'); ?>">

<i class="bi bi-plus-circle"></i>

Create Form

</a>

</li>


</ul>


</div>


</div>


</nav>



<!-- Main Content Wrapper Start -->

<div class="main-content"></div>