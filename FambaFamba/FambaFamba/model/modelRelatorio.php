<?php

class RelatorioVeiculo
{
    private $veiculo;
    private $mes;
    private $ano;
    private $viagens;
    private $abastecimentos;
    private $manutencoes;

    function __construct($veiculo, $mes, $ano, $viagens, $abastecimentos, $manutencoes)
    {
        $this->veiculo = $veiculo;
        $this->mes = $mes;
        $this->ano = $ano;
        $this->viagens = $viagens;
        $this->abastecimentos = $abastecimentos;
        $this->manutencoes = $manutencoes;
    }

    public function getVeiculo()
    {
        return $this->veiculo;
    }

    public function getMes()
    {
        return $this->mes;
    }

    public function getAno()
    {
        return $this->ano;
    }

    public function getViagens()
    {
        return $this->viagens;
    }

    public function getAbastecimentos()
    {
        return $this->abastecimentos;
    }

    public function getManutencoes()
    {
        return $this->manutencoes;
    }

    // ---------- Totais calculados ----------

    public function getTotalViagens()
    {
        return count($this->viagens);
    }

    // Soma (kmFinal - kmInicial) das viagens ja concluidas
    public function getKmRodados()
    {
        $km = 0;
        foreach ($this->viagens as $viagem) {
            if ($viagem->getKmFinal() !== null && $viagem->getKmInicial() !== null) {
                $km += $viagem->getKmFinal() - $viagem->getKmInicial();
            }
        }
        return $km;
    }

    public function getTotalAbastecimentos()
    {
        return count($this->abastecimentos);
    }

    public function getTotalLitros()
    {
        $litros = 0;
        foreach ($this->abastecimentos as $abastecimento) {
            $litros += $abastecimento->getLitros();
        }
        return $litros;
    }

    public function getCustoCombustivel()
    {
        $custo = 0;
        foreach ($this->abastecimentos as $abastecimento) {
            $custo += $abastecimento->getCusto();
        }
        return $custo;
    }

    public function getTotalManutencoes()
    {
        return count($this->manutencoes);
    }

    public function getCustoManutencao()
    {
        $custo = 0;
        foreach ($this->manutencoes as $manutencao) {
            $custo += $manutencao->getCusto();
        }
        return $custo;
    }

    public function getCustoTotal()
    {
        return $this->getCustoCombustivel() + $this->getCustoManutencao();
    }

    // Quilometros por litro (0 se nao houve abastecimentos)
    public function getConsumoMedio()
    {
        $litros = $this->getTotalLitros();
        if ($litros > 0) {
            return round($this->getKmRodados() / $litros, 2);
        }
        return 0;
    }
}
