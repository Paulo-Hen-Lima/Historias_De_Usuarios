
        <div class="card mt-5">
            <div class="card-header">
                <h5 ><?= isset($aluno) ? "Editar Aluno" : "Novo Aluno" ?></h5>
            </div>
            <div class="card-body">
                <form method="post" action="AlunoController.php?acao=salvar">
                    <input type="hidden" name="id" value="<?= $aluno["id"] ?? '' ?>">

                    <label class="form-label">Nome:</label>
                    <input class="form-control" 
                            type="text" name="nome" 
                            value="<?= $alunos["nome"] ?? '' ?>"
                            required autofocus>

                    <label class="form-label">Email:</label>
                    <input class="form-control" 
                            type="text" name="email" 
                            value="<?= $alunos["email"] ?? '' ?>"
                            required autofocus>


                    <label class="form-label">Senha:</label>
                    <input class="form-control" 
                            type="password" name="senha" 
                            value="<?= $alunos["senha"] ?? '' ?>"
                            required autofocus>

                    
                    
                    <button class="btn btn-primary mt-3" type="submit">Salvar</button>
                </form>
            </div>
        </div>

        