<?php
    $op = $_GET['op'];

    if($op == "novo"){
?>
        <form class="form-horizontal" method="post" action="acoes/controllerCompeticao.php" enctype="multipart/form-data">
            <div class="alert alert-success" role="alert">Nova Competição</div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="nome">Identificação da Competição *</label>
                    <input type="text" name="nome" id="nome" class="form-control" placeholder="Exemplos: Jogo 1, Jogo 2, Prova" required>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="categoria">Categoria a que a Competição Pertence *</label>
                    <select id="categoria" name="categoria" class="form-control" required>
                        <option value="">Selecione a Categoria da Competição</option>
<?php 
        $categoria = $pdo->query("SELECT * FROM momento_esportivo.categoria_competicao ORDER BY id_categoria_competicao ASC");
        while($linha = $categoria->fetch()){
?>
                        <option value="<?php echo encrypt($linha['id_categoria_competicao'],$codificador); ?>"><?php echo $linha['categoria']; ?></option>
<?php
        }
?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="modalidade">Modalidade da Competição *</label>
                    <select id="modalidade" name="modalidade" class="form-control" required>
                        <option value="">Selecione a Modalidade da Competição</option>
<?php 
        $modalidade = $pdo->query("SELECT * FROM momento_esportivo.modalidade ORDER BY id_modalidade ASC");
        while($linha = $modalidade->fetch()){
?>
                        <option value="<?php echo encrypt($linha['id_modalidade'],$codificador); ?>"><?php echo $linha['nome']; ?></option>
<?php
        }
?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    (*) Campos Obrigatórios
                </div>
            </div>

            <input name="acao" type="hidden" id="acao" value="cadastrar">

            <div class="form-group">
                <div class="col-sm-12">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
<?php
    }

    if($op == "editar"){
        $id_rec = filter_var(decrypt($_GET['id'], $codificador), FILTER_SANITIZE_NUMBER_INT);
        $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.competicao WHERE id_competicao = :id_rec");
        $consulta->bindParam(":id_rec", $id_rec);
        $consulta->execute();
        $linha = $consulta->fetch(PDO::FETCH_ASSOC);

        $nome = $linha['nome'];
        $id_categoria = $linha['id_categoria_competicao'];
        $id_modalidade = $linha['id_modalidade'];
?>
        <form class="form-horizontal" method="post" action="acoes/controllerCompeticao.php" enctype="multipart/form-data">
            <div class="alert alert-success" role="alert">Editando Competição</div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="nome">Identificação da Competição *</label>
                    <input value="<?php echo $nome; ?>" type="text" name="nome" id="nome" class="form-control" placeholder="Exemplos: Jogo 1, Jogo 2, Prova" required>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="categoria">Categoria a que a Competição Pertence *</label>
                    <select id="categoria" name="categoria" class="form-control" required>
                        <option value="">Selecione a Categoria da Competição</option>
<?php 
        $categoria = $pdo->query("SELECT * FROM momento_esportivo.categoria_competicao ORDER BY id_categoria_competicao ASC");
        while($linha = $categoria->fetch()){
?>
                        <option value="<?php echo encrypt($linha['id_categoria_competicao'],$codificador); ?>" <?php if($id_categoria == $linha['id_categoria_competicao']){echo "selected";} ?>><?php echo $linha['categoria']; ?></option>
<?php
        }
?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="modalidade">Modalidade da Competição *</label>
                    <select id="modalidade" name="modalidade" class="form-control" required>
                        <option value="">Selecione a Modalidade da Competição</option>
<?php 
        $modalidade = $pdo->query("SELECT * FROM momento_esportivo.modalidade ORDER BY id_modalidade ASC");
        while($linha = $modalidade->fetch()){
?>
                        <option value="<?php echo encrypt($linha['id_modalidade'],$codificador); ?>" <?php if($id_modalidade == $linha['id_modalidade']){echo "selected";} ?>><?php echo $linha['nome']; ?></option>
<?php
        }
?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    (*) Campos Obrigatórios
                </div>
            </div>

            <input name="acao" type="hidden" id="acao" value="editar">
            <input name="id" type="hidden" id="id" value="<?php echo encrypt($id_rec, $codificador); ?>">

            <div class="form-group">
                <div class="col-sm-12">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
<?php
    }

    if($op == "excluir") {
        $id_rec = filter_var(decrypt($_GET['id'], $codificador), FILTER_SANITIZE_NUMBER_INT);
        $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.competicao WHERE id_competicao = :id_rec");
        $consulta->bindParam(":id_rec", $id_rec);
        $consulta->execute();
        $linha = $consulta->fetch(PDO::FETCH_ASSOC);

        $nome = $linha['nome'];
?>
        <form class="form-horizontal" method="post" action="acoes/controllerCompeticao.php">
            <br>
            <div class="alert alert-success" role="alert">
                Confirma a Exclusão da Competição: <b><?php echo $nome; ?></b>?
            </div>

            <input name="id" type="hidden" id="id" value="<?php echo encrypt($id_rec,$codificador); ?>">
            <input name="acao" id="acao" type="hidden" value="excluir">
            
            <div class="col-sm-12">
                <button type="submit" class="btn btn-primary">Excluir</button>
            </div>
        </form>
<?php
    }
?>