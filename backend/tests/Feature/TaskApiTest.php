<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    private function dados(array $extra = []): array
    {
        return array_merge([
            'title' => 'Estudar Laravel',
            'description' => 'Rotas e testes',
            'status' => 'pendente',
            'due_date' => '2026-12-31',
        ], $extra);
    }

    public function test_login_devolve_token(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password'])
            ->assertOk()
            ->assertJsonStructure(['access_token', 'token_type', 'user']);
    }

    public function test_visitante_nao_acessa_tarefas(): void
    {
        $this->getJson('/api/tasks')->assertUnauthorized();
    }

    public function test_usuario_cria_e_lista_tarefas(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/tasks', $this->dados())->assertCreated();
        $this->getJson('/api/tasks')->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_edicao_nao_troca_o_dono(): void
    {
        $dono = User::factory()->create();
        $outro = User::factory()->create();
        $task = Task::create($this->dados(['user_id' => $dono->id]));
        Sanctum::actingAs($dono);

        $this->putJson('/api/tasks/'.$task->id, $this->dados(['title' => 'Novo', 'user_id' => $outro->id]))
            ->assertOk();

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Novo', 'user_id' => $dono->id]);
    }

    public function test_usuario_nao_exclui_tarefa_de_outro(): void
    {
        $task = Task::create($this->dados(['user_id' => User::factory()->create()->id]));
        Sanctum::actingAs(User::factory()->create());

        $this->deleteJson('/api/tasks/'.$task->id)->assertForbidden();
        $this->assertDatabaseHas('tasks', ['id' => $task->id]);
    }
}
