<?php

function consultarNfsePorRps($numero, $config) {

    $client = new SoapClient($config['wsdl'], [
        'trace' => true,
        'exceptions' => true,
        'cache_wsdl' => WSDL_CACHE_NONE
    ]);

    $client->__soapCall('ConsultarNfsePorRps', [
        ['xml' => "
        <ConsultarNfsePorRpsEnvio xmlns='https://nfse.salvador.ba.gov.br/rps/CONSULTANFSE/ConsultaNfse.svcs'>
            <IdentificacaoRps>
                <Numero>{$numero}</Numero>
                <Serie>1</Serie>
                <Tipo>1</Tipo>
            </IdentificacaoRps>
            <Prestador>
                <Cnpj>{$config['cnpj']}</Cnpj>
                <InscricaoMunicipal>{$config['inscricao_municipal']}</InscricaoMunicipal>
            </Prestador>
        </ConsultarNfsePorRpsEnvio>"]
    ]);

    return $client->__getLastResponse();
}
