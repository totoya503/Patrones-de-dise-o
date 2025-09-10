<?php

include 'IDocumentosW7.php';
include 'IDocumentosW10.php';

#clases a adaptar
class Word7 implements IDocumentosW7{
    public function open(){
        echo "Abriendo documento word del windows 7 <br>";
    }
}

class Excel7 implements IDocumentosW7{
    public function open(){
        echo "Abriendo documento excel del windows 7 <br>";
    }
}

class Word10 implements IDocumentosW10{
    public function openDocument()
    {
        echo "Abriendo un word del windows 10 <br>" ;
    }
}

#adaptador de documentos del windows 7 a la version 10
class AdapterDoc implements IDocumentosW10{

    private IDocumentosW7 $documento;

    public function __construct(IDocumentosW7 $doc)
    {
        $this->documento = $doc;
    }

    public function openDocument()
    {
        echo "Adaptando documentos con la version 7 a la 10 <br>";
        $this->documento->open();
    }
}


#simulacion de un sistema operativo que abra los documentos
class Sistema {
    public function verDocuments(IDocumentosW10 $documento){
        return $documento->openDocument();
    }
}

#puedes hacer unas pruebas aqui?
$word7 = new Word7();
$excel7 = new Excel7();
$word10 = new Word10();
$adapterWord7 = new AdapterDoc($word7);
$adapterExcel7 = new AdapterDoc($excel7);
$windows = new Sistema();
$windows->verDocuments($adapterWord7);
$windows->verDocuments($adapterExcel7);
$windows->verDocuments($word10);
