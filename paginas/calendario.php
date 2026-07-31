<style>
  .dataTables_length,
  .dataTables_filter,
  .dataTables_info,
  .dataTables_paginate {
    display: none !important;
  }
  #tabela th {
    background-image: none !important;
  }
  #tabela th::before,
  #tabela th::after {
      display: none !important;
      content: none !important;
  }
  .col-data {
  text-align: center;
  vertical-align: middle !important; /* centraliza vertical */
  font-size: 18px;
  font-weight: bold;
  }
  a{
  	color: inherit;        
 	  text-decoration: none;
  }
</style>
<?php
  if(!isset($_GET['cal'])){
?>
    <div class="alert alert-success" role="alert">Selecione um dos Calendários</div>
    <div class="talbe-responsive" style="padding: 15px;">
      <table class="table table-hover table-striped table-bordered" id="">
        <thead>
          <tr class="success">
            <th>
              <center>
                Selecione um dos Calendários Abaixo
              </center>
            </th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>
              <center>
                <b>
                  <a href="index.php?pagina=calendario&cal=ev" class="btn btn-lg w-100" style="width: 100%; height: 100%">
                    Eventos Esportivos
                  </a>
                </b>
              </center>
            </td>
          </tr>
           <tr>
            <td>
              <center>
                <b>
                  <a href="index.php?pagina=calendario&cal=pr" class="btn btn-lg w-100" style="width: 100%; height: 100%">
                    Premiações
                  </a>
                </b>
              </center>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
<?php
  }
  elseif($_GET['cal'] == "ev"){
    $consulta = $pdo->query("SELECT * FROM momento_esportivo.calendario WHERE flag = 1 ORDER BY data ASC, hora ASC");

    $linhas = $consulta->fetchAll(PDO::FETCH_ASSOC);
    
    $agrupado = [];

    foreach ($linhas as $linha) {
      $agrupado[$linha['data']][] = $linha;
    }

    $formatador_data = new IntlDateFormatter('pt_BR', IntlDateFormatter::LONG, IntlDateFormatter::NONE);
  ?>
  <div class="alert alert-success" role="alert">Quadro Horário das Atividades Esportivas</div>
  <div class="table-responsive" style="padding: 15px">
    <table class="table table-hover table-striped table-bordered" id="tabela">
      <thead>
        <tr class="success">
          <th>Data</th>
          <th>Horário</th>
          <th>Evento</th>
          <th>Local</th>
        </tr>
      </thead>
      <tbody>
  <?php foreach ($agrupado as $dataOriginal => $eventos): ?>
          <?php $dataFormatada = $formatador_data->format(strtotime($dataOriginal)); ?>

          <?php foreach ($eventos as $index => $linha): ?>
            <?php
              $evento = $linha['evento'];
              $hora = date('H:i', strtotime($linha['hora']));
              $local = $linha['local'];
            ?>

            <tr>
              <?php if ($index === 0): ?>
                <td rowspan="<?php echo count($eventos); ?>" class="col-data">
                  <?php echo $dataFormatada; ?>
                </td>
              <?php endif; ?>

              <td><?php echo $hora; ?></td>
              <td><?php echo $evento; ?></td>
              <td><?php echo $local; ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php 
  }
  else{
$consulta = $pdo->query("SELECT * FROM momento_esportivo.calendario WHERE flag = 2 ORDER BY data ASC, hora ASC");

    $linhas = $consulta->fetchAll(PDO::FETCH_ASSOC);
    
    $agrupado = [];

    foreach ($linhas as $linha) {
      $agrupado[$linha['data']][] = $linha;
    }

    $formatador_data = new IntlDateFormatter('pt_BR', IntlDateFormatter::LONG, IntlDateFormatter::NONE);
  ?>
  <div class="alert alert-success" role="alert">Quadro Horário das Premiações</div>
  <div class="table-responsive" style="padding: 15px">
    <table class="table table-hover table-striped table-bordered" id="tabela">
      <thead>
        <tr class="success">
          <th>Data</th>
          <th>Horário</th>
          <th>Evento</th>
          <th>Observações</th>
          <th>Local</th>
        </tr>
      </thead>
      <tbody>
  <?php foreach ($agrupado as $dataOriginal => $eventos): ?>
          <?php $dataFormatada = $formatador_data->format(strtotime($dataOriginal)); ?>

          <?php foreach ($eventos as $index => $linha): ?>
            <?php
              $evento = $linha['evento'];
              $hora = date('H:i', strtotime($linha['hora']));
              $obs = $linha['obs'];
              $local = $linha['local'];
            ?>

            <tr>
              <?php if ($index === 0): ?>
                <td rowspan="<?php echo count($eventos); ?>" class="col-data">
                  <?php echo $dataFormatada; ?>
                </td>
              <?php endif; ?>

              <td><?php echo $hora; ?></td>
              <td><?php echo $evento; ?></td>
              <td><?php echo $obs; ?></td>
              <td><?php echo $local; ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php 
  }
?>