<?php

namespace App\Http\Controllers;

use App\Http\Requests\Settings\UpdateSiteSettingsRequest;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    /**
     * Display the site customization & settings form.
     */
    public function edit(): View
    {
        $settings = SiteSetting::currentOrCreate();
        $allowedTabs = ['brand', 'seo', 'landing', 'contact'];
        $requestedTab = (string) session('active_tab', request()->query('tab', 'brand'));
        $activeTab = in_array($requestedTab, $allowedTabs, true) ? $requestedTab : 'brand';

        return view('settings.edit', [
            'settings' => $settings,
            'capabilities' => $settings->resolvedCapabilities(),
            'activeTab' => $activeTab,
        ]);
    }

    /**
     * Persist updated site customization & branding settings.
     */
    public function update(UpdateSiteSettingsRequest $request): RedirectResponse
    {
        $settings = SiteSetting::currentOrCreate();
        $data = $request->safe()->except([
            'logo',
            'favicon',
            'og_image',
            'remove_logo',
            'remove_favicon',
            'remove_og_image',
            'parsed_capabilities',
        ]);

        $mediaMap = [
            'logo' => ['column' => 'logo_path', 'remove' => 'remove_logo'],
            'favicon' => ['column' => 'favicon_path', 'remove' => 'remove_favicon'],
            'og_image' => ['column' => 'og_image_path', 'remove' => 'remove_og_image'],
        ];

        foreach ($mediaMap as $fileKey => $meta) {
            $column = $meta['column'];

            if ($request->hasFile($fileKey)) {
                if ($settings->{$column}) {
                    Storage::disk('public')->delete($settings->{$column});
                }

                $data[$column] = $request->file($fileKey)->store('branding', 'public');
            } elseif ($request->boolean($meta['remove']) && $settings->{$column}) {
                Storage::disk('public')->delete($settings->{$column});
                $data[$column] = null;
            }
        }

        if ($request->has('parsed_capabilities')) {
            $capabilities = [];
            foreach (array_values((array) $request->input('parsed_capabilities', [])) as $index => $item) {
                $capabilities[] = [
                    'num' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                    'title' => $item['title'],
                    'description' => $item['description'] ?? '',
                    'tags' => $item['tags'] ?? [],
                ];
            }
            $data['capabilities'] = $capabilities !== [] ? $capabilities : SiteSetting::defaultCapabilities();
        }

        $settings->update($data);

        $allowedTabs = ['brand', 'seo', 'landing', 'contact'];
        $submittedTab = (string) $request->input('active_tab', 'brand');
        $activeTab = in_array($submittedTab, $allowedTabs, true) ? $submittedTab : 'brand';

        return redirect()
            ->route('settings.edit')
            ->with('active_tab', $activeTab)
            ->with('status', 'Pengaturan situs diperbarui dan diterapkan di seluruh Loftide.');
    }
}
