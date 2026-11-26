<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusinessSetting;
use Cache;
use Harimayco\Menu\Models\MenuItems;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class WebsiteController extends Controller
{
	public function frontendLabels(Request $request)
	{
		$configLabels = config('frontend_labels', []);

		// Load existing saved labels from database
		$savedEn = BusinessSetting::where('lang', 'en')
			->where('type', 'like', 'fl_%')
			->pluck('value', 'type')
			->toArray();

		$savedAr = BusinessSetting::where('lang', 'ar')
			->where('type', 'like', 'fl_%')
			->pluck('value', 'type')
			->toArray();

		// Build a single unified flat list of all labels
		$labels = [];
		$standardKeys = [];

		foreach ($configLabels as $key => $item) {
			$standardKeys[] = 'fl_' . $key;
			$defaultEn = $item['en'] ?? $item['default_en'] ?? '';
			$defaultAr = $item['ar'] ?? $item['default_ar'] ?? '';
			$labels[] = [
				'key' => $key,
				'name' => ucwords(str_replace('_', ' ', $key)),
				'default_en' => $defaultEn,
				'default_ar' => $defaultAr,
				'val_en' => $savedEn['fl_' . $key] ?? $defaultEn,
				'val_ar' => $savedAr['fl_' . $key] ?? $defaultAr,
				'is_custom' => false,
			];
		}

		// Also append any custom labels created by admin
		$allSavedTypes = BusinessSetting::where('type', 'like', 'fl_%')
			->distinct()
			->pluck('type')
			->toArray();

		$customKeys = array_diff($allSavedTypes, $standardKeys);
		foreach ($customKeys as $fullKey) {
			$bareKey = preg_replace('/^fl_/', '', $fullKey);
			$labels[] = [
				'key' => $bareKey,
				'name' => ucwords(str_replace('_', ' ', $bareKey)),
				'category' => 'Custom',
				'default_en' => '',
				'default_ar' => '',
				'val_en' => $savedEn[$fullKey] ?? '',
				'val_ar' => $savedAr[$fullKey] ?? '',
				'is_custom' => true,
			];
		}

		// Server-side search filter
		$search = $request->input('search');
		if ($search !== null && trim($search) !== '') {
			$searchTerm = strtolower(trim($search));
			$labels = array_filter($labels, function ($item) use ($searchTerm) {
				return str_contains(strtolower($item['key']), $searchTerm)
					|| str_contains(strtolower($item['val_en']), $searchTerm)
					|| str_contains(strtolower($item['val_ar']), $searchTerm)
					|| str_contains(strtolower($item['name'] ?? ''), $searchTerm);
			});
			$labels = array_values($labels);
		}

		// Server-side pagination
		$perPage = (int) $request->input('per_page', 50);
		if ($perPage <= 0 || $perPage > 200) {
			$perPage = 50;
		}

		$page = LengthAwarePaginator::resolveCurrentPage();
		$total = count($labels);
		$offset = ($page - 1) * $perPage;
		$itemsForCurrentPage = array_slice($labels, $offset, $perPage);

		$paginatedLabels = new LengthAwarePaginator(
			$itemsForCurrentPage,
			$total,
			$perPage,
			$page,
			[
				'path' => LengthAwarePaginator::resolveCurrentPath(),
				'query' => $request->query(),
			]
		);

		return view('backend.website_settings.frontend_labels', [
			'labels' => $paginatedLabels,
			'search' => $search,
			'perPage' => $perPage,
		]);
	}

	public function updateFrontendLabels(Request $request)
	{
		$labelsEn = $request->input('labels_en', []);
		$labelsAr = $request->input('labels_ar', []);

		// Save English values
		foreach ($labelsEn as $key => $value) {
			BusinessSetting::updateOrCreate(
				['type' => 'fl_' . $key, 'lang' => 'en'],
				['value' => $value ?? '']
			);
		}

		// Save Arabic values
		foreach ($labelsAr as $key => $value) {
			BusinessSetting::updateOrCreate(
				['type' => 'fl_' . $key, 'lang' => 'ar'],
				['value' => $value ?? '']
			);
		}

		// Handle adding a new custom label if provided
		if ($request->filled('new_label_key')) {
			$newKey = preg_replace('/[^a-zA-Z0-9_]/', '', strtolower(str_replace(' ', '_', $request->input('new_label_key'))));
			if ($newKey !== '') {
				BusinessSetting::updateOrCreate(
					['type' => 'fl_' . $newKey, 'lang' => 'en'],
					['value' => $request->input('new_label_en', '')]
				);
				BusinessSetting::updateOrCreate(
					['type' => 'fl_' . $newKey, 'lang' => 'ar'],
					['value' => $request->input('new_label_ar', '')]
				);
			}
		}

		// Clear caches
		Cache::forget('business_settings');
		Cache::forget('business_settings_en');
		Cache::forget('business_settings_ar');

		flash(__('Frontend labels updated successfully.'))->success();

		$redirectParams = [];
		if ($request->filled('page')) {
			$redirectParams['page'] = $request->input('page');
		}
		if ($request->filled('search')) {
			$redirectParams['search'] = $request->input('search');
		}
		if ($request->filled('per_page')) {
			$redirectParams['per_page'] = $request->input('per_page');
		}

		return redirect()->route('website.frontend_labels', $redirectParams);
	}

	public function deleteFrontendLabel(Request $request, $key)
	{
		BusinessSetting::where('type', 'fl_' . $key)->delete();

		Cache::forget('business_settings');
		Cache::forget('business_settings_en');
		Cache::forget('business_settings_ar');

		flash(__('Custom label deleted successfully.'))->success();

		return redirect()->back();
	}

	public function header(Request $request)
	{
		$categories = Category::where('is_active',1)->with('childrenCategories')->get();
		$brands = Brand::where('is_active',1)->orderBy('name', 'asc')->get();
		$occasions = [];
		return view('backend.website_settings.header', compact('categories','brands','occasions'));
	}
	public function footer(Request $request)
	{
		$lang = $request->lang;
		$categories = Category::where('is_active',1)->with('childrenCategories')->get();
		return view('backend.website_settings.footer', compact('lang','categories'));
	}
	public function pages(Request $request)
	{
		return view('backend.website_settings.pages.index');
	}
	public function appearance(Request $request)
	{
		return view('backend.website_settings.appearance');
	}
	public function menu(Request $request)
	{
		return view('backend.website_settings.menu');
	}

	public function menuUpdate(Request $request)
	{
		// return response()->json(  , 200);

		$brands = NULL;
		if ($request->brands) {
			$brands = implode(',', $request->brands);
		}

		MenuItems::where('id', $request->id)->update([
			'img_1' => $request->img_1,
			'img_2' => $request->img_2,
			'img_3' => $request->img_3,

			'img_1_link' => $request->img_1_link,
			'img_2_link' => $request->img_2_link,
			'img_3_link' => $request->img_3_link,

			'brands' => $brands
		]);


		Cache::forget('menu_' . $request->menu_id);

		return response()->json('completed', 200);
	}
}
