<?php
/**
 * Assinatura XML NFS-e Salvador
 * Certificado A1 (.pfx)
 */

function assinarXml(string $xml, array $cfg): string
{
    if (!file_exists($cfg['certificado_pfx'])) {
        throw new Exception('Certificado A1 não encontrado.');
    }

    $pfx = file_get_contents($cfg['certificado_pfx']);

    if (!openssl_pkcs12_read($pfx, $certs, $cfg['certificado_senha'])) {
        throw new Exception('Senha do certificado inválida.');
    }

    $privateKey = openssl_pkey_get_private($certs['pkey']);
    $publicCert = $certs['cert'];

    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = false;
    $dom->loadXML($xml);

    /**
     * Assina o nó InfRps (padrão Salvador)
     */
    $xpath = new DOMXPath($dom);
    $xpath->registerNamespace('ns', 'http://www.abrasf.org.br/nfse.xsd');

    $nodes = $xpath->query('//ns:InfRps');

    if ($nodes->length === 0) {
        throw new Exception('Tag InfRps não encontrada para assinatura.');
    }

    foreach ($nodes as $node) {

        $id = 'RPS' . uniqid();
        $node->setAttribute('Id', $id);

        /**
         * Digest
         */
        $canonical = $node->C14N(true, false);
        $digestValue = base64_encode(hash('sha1', $canonical, true));

        /**
         * SignedInfo
         */
        $signedInfo = "
        <SignedInfo xmlns=\"http://www.w3.org/2000/09/xmldsig#\">
            <CanonicalizationMethod Algorithm=\"http://www.w3.org/TR/2001/REC-xml-c14n-20010315\"/>
            <SignatureMethod Algorithm=\"http://www.w3.org/2000/09/xmldsig#rsa-sha1\"/>
            <Reference URI=\"#{$id}\">
                <Transforms>
                    <Transform Algorithm=\"http://www.w3.org/2000/09/xmldsig#enveloped-signature\"/>
                    <Transform Algorithm=\"http://www.w3.org/TR/2001/REC-xml-c14n-20010315\"/>
                </Transforms>
                <DigestMethod Algorithm=\"http://www.w3.org/2000/09/xmldsig#sha1\"/>
                <DigestValue>{$digestValue}</DigestValue>
            </Reference>
        </SignedInfo>";

        /**
         * Assinatura
         */
        openssl_sign(
            $signedInfo,
            $signature,
            $privateKey,
            OPENSSL_ALGO_SHA1
        );

        $signatureValue = base64_encode($signature);

        /**
         * XML Signature
         */
        $signatureXml = "
        <Signature xmlns=\"http://www.w3.org/2000/09/xmldsig#\">
            {$signedInfo}
            <SignatureValue>{$signatureValue}</SignatureValue>
            <KeyInfo>
                <X509Data>
                    <X509Certificate>" .
                        str_replace(
                            ["-----BEGIN CERTIFICATE-----", "-----END CERTIFICATE-----", "\n", "\r"],
                            '',
                            $publicCert
                        ) .
                    "</X509Certificate>
                </X509Data>
            </KeyInfo>
        </Signature>";

        $sigDoc = new DOMDocument();
        $sigDoc->loadXML($signatureXml);

        $node->appendChild(
            $dom->importNode($sigDoc->documentElement, true)
        );
    }

    return $dom->saveXML();
}
