<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class Menu {

	public static function getListMenu()
	{
		$menus = [];

		$menus[] = [
			'id' 		=> 'menu-dashboard',
			'icon' 		=> 'fa-home',
			'name' 		=> __('sidebar.text_dashboard'),
			'permission'=> 'access_dashboard',
			'href' 		=> route('dashboard.index'),
			'children' 	=> []
		];

		$info = [];

		$info[] = [
			'id'		=> 'menu-page',
			'name'		=> __('sidebar.text_page'),
			'permission'=> 'access_page',
			'href'		=> route('pages'),
			'children' 	=> []
		];

		$info[] = [
			'id'		=> 'menu-post',
			'name'		=> __('sidebar.text_post'),
			'permission'=> 'access_post',
			'href'		=> route('posts'),
			'children' 	=> []
		];

		$info[] = [
			'id'		=> 'menu-category',
			'name'		=> __('sidebar.text_category'),
			'permission'=> 'access_category',
			'href'		=> route('categories'),
			'children' 	=> []
		];

		if (!empty($info)) {
			$menus[] = [
				'id' 		=> 'menu-info',
				'icon' 		=> 'fa-solid fa-gift',
				'name' 		=> __('sidebar.text_info'),
				'permission'=> 'access_info',
				'href' 		=> '#',
				'children' 	=> $info
			];
		}

		$general = [];

		$catalog = [];

		$catalog[] = [
	        'id'        => 'menu-product',
	        'name'      => __('sidebar.text_product'),
	        'permission'=> 'access_product',
	        'href'      => route('products'),
	        'children'  => []
	    ];

		$catalog[] = [
	        'id'        => 'menu-brand',
	        'name'      => __('sidebar.text_brand'),
	        'permission'=> 'access_brand',
	        'href'      => route('brands'),
	        'children'  => []
	    ];

		$catalog[] = [
	        'id'        => 'menu-fragrance-profile',
	        'name'      => __('sidebar.text_fragrance_profile'),
	        'permission'=> 'access_fragrance_profile',
	        'href'      => route('fragrance-profiles'),
	        'children'  => []
	    ];

	    $catalog[] = [
	        'id'        => 'menu-unit',
	        'name'      => __('sidebar.text_unit'),
	        'permission'=> 'access_unit',
	        'href'      => route('units'),
	        'children'  => []
	    ];

	    $catalog[] = [
	        'id'        => 'menu-inventory',
	        'name'      => __('sidebar.text_inventory'),
	        'permission'=> 'access_inventory',
	        'href'      => route('inventory.stock-ledger'),
	        'children'  => [
	            [
	                'id'        => 'menu-stock-ledger',
	                'name'      => __('sidebar.text_stock_ledger'),
	                'permission'=> 'access_inventory',
	                'href'      => route('inventory.stock-ledger'),
	                'children'  => []
	            ],
	            [
	                'id'        => 'menu-formulation',
	                'name'      => __('sidebar.text_formulation'),
	                'permission'=> 'access_inventory',
	                'href'      => route('inventory.formulation'),
	                'children'  => []
	            ],
	        ]
	    ];

		$general[] = [
	        'id'        => 'menu-pos',
	        'name'      => __('sidebar.text_pos'),
	        'permission'=> 'access_pos',
	        'href'      => route('pos.index'),
	        'children'  => []
	    ];

		$general[] = [
	        'id'        => 'menu-stock-adjustment-store',
	        'name'      => __('sidebar.text_stock_adjustment_store'),
	        'permission'=> 'access_inventory',
	        'href'      => route('inventory.adjustments', ['scope' => 'outlet']),
	        'children'  => []
	    ];

		$general[] = [
	        'id'        => 'menu-stock-adjustment-approval-store',
	        'name'      => __('sidebar.text_stock_adjustment_approval_store'),
	        'permission'=> 'access_inventory',
	        'href'      => route('inventory.adjustments.approvals', ['scope' => 'outlet']),
	        'children'  => []
	    ];

		$wholesale = [];

		$wholesale[] = [
	        'id'        => 'menu-wholesale-orders',
	        'name'      => __('sidebar.text_wholesale_orders'),
	        'permission'=> 'access_wholesale',
	        'href'      => route('wholesale.orders'),
	        'children'  => []
	    ];

		$wholesale[] = [
	        'id'        => 'menu-wholesale-delivery',
	        'name'      => __('sidebar.text_delivery_orders'),
	        'permission'=> 'access_wholesale',
	        'href'      => route('wholesale.delivery-orders'),
	        'children'  => []
	    ];

		$wholesale[] = [
	        'id'        => 'menu-wholesale-receivables',
	        'name'      => __('sidebar.text_receivables'),
	        'permission'=> 'access_wholesale',
	        'href'      => route('wholesale.receivables'),
	        'children'  => []
	    ];

		$menus[] = [
	        'id'        => 'menu-wholesale',
	        'icon'      => 'fa-handshake',
	        'name'      => __('sidebar.text_wholesale'),
	        'permission'=> 'access_wholesale',
	        'href'      => '#',
	        'children'  => $wholesale
	    ];

		$purchasing = [];

		$purchasing[] = [
	        'id'        => 'menu-suppliers',
	        'name'      => __('sidebar.text_suppliers'),
	        'permission'=> 'access_purchasing',
	        'href'      => route('purchasing.suppliers'),
	        'children'  => []
	    ];

		$purchasing[] = [
	        'id'        => 'menu-purchase-orders',
	        'name'      => __('sidebar.text_purchase_orders'),
	        'permission'=> 'access_purchasing',
	        'href'      => route('purchasing.orders'),
	        'children'  => []
	    ];

		$purchasing[] = [
	        'id'        => 'menu-goods-receipts',
	        'name'      => __('sidebar.text_goods_receipts'),
	        'permission'=> 'access_purchasing',
	        'href'      => route('purchasing.receipts'),
	        'children'  => []
	    ];

		$purchasing[] = [
	        'id'        => 'menu-payables',
	        'name'      => __('sidebar.text_payables'),
	        'permission'=> 'access_purchasing',
	        'href'      => route('purchasing.payables'),
	        'children'  => []
	    ];

		$menus[] = [
	        'id'        => 'menu-purchasing',
	        'icon'      => 'fa-shopping-cart',
	        'name'      => __('sidebar.text_purchasing'),
	        'permission'=> 'access_purchasing',
	        'href'      => '#',
	        'children'  => $purchasing
	    ];

		$warehouse = [];

		$warehouse[] = [
	        'id'        => 'menu-stock-adjustment-warehouse',
	        'name'      => __('sidebar.text_stock_adjustment_warehouse'),
	        'permission'=> 'access_inventory',
	        'href'      => route('inventory.adjustments', ['scope' => 'warehouse']),
	        'children'  => []
	    ];

		$warehouse[] = [
	        'id'        => 'menu-stock-adjustment-approval-warehouse',
	        'name'      => __('sidebar.text_stock_adjustment_approval_warehouse'),
	        'permission'=> 'access_inventory',
	        'href'      => route('inventory.adjustments.approvals', ['scope' => 'warehouse']),
	        'children'  => []
	    ];

		$menus[] = [
	        'id'        => 'menu-warehouse',
	        'icon'      => 'fa-warehouse',
	        'name'      => __('sidebar.text_warehouse'),
	        'permission'=> 'access_inventory',
	        'href'      => '#',
	        'children'  => $warehouse
	    ];

		$multiEntity = [];

		$multiEntity[] = [
	        'id'        => 'menu-locations',
	        'name'      => __('sidebar.text_locations'),
	        'permission'=> 'access_multi_entity',
	        'href'      => route('locations'),
	        'children'  => []
	    ];

		$multiEntity[] = [
	        'id'        => 'menu-customer-segments',
	        'name'      => __('sidebar.text_customer_segments'),
	        'permission'=> 'access_multi_entity',
	        'href'      => route('customer-segments'),
	        'children'  => []
	    ];

		$multiEntity[] = [
	        'id'        => 'menu-price-lists',
	        'name'      => __('sidebar.text_price_lists'),
	        'permission'=> 'access_multi_entity',
	        'href'      => route('price-lists'),
	        'children'  => []
	    ];

		$multiEntity[] = [
	        'id'        => 'menu-internal-sales',
	        'name'      => __('sidebar.text_internal_sales'),
	        'permission'=> 'access_multi_entity',
	        'href'      => route('internal-sales'),
	        // Outlet hanya boleh membaca faktur internal miliknya (read-only).
	        'also_visible_with' => ['menu-internal-sale-invoices'],
	        'children'  => []
	    ];

		$menus[] = [
	        'id'        => 'menu-multi-entity',
	        'icon'      => 'fa-building',
	        'name'      => __('sidebar.text_multi_entity'),
	        'permission'=> 'access_multi_entity',
	        'href'      => '#',
	        'children'  => $multiEntity
	    ];

		// Katalog Produk kini menjadi menu utama/standalone (bukan anak "Umum")
		$menus[] = [
	        'id'        => 'menu-catalog',
	        'icon'      => 'fa-cubes',
	        'name'      => __('sidebar.text_catalog'),
	        'permission'=> 'access_catalog',
	        'href'      => '#',
	        'children'  => $catalog
	    ];

		// Transfer stok & permintaan barang outlet sengaja diletakkan sebagai menu
		// tersendiri (bukan anak `menu-multi-entity`) agar outlet tetap dapat
		// mengajukan permintaan barang tanpa diberi akses master multi-entitas.
		$menus[] = [
	        'id'        => 'menu-stock-transfers',
	        'icon'      => 'fa-exchange-alt',
	        'name'      => __('sidebar.text_stock_transfers'),
	        'permission'=> 'access_multi_entity',
	        'href'      => route('stock-transfers'),
	        'children'  => []
	    ];

		$reports = [];

		$reports[] = [
	        'id'        => 'menu-report-profit-loss',
	        'name'      => __('sidebar.text_report_profit_loss'),
	        'permission'=> 'access_reports',
	        'href'      => route('perfume.reports.profit_loss'),
	        'children'  => []
	    ];

		$reports[] = [
	        'id'        => 'menu-report-best-sellers',
	        'name'      => __('sidebar.text_report_best_sellers'),
	        'permission'=> 'access_reports',
	        'href'      => route('perfume.reports.best_sellers'),
	        'children'  => []
	    ];

		$reports[] = [
	        'id'        => 'menu-report-cash-flow',
	        'name'      => __('sidebar.text_report_cash_flow'),
	        'permission'=> 'access_reports',
	        'href'      => route('perfume.reports.cash_flow'),
	        'children'  => []
	    ];

		$reports[] = [
	        'id'        => 'menu-report-stock-audit',
	        'name'      => __('sidebar.text_report_stock_audit'),
	        'permission'=> 'access_reports',
	        'href'      => route('perfume.reports.stock_audit'),
	        'children'  => []
	    ];

		$general[] = [
	        'id'        => 'menu-reports',
	        'name'      => __('sidebar.text_reports'),
	        'permission'=> 'access_reports',
	        'href'      => '#',
	        'children'  => $reports
	    ];

		$general[] = [
			'id'		=> 'menu-customer',
			'name'		=> __('sidebar.text_customer'),
			'permission'=> 'access_customer',
			'href'		=> route('customers'),
			'children' 	=> []
		];

		if (!empty($general)) {
			$menus[] = [
				'id' 		=> 'menu-general',
				'icon' 		=> 'fa-solid fa-globe',
				'name' 		=> __('sidebar.text_general'),
				'permission'=> 'access_general',
				'href' 		=> '#',
				'children' 	=> $general
			];
		}

		$management = [];

		$management[] = [
			'id'		=> 'menu-user',
			'name'		=> __('sidebar.text_users'),
			'permission'=> 'access_users',
			'href'		=> route('users'),
			'children' 	=> []
		];

		$management[] = [
			'id'		=> 'menu-usergroup',
			'name'		=> __('sidebar.text_group'),
			'permission'=> 'access_usergroup',
			'href'		=> route('usergroup'),
			'children' 	=> []
		];

		if (!empty($management)) {
			$menus[] = [
				'id' 		=> 'menu-management',
				'icon' 		=> 'fa-users',
				'name' 		=> __('sidebar.text_management'),
				'permission'=> 'access_management',
				'href' 		=> '#',
				'children' 	=> $management
			];
		}

		$logs = [];

		$logs[] = [
			'id'		=> 'menu-login-history',
			'name'		=> __('sidebar.text_log_login'),
			'permission'=> 'access_login_history',
			'href'		=> route('login-history'),
			'children' 	=> []
		];

		$logs[] = [
			'id'		=> 'menu-activity-log',
			'name'		=> __('sidebar.text_log_activity'),
			'permission'=> 'access_activity_log',
			'href'		=> route('activity-log'),
			'children' 	=> []
		];

		$logs[] = [
			'id'		=> 'menu-contact',
			'name'		=> __('sidebar.text_contact'),
			'permission'=> 'access_contact',
			'href'		=> route('contacts'),
			'children' 	=> []
		];

		if (!empty($logs)) {
			$menus[] = [
				'id' 		=> 'menu-logs',
				'icon' 		=> 'fa-history',
				'name' 		=> __('sidebar.text_logs'),
				'permission'=> 'access_logs',
				'href' 		=> '#',
				'children' 	=> $logs
			];
		}

		$setting = [];

		$setting[] = [
			'id'		=> 'menu-config',
			'name'		=> __('sidebar.text_config'),
			'permission'=> 'access_config',
			'href'		=> route('config'),
			'children' 	=> []
		];

		$setting[] = [
			'id'		=> 'menu-design',
			'name'		=> __('sidebar.text_design'),
			'permission'=> 'access_design',
			'href'		=> route('design'),
			'children' 	=> []
		];

		$setting[] = [
			'id'		=> 'menu-update',
			'name'		=> __('sidebar.text_update'),
			'permission'=> 'access_update',
			'href'		=> route('update'),
			'children' 	=> []
		];

		if (!empty($setting)) {
			$menus[] = [
				'id' 		=> 'menu-setting',
				'icon' 		=> 'fa-cog',
				'name' 		=> __('sidebar.text_setting'),
				'permission'=> 'access_setting',
				'href' 		=> '#',
				'children' 	=> $setting
			];
		}

		$promotion = [];

		$email = [];

		$email[] = [
			'id'		=> 'menu-mailtemplate',
			'name'		=> __('sidebar.text_mailtemplate'),
			'permission'=> 'access_mailtemplate',
			'href'		=> route('email'),
			'children' 	=> []
		];

		$email[] = [
			'id'		=> 'menu-mailbroadcast',
			'name'		=> __('sidebar.text_mailbroadcast'),
			'permission'=> 'access_mailbroadcast',
			'href'		=> route('mail.broadcast'),
			'children' 	=> []
		];

		$promotion[] = [
			'id'		=> 'menu-email',
			'name'		=> __('sidebar.text_email'),
			'permission'=> 'access_email',
			'href'		=> '#',
			'children' 	=> $email
		];

		if (!empty($promotion)) {
			$menus[] = [
				'id' 		=> 'menu-promotion',
				'icon' 		=> 'fa-bullhorn',
				'name' 		=> __('sidebar.text_promotion'),
				'permission'=> 'access_promotion',
				'href' 		=> '#',
				'children' 	=> $promotion
			];
		}

		return $menus;
	}

	public static function applyAccess(&$menus, $group_access)
	{
	    foreach ($menus as &$menu) {
	        $menu['checked'] = in_array($menu['id'], $group_access);

	        if (!empty($menu['children'])) {
	            self::applyAccess($menu['children'], $group_access);
	        }
	    }
	}

	public static function getListMenuWithAccess(array $group_access)
	{
	    $menus = self::getListMenu();
	    self::applyAccess($menus, $group_access);
	    return $menus;
	}

	public static function getListMenuWithAccess_(array $group_access)
	{
		$menus = self::getListMenu();

		foreach ($menus as &$menu) {
			$menu['checked'] = in_array($menu['id'], $group_access);

			if (!empty($menu['children'])) {
				foreach ($menu['children'] as &$child) {
					$child['checked'] = in_array($child['id'], $group_access);
				}
			}
		}

		return $menus;
	}

	public static function getFilteredMenu($permissions)
	{
	    $menus = self::getListMenu();
	    $groupId = session('user.user_group.user_group_id') ?? session('user.user_group_id');
	    if ($groupId == 1) {
	        return $menus;
	    }

	    return self::filterMenuByPermission($menus, $permissions);
	}

	private static function filterMenuByPermission($menus, $permissions)
	{
	    $filteredMenus = [];

	    if (!empty($menus) && !empty($permissions)) {
		    foreach ($menus as $menu) {
		        if (!empty($menu['children'])) {
		            $filteredChildren = self::filterMenuByPermission($menu['children'], $permissions);
		            if (in_array($menu['id'], $permissions) || !empty($filteredChildren)) {
		                $menu['children'] = $filteredChildren;
		                $filteredMenus[] = $menu;
		            }
		        } elseif (self::menuMatchesPermission($menu, $permissions)) {
		            $filteredMenus[] = $menu;
		        }
		    }
		}

	    return $filteredMenus;
	}

	/**
	 * Cek apakah sebuah menu boleh tampil untuk daftar permission user.
	 *
	 * Menu dapat mendeklarasikan `also_visible_with` berisi permission alternatif
	 * (mis. `menu-internal-sale-invoices` untuk outlet yang hanya boleh membaca
	 * faktur internal miliknya). Permission alternatif ini HANYA untuk tampilan
	 * sidebar; otorisasi route tetap memakai middleware `permission:`.
	 */
	private static function menuMatchesPermission(array $menu, array $permissions): bool
	{
	    if (in_array($menu['id'], $permissions, true)) {
	        return true;
	    }

	    foreach ((array) ($menu['also_visible_with'] ?? []) as $alternative) {
	        if (in_array($alternative, $permissions, true)) {
	            return true;
	        }
	    }

	    return $menu['id'] === 'menu-category' && in_array('menu-post', $permissions, true);
	}


	public static function hasPermission($value) {
		$access = session('user.user_group.permissions');
        $permissions = json_decode($access, true);

	    if (isset($permissions)) {
	        return in_array($value, $permissions);
	    }

	    return false;
	}
}
