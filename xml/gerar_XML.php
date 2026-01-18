<?php
/**
 * Geração manual do XML NFS-e Salvador
 */
function formatoNumero($valor)
{
    return number_format((float) str_replace(',', '.', $valor), 2, '.', '');
}

function formatoData($data)
{
    // aceita 13/12/2025
    $dt = DateTime::createFromFormat('d/m/Y', $data);
    return $dt ? $dt->format('Y-m-d') : date('Y-m-d');
}

function gerarXmlDoTxt(string $arquivoTxt, array $cfg): string
{
    if (!file_exists($arquivoTxt)) {
        throw new Exception('Arquivo TXT não encontrado.');
    }

    $linhas = file($arquivoTxt, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    $rpsXml = '';

    foreach ($linhas as $linha) {

        $dados = explode('|', $linha);

        /*
         * Layout esperado do TXT (exemplo)
         * 0  CNPJ Tomador
         * 1  Razão Social
         * 2  Município
         * 3  UF
         * 4  Valor Serviço
         * 5  ISS
         * 6  Data Emissão
         * 7  Número RPS
         */

        $cnpjTomador   = $dados[0];
        $nomeTomador   = htmlspecialchars($dados[1]);
        $municipio     = htmlspecialchars($dados[2]);
        $uf            = $dados[3];
        $valorServico   = formatoNumero($dados[4]);
        $aliquota       = formatoNumero($dados[5]);
        $dataEmissao    = formatoData($dados[6]);
        $itemLista      = $dados[7];
        $valorIss      = number_format($dados[5], 2, '.', '');
        $numeroRps     = $dados[7];

        $rpsXml .= "
        <Rps>
            <InfRps>
                <IdentificacaoRps>
                    <Numero>{$numeroRps}</Numero>
                    <Serie>{$cfg['rps_serie']}</Serie>
                    <Tipo>1</Tipo>
                </IdentificacaoRps>
                <DataEmissao>{$dataEmissao}</DataEmissao>
                <NaturezaOperacao>1</NaturezaOperacao>
                <RegimeEspecialTributacao>6</RegimeEspecialTributacao>
                <OptanteSimplesNacional>1</OptanteSimplesNacional>
                <IncentivadorCultural>2</IncentivadorCultural>
                <Status>1</Status>

                <Servico>
                    <Valores>
                        <ValorServicos>{$valorServico}</ValorServicos>
                        <ValorIss>{$valorIss}</ValorIss>
                        <IssRetido>2</IssRetido>
                    </Valores>
                    <ItemListaServico>{$cfg['item_lista_servico']}</ItemListaServico>
                    <Discriminacao>{$cfg['descricao_servico']}</Discriminacao>
                    <CodigoMunicipio>{$cfg['codigo_municipio']}</CodigoMunicipio>
                </Servico>

                <Tomador>
                    <IdentificacaoTomador>
                        <CpfCnpj>
                            <Cnpj>{$cnpjTomador}</Cnpj>
                        </CpfCnpj>
                    </IdentificacaoTomador>
                    <RazaoSocial>{$nomeTomador}</RazaoSocial>
                    <Endereco>
                        <Endereco>{$municipio}</Endereco>
                        <CodigoMunicipio>{$cfg['codigo_municipio_tomador']}</CodigoMunicipio>
                        <Uf>{$uf}</Uf>
                    </Endereco>
                </Tomador>

            </InfRps>
        </Rps>";
    }

    $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<EnviarLoteRpsEnvio xmlns="http://www.abrasf.org.br/nfse.xsd">
    <LoteRps>
        <NumeroLote>{$cfg['numero_lote']}</NumeroLote>
        <Cnpj>{$cfg['prestador_cnpj']}</Cnpj>
        <InscricaoMunicipal>{$cfg['prestador_im']}</InscricaoMunicipal>
        <QuantidadeRps>{$cfg['quantidade_rps']}</QuantidadeRps>
        <ListaRps>
            {$rpsXml}
        </ListaRps>
    </LoteRps>
</EnviarLoteRpsEnvio>
XML;

    return $xml;
}
