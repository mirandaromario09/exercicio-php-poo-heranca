# Sistema de Herança com Classes no POO

Este exercício explora o conceito de **herança** em PHP, onde uma classe filha reaproveita atributos e métodos de uma classe pai, além de adicionar seus próprios métodos especializados.

## Enunciado

Crie uma classe base chamada `Ranger` que represente um personagem genérico com:

- **Atributos públicos**:
  - `$nome` — nome do personagem
  - `$vida` — pontos de vida
  - `$dano` — dano causado em ataques

- **Métodos**:
  1. **`atacar($alvo)`** — chama o método `receberDano()` do alvo, passando o dano do atacante, e exibe uma mensagem de ataque.
  2. **`receberDano($dano)`** — reduz a vida do personagem com o dano recebido. Se a vida chegar a 0 ou menos, exibe que o personagem morreu e encerra o programa.
  3. **`checarVida()`** — exibe o nome e a vida atual do personagem.

Em seguida, crie duas **subclasses** que herdam de `Ranger`:

### Pathfinder
- **`usarFlask()`** — cura o personagem. Se a vida for menor que 50, a cura é de 40. Caso contrário, a cura é de 20.

### Deadeye
- **`temporalRift($alvo)`** — volta no tempo alguns segundos, negando o dano sofrido. Para isso, soma a vida do personagem com o dano do alvo recebido como parâmetro.

No programa principal:

1. Crie um `Pathfinder` chamado "Romário" com 100 de vida e 90 de dano.
2. Crie um `Deadeye` chamado "Lucas" com 100 de vida e 80 de dano.
3. Romário ataca Lucas.
4. Exibe a vida de Lucas.
5. Lucas usa `temporalRift` em Romário para negar o dano.
6. Exibe a vida de Lucas novamente.
7. Lucas ataca Romário.
8. Exibe a vida de Romário.
9. Romário usa `usarFlask()`.
10. Exibe a vida de Romário.

## Exemplo de Saída

```
Romário atacou.
Lucas ficou com 10 de vida!
Lucas usou temporal rift
Lucas ficou com 100 de vida!
Lucas atacou.
Romário ficou com 20 de vida!
Romário Usou lowlife/flask!
Romário ficou com 60 de vida!
```

## Resolução

Foi criada a classe base `Ranger` com os atributos e métodos comuns. As classes `Pathfinder` e `Deadeye` estendem `Ranger` usando a palavra-chave `extends`, herdando automaticamente todos os métodos públicos.

O método `receberDano()` foi implementado com uma verificação de vida: se a vida chegar a 0 ou menos, o programa exibe a mensagem de morte e encerra com `exit`.

O `temporalRift` recebe o objeto atacante como parâmetro e utiliza o dano dele para estornar a vida do `Deadeye`, simulando a negação do dano sofrido.

```php
class Ranger
{
    public $nome;
    public $vida;
    public $dano;

    public function atacar($alvo) {
        $alvo->receberDano($this->dano);
    }

    public function receberDano($dano) {
        $this->vida -= $dano;
        if ($this->vida <= 0) {
            echo $this->nome . " morreu!";
            exit;
        }
    }
}

class Pathfinder extends Ranger {
    public function usarFlask() { ... }
}

class Deadeye extends Ranger {
    public function temporalRift($alvo) { ... }
}
```

## Conceitos Aplicados

- **Herança (`extends`)** — classes filhas reaproveitam a estrutura da classe pai
- **Métodos especializados** — cada subclasse adiciona comportamentos únicos
- **Interação entre objetos** — um objeto ataca outro, passando a si mesmo como parâmetro
- **Condição de morte** — verificação de vida zero com `exit` para encerrar o programa
