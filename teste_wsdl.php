<?php
$wsdl = 'https://nfse.salvador.ba.gov.br/nfse/services/NfseWSService?wsdl';

$client = new SoapClient($wsdl, [
    'trace' => true,
    'exceptions' => true
]);

var_dump($client->__getFunctions());
