
        
        <h5 class="mt-5">Lista Alunos</h5>
        
        <a href="AlunoController.php?acao=novo" class="btn btn-success btn-sm">Adicionar Aluno</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Senha</th>
                    <th class="col-md-2">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alunos as $aluno): ?>
                    <tr>
                        <td><?= $aluno['id']; ?></td>
                        <td><?= $aluno['nome']; ?></td>
                        <td><?= $aluno['email']; ?></td>
                        <td><?= $aluno['senha']; ?></td>

                        <td class="">
                            <a href="AlunoController.php?acao=editar&id=<?= $aluno['id']; ?>" 
                                class="btn btn-primary btn-sm">
                                Editar
                            </a>
                            <a href="AlunoController.php?acao=excluir&id=<?= $aluno['id']; ?>" 
                                class="btn btn-danger btn-sm">
                                    Remover
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

