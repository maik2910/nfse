<?php

function validarXmlXsd(string $xml, string $xsdPath): void
{
    libxml_use_internal_errors(true);

    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->loadXML($xml);

    if (!file_exists($xsdPath)) {
        throw new Exception('XSD não encontrado: ' . $xsdPath);
    }

    // VALIDA APENAS ESTRUTURA (SEM ASSINATURA DIGITAL)
    if (!$dom->schemaValidate($xsdPath)) {

        $erros = libxml_get_errors();
        libxml_clear_errors();

        $mensagem = "XML inválido segundo o XSD:\n";
        foreach ($erros as $erro) {
            $mensagem .= trim($erro->message) . "\n";
        }

        throw new Exception($mensagem);
    }
}
