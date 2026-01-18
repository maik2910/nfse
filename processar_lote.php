<?php
/**
 * Processamento principal – NFS-e Salvador
 */

$cfg = require __DIR__ . '/config/config.php';

require __DIR__ . '/xml/gerar_xml.php';

require __DIR__ . '/xml/validar_xsd.php';
require __DIR__ . '/xml/assinar_xml.php';
require __DIR__ . '/webservice/enviar_lote.php';

try {

    $arquivoTxt = $cfg['pastas']['entrada'] . 'rps_salvador.txt';

    if (!file_exists($arquivoTxt)) {
        throw new Exception('Arquivo TXT não encontrado.');
    }

    /**
     * 1️⃣ GERAR XML
     */
    $xml = gerarXmlDoTxt($arquivoTxt, $cfg);
    file_put_contents('debug.xml', $xml);
    /**
     * 2️⃣ VALIDAR XSD (ANTES DE ASSINAR)
     */
    $xsd = __DIR__ . '/xml/xsd/nfse_salvador.xsd';
  //  validarXmlXsd($xml, $xsd);
// 1️⃣ Valida XML SEM assinatura
 //    validarXmlXsd($xml, $cfg['xsd_nfse']);
    /**
     * 3️⃣ ASSINAR XML
     */
    $xmlAssinado = assinarXml($xml, $cfg);

    /**
     * 4️⃣ ENVIAR SOAP
     */
    $retorno = enviarLote($xmlAssinado, $cfg);

    file_put_contents(
        $cfg['pastas']['retorno_protocolos'] .
        'retorno_' . date('Ymd_His') . '.xml',
        $retorno
    );

    echo "Lote processado com sucesso.\n";

} catch (Exception $e) {

    file_put_contents(
        $cfg['log_arquivo'],
        '[' . date('Y-m-d H:i:s') . '] ERRO: ' . $e->getMessage() . PHP_EOL,
        FILE_APPEND
    );

    echo "ERRO: " . $e->getMessage() . PHP_EOL;
}
