<?php

function enviarLote(string $xmlAssinado, array $cfg): string
{
    $soapEnvelope = <<<XML
<?xml version="1.0" encoding="utf-8"?>
<soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
               xmlns:xsd="http://www.w3.org/2001/XMLSchema"
               xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
  <soap:Body>
    <RecepcionarLoteRps xmlns="http://tempuri.org/">
      <xml><![CDATA[$xmlAssinado]]></xml>
    </RecepcionarLoteRps>
  </soap:Body>
</soap:Envelope>
XML;

    $headers = [
        "Content-Type: text/xml; charset=utf-8",
        "SOAPAction: \"{$cfg['soap_action_envio']}\"",
        "Content-Length: " . strlen($soapEnvelope)
    ];

    $ch = curl_init($cfg['wsdl_envio']);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $soapEnvelope,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false
    ]);

    $response = curl_exec($ch);

    if ($response === false) {
        throw new Exception('Erro cURL: ' . curl_error($ch));
    }

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200) {
        throw new Exception("Erro HTTP {$httpCode} no envio SOAP.");
    }

    return $response;
}
