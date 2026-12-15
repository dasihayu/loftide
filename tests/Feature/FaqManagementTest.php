<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Faq;
use App\Models\User;
use Database\Seeders\FaqSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_and_cs_users_cannot_access_faq_management_routes(): void
    {
        $faq = Faq::factory()->create();
        $cs = User::factory()->create(['role' => UserRole::Cs]);

        $this->get(route('faqs.index'))->assertRedirect(route('login'));
        $this->get(route('faqs.create'))->assertRedirect(route('login'));
        $this->post(route('faqs.store'), [])->assertRedirect(route('login'));
        $this->get(route('faqs.edit', $faq))->assertRedirect(route('login'));
        $this->put(route('faqs.update', $faq), [])->assertRedirect(route('login'));
        $this->patch(route('faqs.toggle-active', $faq))->assertRedirect(route('login'));
        $this->delete(route('faqs.destroy', $faq))->assertRedirect(route('login'));

        $this->actingAs($cs)->get(route('faqs.index'))->assertForbidden();
        $this->actingAs($cs)->post(route('faqs.store'), [])->assertForbidden();
        $this->actingAs($cs)->delete(route('faqs.destroy', $faq))->assertForbidden();
    }

    public function test_admin_can_create_filter_update_toggle_and_delete_faqs(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)
            ->post(route('faqs.store'), [
                'question' => 'Apakah ada garansi setelah rilis?',
                'answer' => 'Ada garansi perbaikan bug selama 30 hari setelah serah terima.',
                'sort_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('faqs.index'))
            ->assertSessionHas('status');

        $faq = Faq::query()->where('question', 'Apakah ada garansi setelah rilis?')->firstOrFail();
        $this->assertSame(2, $faq->sort_order);
        $this->assertTrue($faq->is_active);

        $this->actingAs($admin)
            ->get(route('faqs.index', ['search' => 'garansi', 'status' => 'active']))
            ->assertOk()
            ->assertSee('Apakah ada garansi setelah rilis?');

        $this->actingAs($admin)
            ->put(route('faqs.update', $faq), [
                'question' => 'Berapa lama garansi bug setelah rilis?',
                'answer' => 'Garansi bug berlaku 30 hari kalender setelah serah terima proyek.',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('faqs.index'));

        $faq->refresh();
        $this->assertSame('Berapa lama garansi bug setelah rilis?', $faq->question);
        $this->assertSame(1, $faq->sort_order);

        $this->actingAs($admin)
            ->patch(route('faqs.toggle-active', $faq))
            ->assertRedirect();

        $this->assertFalse($faq->fresh()->is_active);

        $this->actingAs($admin)
            ->delete(route('faqs.destroy', $faq))
            ->assertRedirect(route('faqs.index'));

        $this->assertDatabaseMissing('faqs', ['id' => $faq->id]);
    }

    public function test_faq_validation_requires_question_and_answer(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)
            ->from(route('faqs.create'))
            ->post(route('faqs.store'), [
                'question' => '',
                'answer' => '',
                'sort_order' => -1,
            ])
            ->assertRedirect(route('faqs.create'))
            ->assertSessionHasErrors(['question', 'answer', 'sort_order']);
    }

    public function test_public_home_and_services_pages_render_only_active_faqs_in_sort_order_before_cta(): void
    {
        Faq::factory()->create([
            'question' => 'FAQ Kedua',
            'answer' => 'Jawaban kedua.',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Faq::factory()->create([
            'question' => 'FAQ Pertama',
            'answer' => 'Jawaban pertama.',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Faq::factory()->inactive()->create([
            'question' => 'FAQ Tersembunyi',
            'answer' => 'Tidak boleh tampil di publik.',
            'sort_order' => 0,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder(['FAQ Pertama', 'FAQ Kedua', 'Ceritakan apa yang ingin Anda bangun.'])
            ->assertDontSee('FAQ Tersembunyi')
            ->assertDontSee('Masih ada pertanyaan? Tanya via WhatsApp');

        $this->get(route('public.services.index'))
            ->assertOk()
            ->assertSeeInOrder(['FAQ Pertama', 'FAQ Kedua', 'Ceritakan kebutuhan Anda, kami bantu tentukan paketnya.'])
            ->assertDontSee('FAQ Tersembunyi')
            ->assertDontSee('Masih ada pertanyaan? Tanya via WhatsApp');
    }

    public function test_faq_seeder_populates_default_faqs_idempotently(): void
    {
        $this->seed(FaqSeeder::class);
        $firstCount = Faq::query()->count();

        $this->assertGreaterThanOrEqual(6, $firstCount);

        $this->seed(FaqSeeder::class);

        $this->assertSame($firstCount, Faq::query()->count());
        $this->assertDatabaseHas('faqs', [
            'question' => 'Bagaimana alur pemesanan di Loftide?',
            'is_active' => true,
        ]);
    }
}
