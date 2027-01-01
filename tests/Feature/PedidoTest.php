<?php

namespace Tests\Feature;

use App\Models\LavaJato;
use App\Models\Pedido;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PedidoTest extends TestCase
{
    // Use RefreshDatabase para garantir que o banco de dados seja reiniciado antes de cada teste, garantindo um estado limpo e consistente para os testes
    use RefreshDatabase;

    // Cria uma instância de LavaJato para ser usada nos testes
    private LavaJato $lavaJato;

    // Roda antes de cada teste
    protected function setUp(): void
    {
        parent::setUp();

        // Finge que agora é segunda-feira, 10h
        $this->travelTo('2027-01-04 10:00:00');
        // Cria um LavaJato de teste no banco de dados com informações fictícias
        $this->lavaJato = LavaJato::forceCreate([
            'nome' => 'Lava-Jato Teste',
            'endereco' => 'Rua A, 1',
            'latitude' => -7.77,
            'longitude' => -39.94,
            'whatsapp' => '87900000000',
        ]);

        // Abre na segunda (1), das 8h às 18h
        $this->lavaJato->horarios()->forceCreate([
            'dia_semana' => 1,
            'abre' => '08:00:00',
            'fecha' => '18:00:00',
        ]);
    }

    /** @return array<string, string> */
    private function dados(string $horario): array
    {
        // Retorna um array com os dados do pedido, incluindo nome, telefone, carro e horário, que serão usados nos testes
        return [
            'nome' => 'Maria',
            'telefone' => '(87) 91234-5678',
            'carro' => 'Gol prata',
            'horario' => $horario,
        ];
    }

    public function test_salva_o_pedido_como_pendente(): void
    {
        // Envia uma requisição POST para criar um pedido de horário no Lava Jato, usando os dados fornecidos e verifica se não há erros na sessão
        $this->post("/lava-jatos/{$this->lavaJato->id}/pedidos", $this->dados('15:00'))
            ->assertSessionHasNoErrors();

        // Verifica se o pedido foi salvo corretamente no banco de dados, conferindo se os dados correspondem ao esperado, incluindo o ID do Lava Jato, telefone, horário e situação do pedido
        $this->assertDatabaseHas('pedidos', [
            'lava_jato_id' => $this->lavaJato->id,
            'telefone' => '87912345678',
            'horario' => '2027-01-04 15:00:00',
            'situacao' => 'pendente',
        ]);
    }

    // Essa linha vai definir a função test_recusa_com_menos_de_uma_hora, que é um teste automatizado para verificar se o sistema recusa pedidos feitos com menos de uma hora de antecedência. A função envia uma requisição POST para criar um pedido com um horário de 10:30, que está a menos de uma hora do horário atual (10:00). Em seguida, ela verifica se há erros na sessão relacionados ao campo 'horario' e confirma que nenhum pedido foi salvo no banco de dados, garantindo que a validação de antecedência esteja funcionando corretamente.
    public function test_recusa_com_menos_de_uma_hora(): void
    {
        $this->post("/lava-jatos/{$this->lavaJato->id}/pedidos", $this->dados('10:30'))
            ->assertSessionHasErrors('horario');

        $this->assertSame(0, Pedido::count());
    }

    // sua vez: test_recusa_fora_do_funcionamento
    // essa função vai testar se o sistema recusa pedidos feitos fora do horário de funcionamento do Lava Jato. Ela envia uma requisição POST para criar um pedido com um horário fora do funcionamento (20:00) e verifica se há erros na sessão relacionados ao campo 'horario'. Além disso, ela confirma que nenhum pedido foi salvo no banco de dados, garantindo que a validação de horário esteja funcionando corretamente.
    public function test_recusa_fora_do_funcionamento(): void
    {
        $this->post("/lava-jatos/{$this->lavaJato->id}/pedidos", $this->dados('20:00'))
            ->assertSessionHasErrors('horario');

        $this->assertSame(0, Pedido::count());
    }
}
