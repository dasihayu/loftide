<?php

namespace Tests\Feature;

use App\Enums\ServicePackage;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicServicesTest extends TestCase
{
    use RefreshDatabase;

    public function test_services_page_lists_four_packages_with_faq_and_no_joki_wording(): void
    {
        $this->get(route('public.services.index'))
            ->assertOk()
            ->assertSee('Pilih cara kami bekerja sama dengan Anda.')
            ->assertSee(ServicePackage::BantuanTugas->label())
            ->assertSee(ServicePackage::DesainBrand->label())
            ->assertSee(ServicePackage::AplikasiProfesional->label())
            ->assertSee(ServicePackage::Vendor->label())
            ->assertSee('Best Seller')
            ->assertSee(route('public.services.show', ['package' => ServicePackage::BantuanTugas->value]), false)
            ->assertDontSee('Tidak termasuk')
            ->assertSee('Pertanyaan yang sering diajukan')
            ->assertDontSee('Bandingkan dasar harga dan estimasi waktu.')
            ->assertDontSee('joki', false)
            ->assertSee('Butuh campuran?')
            ->assertDontSee('Paket Custom')
            ->assertDontSee('&nearr;', false)
            ->assertDontSee('&rarr;', false)
            ->assertDontSee('&larr;', false)
            ->assertDontSee('&darr;', false);
    }

    public function test_package_prices_are_not_displayed_on_the_public_services_pages(): void
    {
        SiteSetting::query()->create([
            ...SiteSetting::defaults(),
            'package_prices' => [
                ServicePackage::DesainBrand->value => 'Mulai Rp 3.500.000',
            ],
        ]);

        $this->get(route('public.services.index'))
            ->assertOk()
            ->assertDontSee('Mulai Rp 3.500.000')
            ->assertDontSee('Lihat paket dan harga');

        $this->get(route('public.services.show', ['package' => ServicePackage::DesainBrand->value]))
            ->assertOk()
            ->assertDontSee('Mulai Rp 3.500.000')
            ->assertSee('Disusun tertulis setelah lingkup kebutuhan jelas.');
    }

    public function test_home_page_previews_four_packages_without_prices_and_with_service_links(): void
    {
        SiteSetting::query()->create([
            ...SiteSetting::defaults(),
            'package_prices' => [
                ServicePackage::Vendor->value => 'Mulai Rp 6.000.000 / bulan',
            ],
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Empat titik masuk. Pilih yang paling dekat dengan kebutuhan Anda.')
            ->assertSee(ServicePackage::BantuanTugas->label())
            ->assertSee(ServicePackage::DesainBrand->label())
            ->assertSee(ServicePackage::AplikasiProfesional->label())
            ->assertSee(ServicePackage::Vendor->label())
            ->assertSee('Best Seller')
            ->assertSee('Skema kerja dan penawaran disesuaikan dengan lingkup kebutuhan, dari satu kali pengerjaan hingga kolaborasi bulanan.')
            ->assertSee('Yang Anda dapatkan')
            ->assertDontSee('Mulai Rp 6.000.000 / bulan')
            ->assertDontSee('Lihat paket dan harga')
            ->assertDontSee('Dasar harga')
            ->assertDontSee('Harga sesuai lingkup')
            ->assertDontSee('Per tugas atau blok jam.')
            ->assertSee(route('public.services.show', ['package' => ServicePackage::Vendor->value]), false)
            ->assertSee(route('public.orders.create'), false)
            ->assertDontSee('joki', false);
    }

    public function test_each_service_package_has_an_individual_detail_page(): void
    {
        foreach (ServicePackage::cases() as $package) {
            if ($package === ServicePackage::BelumYakin) {
                continue;
            }

            $this->get(route('public.services.show', ['package' => $package->value]))
                ->assertOk()
                ->assertSee($package->label())
                ->assertSee($package->description())
                ->assertSee(route('public.orders.create', ['paket' => $package->value]), false)
                ->assertSee('Tanya paket ini via WhatsApp');
        }
    }

    public function test_unknown_and_undecided_package_detail_pages_are_not_found(): void
    {
        $this->get(route('public.services.show', ['package' => 'unknown-package']))
            ->assertNotFound();

        $this->get(route('public.services.show', ['package' => ServicePackage::BelumYakin->value]))
            ->assertNotFound();
    }
}
