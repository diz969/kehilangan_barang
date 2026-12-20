<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ItemReport;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LostFoundFlowTest extends TestCase
{
    use RefreshDatabase;

    private function createReport(User $user, array $overrides = []): ItemReport
    {
        return $user->itemReports()->create(array_replace([
            'category_id' => Category::firstOrCreate(['slug'=>'elektronik'], ['name'=>'Elektronik'])->id,
            'report_type'=>'ditemukan', 'item_name'=>'Kalkulator uji',
            'description'=>'Kalkulator dengan tanda khusus di bagian belakang.', 'location'=>'Ruang belajar',
            'event_date'=>today(), 'storage_place'=>'Pos petugas', 'contact'=>'kontak kampus', 'verified_at'=>now(),
        ], $overrides));
    }

    public function test_seeder_and_public_report_verification(): void
    {
        $this->withoutVite();
        $this->seed(CategorySeeder::class);
        $this->seed(CategorySeeder::class);
        $this->assertDatabaseCount('categories', 10);
        $owner = User::factory()->create();
        $officer = User::factory()->create(['role'=>'petugas']);
        $report = $this->createReport($owner, ['verified_at'=>null]);
        $this->get(route('laporan.index'))->assertOk()->assertDontSee($report->item_name);
        $this->get(route('laporan.show',$report))->assertNotFound();
        $this->actingAs($owner)->get(route('laporan.show',$report))->assertOk();
        $this->actingAs($owner)->get(route('petugas.laporan.index'))->assertForbidden();
        $this->actingAs($officer)->patch(route('petugas.laporan.verify',$report))->assertRedirect();
        $this->assertNotNull($report->fresh()->verified_at);
        $this->get(route('laporan.show',$report))->assertOk();
    }

    public function test_owner_only_delete_and_multi_photo_cleanup(): void
    {
        Storage::fake('public');
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $category = Category::create(['name'=>'Elektronik','slug'=>'elektronik']);
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+j/gAAAABJRU5ErkJggg==');
        $this->actingAs($owner)->post(route('laporan.store'), [
            'category_id'=>$category->id, 'report_type'=>'hilang','item_name'=>'Kalkulator',
            'description'=>'Kalkulator berwarna abu abu dengan penanda.', 'location'=>'Perpustakaan',
            'event_date'=>today()->toDateString(),'contact'=>'kontak kampus',
            'photos'=>[UploadedFile::fake()->createWithContent('a.png',$png),UploadedFile::fake()->createWithContent('b.png',$png)],
        ])->assertSessionHasNoErrors()->assertRedirect(route('laporan.index'));
        $report = ItemReport::firstOrFail();
        $paths = $report->photos()->pluck('path')->all();
        $this->assertCount(2,$paths);
        Storage::disk('public')->assertExists($paths);
        $this->actingAs($other)->delete(route('laporan.destroy',$report))->assertForbidden();
        $this->actingAs($owner)->delete(route('laporan.destroy',$report))->assertRedirect(route('laporan.index'));
        Storage::disk('public')->assertMissing($paths);
        $this->assertDatabaseCount('item_photos',0);
    }

    public function test_claim_approval_rejects_competitors_and_blocks_report_owner(): void
    {
        $owner=User::factory()->create();
        $first=User::factory()->create();
        $second=User::factory()->create();
        $officer=User::factory()->create(['role'=>'petugas']);
        $report=$this->createReport($owner);
        $proof=['proof_description'=>'Penanda khusus yang membuktikan barang ini milik saya.'];
        $url=route('klaim.store',$report);
        $this->actingAs($owner)->post($url,$proof)->assertForbidden();
        $this->actingAs($first)->post($url,$proof)->assertRedirect();
        $this->actingAs($second)->post($url,$proof)->assertRedirect();
        $claim=$report->claims()->where('user_id',$first->id)->firstOrFail();
        $other=$report->claims()->where('user_id',$second->id)->firstOrFail();
        $this->actingAs($first)->patch(route('petugas.klaim.approve',$claim))->assertForbidden();
        $this->actingAs($officer)->patch(route('petugas.klaim.approve',$claim))->assertRedirect();
        $this->assertSame('approved',$claim->fresh()->status);
        $this->assertSame('rejected',$other->fresh()->status);
        $this->assertSame('returned',$report->fresh()->status);
        $this->patch(route('petugas.klaim.approve',$other))->assertUnprocessable();
    }

    public function test_rejection_requires_note_and_does_not_return_item(): void
    {
        $owner=User::factory()->create();
        $claimant=User::factory()->create();
        $officer=User::factory()->create(['role'=>'petugas']);
        $report=$this->createReport($owner);
        $claim=$report->claims()->create(['user_id'=>$claimant->id,'proof_description'=>'Bukti yang perlu ditinjau oleh petugas.']);
        $url=route('petugas.klaim.reject',$claim);
        $this->actingAs($officer)->patch($url,[])->assertSessionHasErrors('officer_note');
        $this->patch($url,['officer_note'=>'Bukti tidak cocok.'])->assertRedirect();
        $this->assertSame('rejected',$claim->fresh()->status);
        $this->assertSame('open',$report->fresh()->status);
    }
}
