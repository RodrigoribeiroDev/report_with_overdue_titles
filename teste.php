 <?php
 public function onAction($param = null) 
    {
        try
        {
            TTransaction::open(MAIN_DATABASE);

            $widths = [30, 120, 120, 120, 120, 120, 60, 120, 120, 120, 155];

            $tr = new TTableWriterPDF($widths, 'P', 'A4');
            $tr->addStyle('title',    'Courier', '8', 'B', '#000000', '#f0f0f0'    );
            $tr->addStyle('data',     'Courier',     '8', '',  '#000000', '#ffffff'    );
            $tr->addStyle('forme',     'Courier',    '10', '','#ffffff', '#000000'    );
            $tr->addStyle('noborder', 'Courier',     '8', '',  '#000000', '#ffffff',0  );
            $tr->addStyle('noborderb','Courier',     '8', 'B', '#000000', '#ffffff',0  );
            $tr->addStyle('border_t', 'Courier',     '8', '',  '#000000', '#ffffff','T');
            $tr->addStyle('border_b', 'Courier',     '8', '',  '#000000', '#ffffff','B');
            $tr->addStyle('no_border_title', 'Courier', '14', 'B', '#000000', '#ffffff', '' );
            $tr->addStyle('no_border_data', 'Courier', '8', '', '#000000', '#ffffff', '');

            $empresa = Parametro::dadosEmpresa();

         //  $tr->addRow();
          // $tr->addCell($empresa->tigeemp, 'center', "no_border_title", 11);

            //PEGANDO DADOS DO FORMULARIO
            $data = $this->form->getData();
            $today = date('Y-m-d');

            $this->form->setData($data);

            //Acessando a tabela fornece
            $fornece = Fornece::where('codifor', '=', $data->codifor)->first();

            $pdf = $tr->getNativeWriter();

            $pdf->AliasNbPages();
            $numero = $pdf->PageNo(); //número da página atual    
            $pdf->setFillColor(255,255,255);

            $pdf->SetFont('Arial', '', 11); 
            $pdf->Cell(0, 12,'Data: ' .  Funcoes::dataBR($today), 0, 1, 'R');
            $pdf->Cell(0, 12, utf8_decode("Página: {$numero}/{nb}"), 0, 1, 'R');

            $pdf->SetFont('Arial', 'B', 15);
            $pdf->Cell(0, 15, utf8_decode($empresa->tigeemp), 0, 1, 'R');
            $pdf->setX(30);
            $pdf->Ln(5);

            $pdf->SetFont('Courier','',8);
            $pdf->Cell(0,4, utf8_decode($empresa->enderec .','. $empresa->numeros .'-'.$empresa->bair_ro . '-' .$empresa->cida_de.'-'.$empresa->esta_do), 0, 1, 'C');
            $pdf->Ln(6);
            $pdf->Cell(0,1, Funcoes::Telbr($empresa->tele_fo) .' - '. Funcoes::Telbr($empresa->numefax), 0, 1, 'C');
            $pdf->Ln(10);

            $pdf->SetFont('Arial', 'B', 13);
            $pdf->Cell(0, 8, 'Inteligence ERP', 0, 1, 'C');
            $pdf->Ln(10);

            $pdf->SetFont('Arial', '', 13);
            $pdf->Cell(0, 5, 'Contas a Pagar - Ficha Financeira', 0, 1, 'C');

            // Retangulo 

            // Definir posição e dimensões do retângulo

            $tr->addRow();

            // Configurações do Retângulo

            $rectX = 28; // Posição X do canto superior esquerdo do retângulo
            $rectY = $pdf->getY(); // Posição Y do canto superior esquerdo do retângulo
            $rectWidth = 546; // Largura do retângulo
            $rectHeight = 70; // Altura do retângulo

            // retângulo
            $pdf->Rect($rectX, $rectY, $rectWidth, $rectHeight);

            $pdf->setFont('Courier', 'B', 8);

            $pdf->setY($rectY + 5);
            $pdf->setX($rectX + 5);

            $nomeFornecedor = $fornece->nomefor ?? 'Fornecedor não informado';

            $pdf->Cell(0, 10, utf8_decode('Fornecedor '), 0, 1, 'L');

            $pdf->setY($pdf->getY() + 1 );
            $pdf->setX($pdf->getX() + 55 );

            $pdf->setFont('Courier', 'B', 8);
            $pdf->cell(0, -12, utf8_decode(':  ' . $fornece->nomefor)  . ' - Cod: '. ($fornece->codifor), 0, 1);

                //Endereço
            $tr->addRow();

            $pdf->setY($rectY + 15);
            $pdf->setX($rectX + 5);

            $pdf->cell(0, 10, utf8_decode('Endereço '), 0, 1);

            $pdf->setY($pdf->getY() + 1 );
            $pdf->setX($pdf->getX() + 55 );

            $pdf->setFont('Courier', 'B', 8);
            $pdf->cell(0, -12, utf8_decode(':  ' . $fornece->enderec . ' - Bairro: ' . $fornece->bair_ro), 0, 1);

            $tr->addRow();

            $pdf->setY($rectY + 25);
            $pdf->setX($rectX + 5);

            $pdf->cell(0, 10, utf8_decode('Cidade '), 0, 1);

            $pdf->setY($pdf->getY() + 1 );
            $pdf->setX($pdf->getX() + 55 );

            $pdf->setFont('Courier', 'B', 8);
            $pdf->cell(0, -12, utf8_decode(':  ' . $fornece->cida_de . ' - UF:' . $fornece->esta_do . ' - CEP: ' . $fornece->numecep), 0, 1);

            //CPF 

            $tr->addRow();

            $pdf->setY($rectY + 35);
            $pdf->setX($rectX + 5);

            $pdf->cell(0, 10, utf8_decode('CNPJ/CPF '), 0, 1);

            $pdf->setY($pdf->getY() + 1 );
            $pdf->setX($pdf->getX() + 55 );

            $pdf->setFont('Courier', 'B', 8);
            $pdf->cell(0, -12, utf8_decode(':  ' . $fornece->numecgc . ' - Insc. Estadual: '. $fornece->inscest), 0, 1);

                //CONTATOS

            $tr->addRow();

            $pdf->setY($rectY + 45);
            $pdf->setX($rectX + 5);

            $pdf->cell(0, 10, utf8_decode('Contatos '), 0, 1);

            $pdf->setY($pdf->getY() + 1 );
            $pdf->setX($pdf->getX() + 55 );

            $pdf->setFont('Courier', 'B', 8);
            $pdf->cell(0, -12, utf8_decode(':  ' . $fornece->contato), 0, 1);

            //telefone

            $tr->addRow();

            $pdf->setY($rectY + 55);
            $pdf->setX($rectX + 5);

            $pdf->cell(0, 10, utf8_decode('Telefone '), 0, 1);

            $pdf->setY($pdf->getY() + 1 );
            $pdf->setX($pdf->getX() + 55 );

            $pdf->setFont('Courier', 'B', 8);
            $pdf->cell(0, -12, utf8_decode(':  ' . ($fornece->tele_fo)), 0, 1);

            $pdf->setY($rectY + 70);

            //EXIBINDO OS NOMES DOS CAMPOS E ADICIONANDO ESTILO A ELES
            $tr->addCell('TP','center','title');
            $tr->addCell('N° Docume','left','title');
            $tr->addCell('N° Origem','left','title');
            $tr->addCell('Emissão','center','title');
            $tr->addCell('Vencime','center','title');
            $tr->addCell('Pagamen','center','title');
            $tr->addCell('Dias','center','title');
            $tr->addCell('Portador','center','title');
            $tr->addCell('Valor Venda','center','title');
            $tr->addCell('Valor Pago','center','title');
            $tr->addCell('Juros/Descontos','center','title');

            //ACESSANDO A TABELA APAGAR E PERCORENDO OS ITENS PARA EXIBIR
            $repository = new TRepository('Apagar');
            $criteria   = new TCriteria();
            $criteria->add(new TFilter("codifor", '=', $data->codifor));
            $criteria->add(new TFilter('dataven', '<', date('Y-m-d')));
            $registros = $repository->load($criteria);
            
            //INCREMENTANDO O TOTAL DE REGISTROS
            $quantidRegiste = 0;

            foreach ($registros as $dados) {

                if(empty($dados->datapag)){
                $dataven    = new DateTime($dados->dataven);
                $dataHoje   = new DateTime();
                $diferenca  = $dataHoje->diff($dataven);
                $dias = $diferenca->days;
                }else{
                    $dias = 0;
                }

                $tr->addRow();
                $tr->addCell($dados->tipomov, '', 'data');
                $tr->addCell($dados->numedoc, '', 'data');
                $tr->addCell($dados->numeori, '', 'data');
                $tr->addCell($dados->datacom, '', 'data');
                $tr->addCell($dados->dataven, '', 'data');
                $tr->addCell($dados->datapag, '', 'data');
                $tr->addCell($dias, '', 'data');//dias em atraso
                $tr->addCell("", '', 'data');
                $tr->addCell($dados->valorve, '', 'data');
                $tr->addCell($dados->valorpg, '', 'data');
                $tr->addCell("0,00", '', 'data');

            }
                  //$quantidRegiste++;

                  //quantidade de titulos
                 //$tr->addRow();
                 //$tr->addCell('Quantidade de títulos ', 'left', 'noborder',3);
                 //$tr->addCell(':  '.$quantidRegiste, 'left', 'noborder',8);
                    $tr->addRow();
                    $tr->addCell('Resumo informativo', 'left', 'title', 11);

            foreach ($registros as $totalAtraso) {
                

                if(empty($totalAtraso->datapag)){
                $tr->addRow();
                $tr->addCell('Título Atrasado : ' .$totalAtraso->dataven, '', 'noborder', 11);
                $dataven = new DateTime($totalAtraso->dataven);
                $dataHoje = new DateTime();

                // Diferença entre hoje e o vencimento
                $diferenca = $dataHoje->diff($dataven);

                // Pegando apenas a quantidade de dias
                $totalAtraso = $diferenca->days;

                $tr->addRow();
                $tr->addCell('Dias em atraso: -'. $totalAtraso, '', 'noborder');
                }

              

            }

            //IMPRIMINDO PDF
            $file = 'report_'.uniqid().".pdf";

            if (!file_exists("app/output/{$file}") || is_writable("app/output/{$file}"))
            {
                $tr->save("app/output/{$file}");
            }
            else
            {
                throw new Exception(_t('Permission denied') . ': ' . "app/output/{$file}");
            }

            TPage::openFile("app/output/{$file}");

            //parent::openFile($tr);
            TTransaction::close();
            }
            catch (Exception $e)
            {
                new TMessage('error', $e->getMessage());
            }
    }