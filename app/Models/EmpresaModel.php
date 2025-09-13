<?php namespace App\Models;

use CodeIgniter\Model;

class EmpresaModel extends Model
{
    protected $table = 'empresas';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'cnpj_basico', 'razao_social', 'natureza_juridica',
        'qualificacao', 'capital_social', 'porte', 'ente_federativo_responsavel'
    ];
}
