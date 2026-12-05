<?php

namespace Tests\Feature\Admin;

use App\Models\Faq;
use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_list_is_shown(): void
    {
        Faq::factory()->for(Game::current())->create(['question' => ['en' => 'Is there a demo?']]);

        $this->get('/admin/faqs')->assertOk()->assertSee('Is there a demo?');
        $this->get('/admin/faqs/create')->assertOk();
    }

    public function test_question_can_be_added(): void
    {
        $this->post('/admin/faqs', [
            'question' => ['en' => 'Is there a demo?', 'ru' => 'Будет ли демо?'],
            'answer' => ['en' => 'Yes.', 'ru' => ''],
        ])->assertRedirect('/admin/faqs');

        $faq = Game::current()->faqs()->sole();
        $this->assertSame('Будет ли демо?', $faq->translate('question', 'ru'));
        $this->assertSame('Yes.', $faq->translate('answer', 'ru'));
    }

    public function test_answer_is_required(): void
    {
        $this->post('/admin/faqs', ['question' => ['en' => 'Is there a demo?'], 'answer' => ['en' => '']])
            ->assertSessionHasErrors('answer.en');
    }

    public function test_question_can_be_edited_reordered_and_deleted(): void
    {
        $game = Game::current();
        [$first, $second] = Faq::factory()->for($game)->count(2)->create();

        $this->get("/admin/faqs/{$first->id}/edit")->assertOk();
        $this->put("/admin/faqs/{$first->id}", ['question' => ['en' => 'Renamed?'], 'answer' => ['en' => 'Yes.']])
            ->assertSessionHasNoErrors();
        $this->assertSame('Renamed?', $first->fresh()->translate('question'));

        $this->post("/admin/faqs/{$second->id}/move/up")->assertRedirect();
        $this->assertSame([$second->id, $first->id], $game->faqs()->pluck('id')->all());

        $this->delete("/admin/faqs/{$first->id}")->assertRedirect();
        $this->assertModelMissing($first);
    }
}
