<?php
/**
 * Reprocessamento automático de erros – NFS-e Salvador
 */

require_once __DIR__ . '/consultar_pendentes.php';
require_once __DIR__ . '/enviar_lote.php';

function reprocessarLotes(array $cfg): void
{
    $dir = $cfg['pastas']['retorno_protocolos'];

    $arquivos = glob($dir . '*.xml');

    foreach ($arquivos as $arquivo) {

        $conteudo = file_get_contents($arquivo);

        /**
         * Detecta protocolo pendente
         */
        if (preg_match('/<Protocolo>(.*?)<\/Protocolo>/', $conteudo, $match)) {

            $protocolo = $match[1];

            echo "Consultando protocolo {$protocolo}\n";

            $retorno = consultarLote($protocolo, $cfg);

            /**
             * Autorizado
             */
            if (strpos($retorno, '<Codigo>100</Codigo>') !== false) {
                echo "Lote {$protocolo} autorizado.\n";
                continue;
            }

            /**
             * Rejeitado definitivo
             */
            if (strpos($retorno, '<Codigo>201</Codigo>') !== false) {
                echo "Lote {$protocolo} rejeitado definitivamente.\n";
                continue;
            }

            /**
             * Erro temporário → reenviar
             */
            if (strpos($retorno, '<Codigo>202</Codigo>') !== false) {

                echo "Reprocessando lote {$protocolo}\n";

                if (preg_match('/<!\[CDATA\[(.*?)\]\]>/', $conteudo, $xmlMatch)) {

                    $xmlOriginal = trim($xmlMatch[1]);

                    enviarLote($xmlOriginal, $cfg);
                }
            }
        }
    }
}
