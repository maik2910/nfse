<?php

function consultarLote($protocolo, $config) {

    $client = new SoapClient($config['wsdl'], [
        'trace' => true,
        'exceptions' => true,
        'cache_wsdl' => WSDL_CACHE_NONE
    ]);

    $client->__soapCall('ConsultarSituacaoLoteRps', [
        ['xml' => "
        <ConsultarSituacaoLoteRpsEnvio xmlns='https://nfse.salvador.ba.gov.br/rps/CONSULTALOTERPS/ConsultaLoteRPS.svc'>
            <Prestador>
                <Cnpj>{$config['cnpj']}</Cnpj>
                <InscricaoMunicipal>{$config['inscricao_municipal']}</InscricaoMunicipal>
            </Prestador>
            <Protocolo>{$protocolo}</Protocolo>
        </ConsultarSituacaoLoteRpsEnvio>"]
    ]);

    return $client->__getLastResponse();
}
