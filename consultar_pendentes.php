<?php
/**
 * Consulta de lote pendente – NFS-e Salvador
 */

function consultarLote(string $protocolo, array $cfg): string
{
    if (empty($protocolo)) {
        throw new Exception('Protocolo não informado.');
    }

    $xmlConsulta = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<ConsultarLoteRpsEnvio xmlns="http://www.abrasf.org.br/nfse.xsd">
    <Prestador>
        <Cnpj>{$cfg['prestador_cnpj']}</Cnpj>
        <InscricaoMunicipal>{$cfg['prestador_im']}</InscricaoMunicipal>
    </Prestador>
    <Protocolo>{$protocolo}</Protocolo>
</ConsultarLoteRpsEnvio>
XML;

    $soap = <<<SOAP
<?xml version="1.0" encoding="UTF-8"?>
<soapenv:Envelope
 xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
 xmlns:nfse="http://www.abrasf.org.br/nfse.xsd">
 <soapenv:Header/>
 <soapenv:Body>
  <nfse:ConsultarLoteRps>
   <nfse:ConsultarLoteRpsEnvio>
    <![CDATA[
    {$xmlConsulta}
    ]]>
   </nfse:ConsultarLoteRpsEnvio>
  </nfse:ConsultarLoteRps>
 </soapenv:Body>
</soapenv:Envelope>
SOAP;

    $headers = [
        "Content-Type: text/xml; charset=utf-8",
        "SOAPAction: \"ConsultarLoteRps\""
    ];

    $ch = curl_init();

    curl_setopt_array($ch, [
        CURLOPT_URL            => $cfg['wsdl_consulta'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $soap,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_TIMEOUT        => 120
    ]);

    $response = curl_exec($ch);

    if ($response === false) {
        throw new Exception('Erro CURL: ' . curl_error($ch));
    }

    curl_close($ch);

    file_put_contents(
        $cfg['pastas']['retorno_protocolos'] . 'consulta_' . date('Ymd_His') . '.xml',
        $response
    );

    return $response;
}
