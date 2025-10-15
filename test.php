<?php
class Test
{
    private $name;
    private $value;

    public function __construct($name, $value)
    {
        $this->name = $name;
        $this->value = $value;
    }

    public function display()
    {
        echo "Nome: $this->name<br>";
        echo "Valor: $this->value<br>";
    }
}

// Criando e chamando a classe direto
(new Test("Robson1", 42))->display();
