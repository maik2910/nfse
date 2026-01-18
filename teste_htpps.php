<?php

$xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<EnviarLoteRpsEnvio xmlns="http://www.abrasf.org.br/nfse.xsd">
  <LoteRps>
    <NumeroLote>1</NumeroLote>
    <Cnpj>14757507000107</Cnpj>
    <InscricaoMunicipal>1234567</InscricaoMunicipal>
    <QuantidadeRps>1</QuantidadeRps>
    <ListaRps/>
  </LoteRps>
</EnviarLoteRpsEnvio>
XML;

$client = new SoapClient(null, [
    'location'   => 'https://nfse.sefaz.salvador.ba.gov.br/envioloterps/envioloterps.svc',
    'uri'        => 'https://www.abrasf.org.br/nfse.xsd',
    'trace'      => true,
    'exceptions' => true,
    'encoding'   => 'UTF-8'
]);

try {
    $response = $client->__soapCall(
        'RecepcionarLoteRps', // 👈 ESTE NOME TEM QUE SER EXATO
        [$xml]
    );

    echo "<pre>";
    var_dump($response);
    echo "</pre>";

} catch (SoapFault $e) {
    echo "<b>ERRO SOAP:</b><br>";
    echo $e->getMessage();
}

echo "<h3>REQUEST</h3><pre>";
echo htmlspecialchars($client->__getLastRequest() ?? '');
echo "</pre>";

echo "<h3>RESPONSE</h3><pre>";
echo htmlspecialchars($client->__getLastResponse() ?? '');
echo "</pre>";
