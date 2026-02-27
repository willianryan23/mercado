<h1 class="h3 mb-3"><?php echo $titulo; ?></h1>

<form method="post" action="">
  <div class="mb-3">
    <label class="form-label">Categoria</label>
    <input type="text" name="categoria" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Nome</label>
    <input type="text" name="nome" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Descrição</label>
    <textarea name="descricao" class="form-control" rows="3"></textarea>
  </div>

  <div class="row">
    <div class="col-md-4 mb-3">
      <label class="form-label">Preço</label>
      <input type="number" name="preco" class="form-control" step="0.01" min="0" required>
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Estoque</label>
      <input type="number" name="estoque" class="form-control" min="0" required>
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="ativo">Ativo</option>
        <option value="inativo">Inativo</option>
      </select>
    </div>
  </div>

  <div class="d-flex gap-2">
    <button type="submit" class="btn btn-success">Salvar</button>
    <a href="<?php echo site_url('produtos'); ?>" class="btn btn-secondary">Voltar</a>
  </div>
</form>
