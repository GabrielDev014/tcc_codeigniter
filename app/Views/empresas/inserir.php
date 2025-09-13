<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Empresas</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Realize o cadastro de empresas</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Lista de Empresas
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <a href="/importar" class = "btn btn-success">Novo</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <table id="datatablesSimple">
                <thead>
                    <th>ID</th>
                    <th>CNPJ Básico</th>
                    <th>Razão Social</th>
                    <th>Natureza jurídica</th>
                    <th>Qualificação</th>
                    <th>Capital Social</th>
                    <th>Porte</th>
                    <th>Ente Federativo Responsável</th>
                </thead>
                <tbody>
                    <?php foreach($empresas as $empresa): ?>
                        <tr>
                            <td><?= $empresa['id'] ?></td>
                            <td><?= $empresa['cnpj_basico']?></td>
                            <td><?= $empresa['razao_social']?></td>
                            <td><?= $empresa['natureza_juridica']?></td>
                            <td><?= $empresa['qualificacao']?></td>
                            <td><?= $empresa['capital_social'] ?></td>
                            <td><?= $empresa['porte'] ?></td>
                            <td><?= $empresa['ente_federativo_responsavel'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
