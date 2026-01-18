<?php
/**
 * Configuração principal – NFS-e Salvador
 */

return [

    // 🔐 PRESTADOR
    'prestador_cnpj' => '14757507000107',
   // 'prestador_cnpj' => '02212937003333',
    'prestador_im'   => '1234567',

    // 📄 RPS
    'rps_serie'      => 'A',
    'numero_lote'    => 1,
    'quantidade_rps' => 1,

    // 🧾 SERVIÇO
    'item_lista_servico' => '0107',
    'descricao_servico'  => 'SERVIÇOS PRESTADOS',
    'codigo_municipio'   => '2927408', // Salvador
    'codigo_municipio_tomador' => '9999999',

    // 🔐 CERTIFICADO A1
    'certificado_pfx'    => __DIR__ . '/../certificado/rede.pfx',
    'certificado_senha' => '123456',

    // 🌐 WEBSERVICE
   'wsdl_envio' => 'https://nfse.salvador.ba.gov.br/rps/ENVIOLOTERPS/EnvioLoteRPS.svc',
   'soap_action_envio' => 'http://tempuri.org/RecepcionarLoteRps',


    'xsd_nfse' => __DIR__ . '/../xml/xsd/nfse_salvador.xsd',

    // 📂 PASTAS
    'pastas' => [
        'entrada'               => __DIR__ . '/../entrada/',
        'entrada_processados'   => __DIR__ . '/../entrada/processados/',
        'retorno_protocolos'    => __DIR__ . '/../retorno/',
    ],

    // 📝 LOG
    'log_arquivo' => __DIR__ . '/../logs/nfse.log'
];
