<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3"><?php echo $titulo; ?></h1>
  <a href="<?php echo site_url('produtos/create'); ?>" class="btn btn-primary">
    Cadastrar Produto
  </a>
</div>

<div class="table-responsive">
<table class="table table-striped table-bordered table-hover">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Categoria</th>
      <th>Nome</th>
      <th>Preço</th>
      <th>Estoque</th>
      <th>Status</th>
      <th>Data Cadastro</th>
      <th style="width: 150px;">Ações</th>
    </tr>
  </thead>
  <tbody>
  <?php if (!empty($produtos)): ?>
    <?php foreach ($produtos as $p): ?>
      <tr>
        <td><?php echo $p->id; ?></td>
        <td><?php echo htmlspecialchars($p->categoria); ?></td>
        <td><?php echo htmlspecialchars($p->nome); ?></td>
        <td>R$ <?php echo number_format($p->preco, 2, ',', '.'); ?></td>
        <td><?php echo $p->estoque; ?></td>
        <td>
          <span class="badge bg-<?php echo $p->status == 'ativo' ? 'success' : 'secondary'; ?>">
            <?php echo ucfirst($p->status); ?>
          </span>
        </td>
        <td><?php echo date('d/m/Y H:i', strtotime($p->data_cadastro)); ?></td>
        <td>
          <a href="<?php echo site_url('produtos/edit/'.$p->id); ?>" class="btn btn-sm btn-warning">Editar</a>
          <a href="<?php echo site_url('produtos/delete/'.$p->id); ?>" class="btn btn-sm btn-danger"
             onclick="return confirm('Tem certeza?');">Excluir</a>
        </td>
      </tr>
    <?php endforeach; ?>
  <?php else: ?>
    <tr><td colspan="8" class="text-center p-5">
      <h5>Nenhum produto cadastrado.</h5>
      <a href="<?php echo site_url('produtos/create'); ?>" class="btn btn-primary">Cadastrar o primeiro</a>
    </td></tr>
  <?php endif; ?>
  </tbody>
</table>
</div>
