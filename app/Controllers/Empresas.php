<?php namespace App\Controllers;

use App\Models\EmpresaModel;

class Empresas extends BaseController
{
    public function index()
    {
        $model = new EmpresaModel();
        $data['empresas'] = $model->findAll();
        return view('empresas/index', $data);
    }

    public function inserir()
    {
        $model = new EmpresaModel();
        $data['empresas'] = $model->findAll();
        return view('empresas/inserir', $data);
    }

    public function importar()
    {
        ini_set('max_execution_time', 0);
        ini_set('memory_limit', '-1');  

        $inicio = microtime(true);

        $caminhoArquivo = 'uploads/empresas.txt';
        $leituraArquivo = fopen($caminhoArquivo, "r");

        $limite = 1000;
        $dados = [];
        $contador = 0;

        $empresasModel = new EmpresaModel();

        while (($linha = fgets($leituraArquivo))) {
            $campos = explode(';', trim($linha));

            if (count($campos) < 7) {
                continue;
            }

            $dados[] = [
                'cnpj_basico' => $campos[0],
                'razao_social' => $campos[1],
                'natureza_juridica' => $campos[2],
                'qualificacao' => $campos[3],
                'capital_social' => $campos[4],
                'porte' => $campos[5],
                'ente_federativo_responsavel' => $campos[6]
            ];

            if (count($dados) >= $limite) {
                $empresasModel->insertBatch($dados);
                $contador += count($dados);
                $dados = [];
            }
        }

        if (!empty($dados)) {
            $empresasModel->insertBatch($dados);
            $contador += count($dados);
        }

        fclose($leituraArquivo);

        $fim = microtime(true);
        $tempo = round($fim - $inicio, 2);
        $usoMemoriaMB = round(memory_get_peak_usage(true) / 1024 / 1024, 2);

        return "Importação concluída com sucesso!<br>
            Total de registros: {$contador}.<br>
            Tempo total: {$tempo} segundos.<br>
            Pico de memória: {$usoMemoriaMB} MB";
    }
}


