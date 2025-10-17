<?php

class Banda{
    private $nome;
    private $criacao;
    private $frontman;

    public function __construct($nome, $criacao, $frontman) {
        $this->nome = $nome;
        $this->criacao = $criacao;
        $this->frontman = $frontman;
    }

    /**
     * Get the value of nome
     */
    public function getNome()
    {
        return $this->nome;
    }

    /**
     * Set the value of nome
     */
    public function setNome($nome): self
    {
        $this->nome = $nome;

        return $this;
    }

    /**
     * Get the value of criacao
     */
    public function getCriacao()
    {
        return $this->criacao;
    }

    /**
     * Set the value of criacao
     */
    public function setCriacao($criacao): self
    {
        $this->criacao = $criacao;

        return $this;
    }

    /**
     * Get the value of frontman
     */
    public function getFrontman()
    {
        return $this->frontman;
    }

    /**
     * Set the value of frontman
     */
    public function setFrontman($frontman): self
    {
        $this->frontman = $frontman;

        return $this;
    }
}
