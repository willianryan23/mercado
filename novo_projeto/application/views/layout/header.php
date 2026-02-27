<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title><?php echo isset($titulo) ? $titulo : 'CRUD Produtos'; ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="<?php echo site_url('produtos'); ?>">CRUD Produtos</a>
  </div>
</nav>
<div class="container">
