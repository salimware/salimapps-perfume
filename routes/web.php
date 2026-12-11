<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ConfigController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\UserGroupController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FileManagerController;
use App\Http\Controllers\DeniedController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\UpdateController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\LoginLogController;
use App\Http\Controllers\Frontend\FrontPageController;
use App\Http\Controllers\Frontend\FrontPostController;
use App\Http\Controllers\Frontend\FrontContactController;
use App\Http\Controllers\Frontend\SitemapController;
use App\Http\Controllers\Perfume\ProductController;
use App\Http\Controllers\Perfume\CostComponentController;
use App\Http\Controllers\Perfume\BrandController;
use App\Http\Controllers\Perfume\FragranceProfileController;
use App\Http\Controllers\Perfume\UnitController;
use App\Http\Controllers\Perfume\StockLedgerController;
use App\Http\Controllers\Perfume\StockAdjustmentController;
use App\Http\Controllers\Perfume\DocumentApprovalController;
use App\Http\Controllers\Perfume\FormulationController;
use App\Http\Controllers\Perfume\PosController;
use App\Http\Controllers\Perfume\PosShiftController;
use App\Http\Controllers\Perfume\WholesaleOrderController;
use App\Http\Controllers\Perfume\DeliveryOrderController;
use App\Http\Controllers\Perfume\ReceivableController;
use App\Http\Controllers\Perfume\SupplierController;
use App\Http\Controllers\Perfume\PurchaseOrderController;
use App\Http\Controllers\Perfume\GoodsReceiptController;
use App\Http\Controllers\Perfume\PayableController;
use App\Http\Controllers\Perfume\ReportController;
use App\Http\Controllers\Perfume\LocationController;
use App\Http\Controllers\Perfume\CustomerSegmentController;
use App\Http\Controllers\Perfume\PriceListController;
use App\Http\Controllers\Perfume\InternalSaleController;
use App\Http\Controllers\Perfume\StockTransferController;
use App\Http\Controllers\Frontend\PerfumeCatalogController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['web', 'auth', 'check.session', 'admin'])->group(function () {

	Route::middleware('permission:menu-post|menu-category')->group(function () {
		Route::get('/admin/categories', [CategoryController::class, 'index'])->name('categories');
		Route::get('/admin/categories/datatables', [CategoryController::class, 'getCategories'])->name('categories.datatables');
		Route::get('/admin/categories/metrics', [CategoryController::class, 'getMetrics'])->name('categories.metrics');
		Route::post('/admin/categories/detail', [CategoryController::class, 'detail'])->name('categories.detail');
		Route::post('/admin/categories/save', [CategoryController::class, 'save'])->name('categories.save');
		Route::post('/admin/categories/delete', [CategoryController::class, 'delete'])->name('categories.delete');
	});

	Route::middleware('permission:menu-page')->group(function () {
		Route::get('/admin/pages', [PageController::class, 'index'])->name('pages');
		Route::get('/admin/pages/add', [PageController::class, 'showForm'])->name('pages.add');
		Route::get('/admin/pages/edit', [PageController::class, 'showForm'])->name('pages.edit');
		Route::get('/admin/pages/datatables', [PageController::class, 'getPages'])->name('pages.datatables');
		Route::post('/admin/pages/save', [PageController::class, 'save'])->name('pages.save');
		Route::post('/admin/pages/delete', [PageController::class, 'delete'])->name('pages.delete');
		Route::post('/admin/pages/duplicate', [PageController::class, 'duplicate'])->name('pages.duplicate');
		Route::post('/admin/pages/trash', [PageController::class, 'trash'])->name('pages.trash');
		Route::post('/admin/pages/bulk', [PageController::class, 'bulk'])->name('pages.bulk');
		Route::post('/admin/pages/upload-image', [PageController::class, 'uploadImage'])->name('pages.upload.image');
		Route::post('/admin/pages/toggle-status', [PageController::class, 'toggleStatus'])->name('pages.toggle.status');
	});

	Route::middleware('permission:menu-post')->group(function () {
		Route::get('/admin/posts', [PostController::class, 'index'])->name('posts');
		Route::get('/admin/posts/add', [PostController::class, 'showForm'])->name('posts.add');
		Route::get('/admin/posts/edit', [PostController::class, 'showForm'])->name('posts.edit');
		Route::get('/admin/posts/datatables', [PostController::class, 'getPosts'])->name('posts.datatables');
		Route::post('/admin/posts/save', [PostController::class, 'save'])->name('posts.save');
		Route::post('/admin/posts/delete', [PostController::class, 'delete'])->name('posts.delete');
		Route::post('/admin/posts/duplicate', [PostController::class, 'duplicate'])->name('posts.duplicate');
		Route::post('/admin/posts/trash', [PostController::class, 'trash'])->name('posts.trash');
		Route::post('/admin/posts/bulk', [PostController::class, 'bulk'])->name('posts.bulk');
		Route::post('/admin/posts/category', [PostController::class, 'category'])->name('posts.category');
		Route::post('/admin/posts/upload-image', [PostController::class, 'uploadImage'])->name('posts.upload.image');
		Route::post('/admin/posts/toggle-status', [PostController::class, 'toggleStatus'])->name('posts.toggle.status');
	});

	Route::middleware('permission:menu-contact')->group(function () {
		Route::get('/admin/contacts', [ContactController::class, 'index'])->name('contacts');
		Route::get('/admin/contacts/datatables', [ContactController::class, 'getContacts'])->name('contacts.datatables');
		Route::get('/admin/contacts/metrics', [ContactController::class, 'getMetrics'])->name('contacts.metrics');
		Route::get('/admin/contacts/export', [ContactController::class, 'export'])->name('contacts.export');
		Route::post('/admin/contacts/detail', [ContactController::class, 'detail'])->name('contacts.detail');
		Route::post('/admin/contacts/status', [ContactController::class, 'updateStatus'])->name('contacts.status');
		Route::post('/admin/contacts/delete', [ContactController::class, 'delete'])->name('contacts.delete');
		Route::post('/admin/contacts/mark-all-read', [ContactController::class, 'markAllAsRead'])->name('contacts.mark-all-read');
	});

	Route::middleware('permission:menu-customer')->group(function () {
		Route::get('/admin/customers', [CustomerController::class, 'index'])->name('customers');
		Route::get('/admin/customers/add', [CustomerController::class, 'showForm'])->name('customers.add');
		Route::get('/admin/customers/edit', [CustomerController::class, 'showForm'])->name('customers.edit');
		Route::get('/admin/customers/datatables', [CustomerController::class, 'getCustomers'])->name('customers.datatables');
		Route::get('/admin/customers/metrics', [CustomerController::class, 'getMetrics'])->name('customers.metrics');
		Route::get('/admin/customers/export', [CustomerController::class, 'export'])->name('customers.export');
		Route::post('/admin/customers/save', [CustomerController::class, 'save'])->name('customers.save');
		Route::post('/admin/customers/delete', [CustomerController::class, 'delete'])->name('customers.delete');
		Route::post('/admin/customers/toggle-status', [CustomerController::class, 'toggleStatus'])->name('customers.toggle.status');
	});

	// Perfume Master Data: Products & Raw Materials
	Route::middleware('permission:menu-product')->group(function () {
		Route::get('/admin/products', [ProductController::class, 'index'])->name('products');
		Route::get('/admin/products/add', [ProductController::class, 'showForm'])->name('products.add');
		Route::get('/admin/products/edit', [ProductController::class, 'showForm'])->name('products.edit');
		Route::get('/admin/products/datatables', [ProductController::class, 'getProducts'])->name('products.datatables');
		Route::get('/admin/products/metrics', [ProductController::class, 'getMetrics'])->name('products.metrics');
		Route::get('/admin/products/quick-search', [ProductController::class, 'quickSearch'])->name('products.quick-search');
		Route::post('/admin/products/save', [ProductController::class, 'save'])->name('products.save');
		Route::post('/admin/products/delete', [ProductController::class, 'delete'])->name('products.delete');
		Route::post('/admin/products/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle.status');
		Route::post('/admin/cost-components/quick-store', [CostComponentController::class, 'quickStore'])->name('cost-components.quick-store');
	});

	// Perfume Master Data: Brands & Manufacturers
	Route::middleware('permission:menu-brand|menu-product')->group(function () {
		Route::get('/admin/brands', [BrandController::class, 'index'])->name('brands');
		Route::get('/admin/brands/add', [BrandController::class, 'showForm'])->name('brands.add');
		Route::get('/admin/brands/edit', [BrandController::class, 'showForm'])->name('brands.edit');
		Route::get('/admin/brands/datatables', [BrandController::class, 'getBrands'])->name('brands.datatables');
		Route::get('/admin/brands/metrics', [BrandController::class, 'getMetrics'])->name('brands.metrics');
		Route::post('/admin/brands/save', [BrandController::class, 'save'])->name('brands.save');
		Route::post('/admin/brands/delete', [BrandController::class, 'delete'])->name('brands.delete');
		Route::post('/admin/brands/toggle-status', [BrandController::class, 'toggleStatus'])->name('brands.toggle.status');
	});

	// Perfume Master Data: Fragrance Profiles (Olfactory Families)
	Route::middleware('permission:menu-fragrance-profile|menu-product')->group(function () {
		Route::get('/admin/fragrance-profiles', [FragranceProfileController::class, 'index'])->name('fragrance-profiles');
		Route::get('/admin/fragrance-profiles/add', [FragranceProfileController::class, 'showForm'])->name('fragrance-profiles.add');
		Route::get('/admin/fragrance-profiles/edit', [FragranceProfileController::class, 'showForm'])->name('fragrance-profiles.edit');
		Route::get('/admin/fragrance-profiles/datatables', [FragranceProfileController::class, 'getProfiles'])->name('fragrance-profiles.datatables');
		Route::get('/admin/fragrance-profiles/metrics', [FragranceProfileController::class, 'getMetrics'])->name('fragrance-profiles.metrics');
		Route::post('/admin/fragrance-profiles/save', [FragranceProfileController::class, 'save'])->name('fragrance-profiles.save');
		Route::post('/admin/fragrance-profiles/delete', [FragranceProfileController::class, 'delete'])->name('fragrance-profiles.delete');
		Route::post('/admin/fragrance-profiles/toggle-status', [FragranceProfileController::class, 'toggleStatus'])->name('fragrance-profiles.toggle.status');
	});

	// Perfume Master Data: Units & Conversions
	Route::middleware('permission:menu-unit')->group(function () {
		Route::get('/admin/units', [UnitController::class, 'index'])->name('units');
		Route::get('/admin/units/add', [UnitController::class, 'showForm'])->name('units.add');
		Route::get('/admin/units/edit', [UnitController::class, 'showForm'])->name('units.edit');
		Route::get('/admin/units/datatables', [UnitController::class, 'getUnits'])->name('units.datatables');
		Route::get('/admin/units/metrics', [UnitController::class, 'getMetrics'])->name('units.metrics');
		Route::post('/admin/units/save', [UnitController::class, 'save'])->name('units.save');
		Route::post('/admin/units/delete', [UnitController::class, 'delete'])->name('units.delete');
		Route::post('/admin/units/toggle-status', [UnitController::class, 'toggleStatus'])->name('units.toggle.status');
	});

	// Perfume Inventory: Stock Ledger (Kartu Stok), Low-Stock Alert
	Route::middleware('permission:menu-inventory|menu-product')->group(function () {
		Route::get('/admin/inventory/stock-ledger', [StockLedgerController::class, 'index'])->name('inventory.stock-ledger');
		Route::get('/admin/inventory/stock-ledger/datatables', [StockLedgerController::class, 'getLedgers'])->name('inventory.stock-ledger.datatables');
		Route::get('/admin/inventory/stock-ledger/metrics', [StockLedgerController::class, 'getMetrics'])->name('inventory.stock-ledger.metrics');
		Route::get('/admin/inventory/low-stock', [StockLedgerController::class, 'getLowStock'])->name('inventory.low-stock');
	});

	// Perfume Inventory: Single Stock Adjustment module (opname / susut / tumpah / tester)
	Route::middleware('permission:menu-inventory|menu-product|menu-stock-adjustment-warehouse|menu-stock-adjustment-store')->group(function () {
		Route::get('/admin/inventory/adjustments', [StockAdjustmentController::class, 'index'])->name('inventory.adjustments');
		Route::get('/admin/inventory/adjustments/add', [StockAdjustmentController::class, 'showForm'])->name('inventory.adjustments.add');
		Route::get('/admin/inventory/adjustments/datatables', [StockAdjustmentController::class, 'getAdjustments'])->name('inventory.adjustments.datatables');
		Route::get('/admin/inventory/adjustments/metrics', [StockAdjustmentController::class, 'getMetrics'])->name('inventory.adjustments.metrics');
		Route::post('/admin/inventory/adjustments/save', [StockAdjustmentController::class, 'save'])->name('inventory.adjustments.save');
	});

	// Pusat Approval Dokumen lintas modul (penyesuaian, GRN, DO, transfer, PO).
	Route::middleware('permission:menu-document-approval')->group(function () {
		Route::get('/admin/approvals', [DocumentApprovalController::class, 'index'])->name('document-approvals');
		Route::get('/admin/approvals/datatables', [DocumentApprovalController::class, 'getApprovals'])->name('document-approvals.datatables');
		Route::get('/admin/approvals/{approval}', [DocumentApprovalController::class, 'detail'])->whereNumber('approval')->name('document-approvals.detail');
		Route::post('/admin/approvals/{approval}/approve', [DocumentApprovalController::class, 'approve'])->whereNumber('approval')->name('document-approvals.approve');
		Route::post('/admin/approvals/{approval}/reject', [DocumentApprovalController::class, 'reject'])->whereNumber('approval')->name('document-approvals.reject');
	});

	// Perfume Inventory: Approval dokumen penyesuaian stok (satu menu, filter jenis lokasi)
	Route::middleware('permission:menu-stock-adjustment-approval|menu-stock-adjustment-approval-warehouse|menu-stock-adjustment-approval-store')->group(function () {
		Route::get('/admin/inventory/adjustments/approvals', [StockAdjustmentController::class, 'approvals'])->name('inventory.adjustments.approvals');
		Route::get('/admin/inventory/adjustments/approvals/datatables', [StockAdjustmentController::class, 'getApprovals'])->name('inventory.adjustments.approvals.datatables');
		Route::get('/admin/inventory/adjustments/approvals/{adjustment}', [StockAdjustmentController::class, 'approvalDetail'])->whereNumber('adjustment')->name('inventory.adjustments.approvals.detail');
		Route::post('/admin/inventory/adjustments/approvals/{adjustment}/approve', [StockAdjustmentController::class, 'approve'])->whereNumber('adjustment')->name('inventory.adjustments.approvals.approve');
		Route::post('/admin/inventory/adjustments/approvals/{adjustment}/reject', [StockAdjustmentController::class, 'reject'])->whereNumber('adjustment')->name('inventory.adjustments.approvals.reject');
	});

	// Perfume Inventory: Formulation Calculator (Kalkulator Racikan)
	Route::middleware('permission:menu-inventory|menu-product')->group(function () {
		Route::get('/admin/inventory/formulation', [FormulationController::class, 'index'])->name('inventory.formulation');
		Route::post('/admin/inventory/formulation/simulate', [FormulationController::class, 'simulate'])->name('inventory.formulation.simulate');
		Route::post('/admin/inventory/formulation/consume', [FormulationController::class, 'consume'])->name('inventory.formulation.consume');
	});

	// Perfume Point of Sale (POS Kasir Retail)
	Route::middleware('permission:menu-pos|menu-inventory')->group(function () {
		Route::get('/admin/pos', [PosController::class, 'index'])->name('pos.index');
		Route::get('/admin/pos/search', [PosController::class, 'searchProducts'])->name('pos.search');
		Route::post('/admin/pos/simulate-blend', [PosController::class, 'simulateBlend'])->name('pos.simulate-blend');
		Route::post('/admin/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
		Route::get('/admin/pos/orders', [PosController::class, 'orders'])->name('pos.orders');
		Route::get('/admin/pos/order/{id}', [PosController::class, 'getOrder'])->name('pos.order.detail');
		Route::post('/admin/pos/void', [PosController::class, 'voidOrder'])->name('pos.void');
		Route::post('/admin/pos/customers', [PosController::class, 'storeCustomer'])->name('pos.customers.save');
		Route::get('/admin/pos/customers/search', [PosController::class, 'searchCustomers'])->name('pos.customers.search');
		Route::get('/admin/pos/cart', [PosController::class, 'cartState'])->name('pos.cart.state');
		Route::post('/admin/pos/cart', [PosController::class, 'saveCart'])->name('pos.cart.save');
		Route::get('/admin/pos/receipt/{id}', [PosController::class, 'receipt'])->name('pos.receipt');

		Route::get('/admin/pos/shift/current', [PosShiftController::class, 'current'])->name('pos.shift.current');
		Route::post('/admin/pos/shift/open', [PosShiftController::class, 'open'])->name('pos.shift.open');
		Route::post('/admin/pos/shift/close', [PosShiftController::class, 'close'])->name('pos.shift.close');
		Route::get('/admin/pos/shift/summary', [PosShiftController::class, 'summary'])->name('pos.shift.summary');
	});

	// Perfume Wholesale B2B, Delivery Orders (Surat Jalan), & Piutang Tempo.
	// Outlet retail-only: `menu-inventory` TIDAK dipakai sebagai alternatif karena
	// Kepala Outlet memilikinya, sehingga sebelumnya outlet dapat membuka SO grosir
	// dan piutang pelanggan lintas entitas.
	Route::middleware('permission:menu-wholesale')->group(function () {
		// Sales Orders Grosir B2B
		Route::get('/admin/wholesale/orders', [WholesaleOrderController::class, 'index'])->name('wholesale.orders');
		Route::get('/admin/wholesale/orders/datatables', [WholesaleOrderController::class, 'getOrders'])->name('wholesale.orders.datatables');
		Route::get('/admin/wholesale/orders/metrics', [WholesaleOrderController::class, 'getMetrics'])->name('wholesale.orders.metrics');
		Route::get('/admin/wholesale/orders/add', [WholesaleOrderController::class, 'showForm'])->name('wholesale.order.add');
		Route::post('/admin/wholesale/orders/save', [WholesaleOrderController::class, 'save'])->name('wholesale.order.save');
		Route::get('/admin/wholesale/orders/show/{id}', [WholesaleOrderController::class, 'show'])->name('wholesale.order.show');
		Route::get('/admin/wholesale/orders/edit/{id}', [WholesaleOrderController::class, 'edit'])->name('wholesale.order.edit');
		Route::post('/admin/wholesale/orders/update/{id}', [WholesaleOrderController::class, 'update'])->name('wholesale.order.update');
		Route::get('/admin/wholesale/orders/invoice/{id}', [WholesaleOrderController::class, 'invoice'])->name('wholesale.order.invoice');
		Route::post('/admin/wholesale/orders/cancel', [WholesaleOrderController::class, 'cancel'])->name('wholesale.order.cancel');

		// Surat Jalan (Delivery Order)
		Route::get('/admin/wholesale/delivery-orders', [DeliveryOrderController::class, 'index'])->name('wholesale.delivery-orders');
		Route::get('/admin/wholesale/delivery-orders/datatables', [DeliveryOrderController::class, 'getDeliveryOrders'])->name('wholesale.delivery.datatables');
		Route::get('/admin/wholesale/delivery-orders/create/{salesOrderId}', [DeliveryOrderController::class, 'create'])->name('wholesale.delivery.create');
		Route::post('/admin/wholesale/delivery-orders/save', [DeliveryOrderController::class, 'save'])->name('wholesale.delivery.save');
		Route::get('/admin/wholesale/delivery-orders/print/{id}', [DeliveryOrderController::class, 'print'])->name('wholesale.delivery.print');

		// Piutang Usaha & Kartu Piutang Reseller
		Route::get('/admin/wholesale/receivables', [ReceivableController::class, 'index'])->name('wholesale.receivables');
		Route::get('/admin/wholesale/receivables/customer/{customerId}', [ReceivableController::class, 'customerLedger'])->name('wholesale.receivable.customer');
		Route::post('/admin/wholesale/receivables/pay', [ReceivableController::class, 'pay'])->name('wholesale.receivable.pay');
		Route::get('/admin/wholesale/receivables/reminder/{id}', [ReceivableController::class, 'reminder'])->name('wholesale.receivable.reminder');
	});

	// Perfume Purchasing, Supplier, GRN, HPP Moving Average, & Hutang Dagang
	// Pengadaan hanya untuk gudang/owner: sengaja TIDAK memakai `menu-inventory`
	// agar staf outlet tidak dapat mengakses master supplier, PO/GRN, dan hutang dagang.
	Route::middleware('permission:menu-purchasing')->group(function () {
		// Supplier Management
		Route::get('/admin/purchasing/suppliers', [SupplierController::class, 'index'])->name('purchasing.suppliers');
		Route::get('/admin/purchasing/suppliers/datatables', [SupplierController::class, 'getSuppliers'])->name('purchasing.suppliers.datatables');
		Route::get('/admin/purchasing/suppliers/add', [SupplierController::class, 'showForm'])->name('purchasing.supplier.add');
		Route::get('/admin/purchasing/suppliers/edit/{id}', [SupplierController::class, 'showForm'])->name('purchasing.supplier.edit');
		Route::post('/admin/purchasing/suppliers/save', [SupplierController::class, 'save'])->name('purchasing.supplier.save');
		Route::post('/admin/purchasing/suppliers/toggle/{id}', [SupplierController::class, 'toggle'])->name('purchasing.supplier.toggle');
		Route::delete('/admin/purchasing/suppliers/delete/{id}', [SupplierController::class, 'delete'])->name('purchasing.supplier.delete');

		// Purchase Orders (PO)
		Route::get('/admin/purchasing/orders', [PurchaseOrderController::class, 'index'])->name('purchasing.orders');
		Route::get('/admin/purchasing/orders/datatables', [PurchaseOrderController::class, 'getOrders'])->name('purchasing.orders.datatables');
		Route::get('/admin/purchasing/orders/metrics', [PurchaseOrderController::class, 'getMetrics'])->name('purchasing.orders.metrics');
		Route::get('/admin/purchasing/orders/add', [PurchaseOrderController::class, 'showForm'])->name('purchasing.order.add');
		Route::get('/admin/purchasing/orders/edit/{id}', [PurchaseOrderController::class, 'showForm'])->name('purchasing.order.edit');
		Route::post('/admin/purchasing/orders/save', [PurchaseOrderController::class, 'save'])->name('purchasing.order.save');
		Route::put('/admin/purchasing/orders/update/{id}', [PurchaseOrderController::class, 'update'])->name('purchasing.order.update');
		Route::get('/admin/purchasing/orders/show/{id}', [PurchaseOrderController::class, 'show'])->name('purchasing.order.show');
		Route::get('/admin/purchasing/orders/print/{id}', [PurchaseOrderController::class, 'print'])->name('purchasing.order.print');
		Route::post('/admin/purchasing/orders/cancel', [PurchaseOrderController::class, 'cancel'])->name('purchasing.order.cancel');
		Route::get('/admin/purchasing/orders/low-stock', [PurchaseOrderController::class, 'getLowStockSuggestions'])->name('purchasing.order.low_stock');

		// Penerimaan Barang (Goods Receipt Notes / GRN)
		Route::get('/admin/purchasing/receipts', [GoodsReceiptController::class, 'index'])->name('purchasing.receipts');
		Route::get('/admin/purchasing/receipts/datatables', [GoodsReceiptController::class, 'getReceipts'])->name('purchasing.receipts.datatables');
		Route::get('/admin/purchasing/receipts/metrics', [GoodsReceiptController::class, 'getMetrics'])->name('purchasing.receipts.metrics');
		Route::get('/admin/purchasing/receipts/add/{purchaseOrderId?}', [GoodsReceiptController::class, 'showForm'])->name('purchasing.receipt.add');
		Route::post('/admin/purchasing/receipts/save', [GoodsReceiptController::class, 'save'])->name('purchasing.receipt.save');
		Route::get('/admin/purchasing/receipts/show/{id}', [GoodsReceiptController::class, 'show'])->name('purchasing.receipt.show');
		Route::get('/admin/purchasing/receipts/print/{id}', [GoodsReceiptController::class, 'print'])->name('purchasing.receipt.print');
		Route::post('/admin/purchasing/receipts/cancel', [GoodsReceiptController::class, 'cancel'])->name('purchasing.receipt.cancel');

		// Hutang Usaha (Accounts Payable) & Aging
		Route::get('/admin/purchasing/payables', [PayableController::class, 'index'])->name('purchasing.payables');
		Route::get('/admin/purchasing/payables/supplier/{supplierToken}', [PayableController::class, 'supplier'])->name('purchasing.payable.supplier');
		Route::post('/admin/purchasing/payables/pay', [PayableController::class, 'pay'])->name('purchasing.payable.pay');
	});

	// Perfume Multi-Entity: master lokasi/segmen/price list (hanya gudang & owner)
	// Sengaja TIDAK memakai `menu-multi-entity` sebagai alternatif: id menu induk
	// tidak boleh menjadi jalan masuk universal ke master data lintas entitas.
	Route::middleware('permission:menu-locations')->group(function () {
		Route::get('/admin/multi-entity/locations', [LocationController::class, 'index'])->name('locations');
		Route::get('/admin/multi-entity/locations/datatables', [LocationController::class, 'getLocations'])->name('locations.datatables');
		Route::get('/admin/multi-entity/locations/metrics', [LocationController::class, 'getMetrics'])->name('locations.metrics');
		Route::get('/admin/multi-entity/locations/add', [LocationController::class, 'showForm'])->name('locations.add');
		Route::get('/admin/multi-entity/locations/edit', [LocationController::class, 'showForm'])->name('locations.edit');
		Route::post('/admin/multi-entity/locations/save', [LocationController::class, 'save'])->name('locations.save');
		Route::post('/admin/multi-entity/locations/delete', [LocationController::class, 'delete'])->name('locations.delete');
		Route::post('/admin/multi-entity/locations/toggle-status', [LocationController::class, 'toggleStatus'])->name('locations.toggle.status');
	});

	Route::middleware('permission:menu-customer-segments')->group(function () {
		Route::get('/admin/multi-entity/customer-segments', [CustomerSegmentController::class, 'index'])->name('customer-segments');
		Route::get('/admin/multi-entity/customer-segments/datatables', [CustomerSegmentController::class, 'getSegments'])->name('customer-segments.datatables');
		Route::get('/admin/multi-entity/customer-segments/metrics', [CustomerSegmentController::class, 'getMetrics'])->name('customer-segments.metrics');
		Route::get('/admin/multi-entity/customer-segments/add', [CustomerSegmentController::class, 'showForm'])->name('customer-segments.add');
		Route::get('/admin/multi-entity/customer-segments/edit', [CustomerSegmentController::class, 'showForm'])->name('customer-segments.edit');
		Route::post('/admin/multi-entity/customer-segments/save', [CustomerSegmentController::class, 'save'])->name('customer-segments.save');
		Route::post('/admin/multi-entity/customer-segments/delete', [CustomerSegmentController::class, 'delete'])->name('customer-segments.delete');
		Route::post('/admin/multi-entity/customer-segments/toggle-status', [CustomerSegmentController::class, 'toggleStatus'])->name('customer-segments.toggle.status');
	});

	Route::middleware('permission:menu-price-lists')->group(function () {
		Route::get('/admin/multi-entity/price-lists', [PriceListController::class, 'index'])->name('price-lists');
		Route::get('/admin/multi-entity/price-lists/datatables', [PriceListController::class, 'getPriceLists'])->name('price-lists.datatables');
		Route::get('/admin/multi-entity/price-lists/metrics', [PriceListController::class, 'getMetrics'])->name('price-lists.metrics');
		Route::get('/admin/multi-entity/price-lists/add', [PriceListController::class, 'showForm'])->name('price-lists.add');
		Route::get('/admin/multi-entity/price-lists/edit', [PriceListController::class, 'showForm'])->name('price-lists.edit');
		Route::post('/admin/multi-entity/price-lists/save', [PriceListController::class, 'save'])->name('price-lists.save');
		Route::post('/admin/multi-entity/price-lists/delete', [PriceListController::class, 'delete'])->name('price-lists.delete');
		Route::post('/admin/multi-entity/price-lists/toggle-status', [PriceListController::class, 'toggleStatus'])->name('price-lists.toggle.status');
	});

	// Penjualan Internal Gudang -> Outlet — BACA.
	// Outlet berhak melihat daftar faktur internal dan mencetak dokumen tagihannya
	// sendiri (controller membatasi query ke `buyer_location_id` miliknya) melalui
	// permission khusus `menu-internal-sale-invoices` yang bersifat read-only.
	// `menu-inventory` sengaja TIDAK dipakai sebagai alternatif agar pola OR yang
	// menjadi akar celah P5 tidak terulang.
	Route::middleware('permission:menu-internal-sales|menu-internal-sale-invoices')->group(function () {
		Route::get('/admin/multi-entity/internal-sales', [InternalSaleController::class, 'index'])->name('internal-sales');
		Route::get('/admin/multi-entity/internal-sales/datatables', [InternalSaleController::class, 'getSales'])->name('internal-sales.datatables');
		Route::get('/admin/multi-entity/internal-sales/metrics', [InternalSaleController::class, 'getMetrics'])->name('internal-sales.metrics');
		Route::get('/admin/multi-entity/internal-sales/invoice', [InternalSaleController::class, 'invoice'])->name('internal-sales.invoice');
	});

	// Penjualan Internal Gudang -> Outlet — TULIS (gudang/owner saja).
	// Penerbitan faktur, pelunasan kliring, dan pembatalan adalah wewenang gudang.
	// Guard `assertWarehouseAccess()` di controller dipertahankan sebagai lapis kedua.
	Route::middleware('permission:menu-internal-sales')->group(function () {
		Route::get('/admin/multi-entity/internal-sales/add', [InternalSaleController::class, 'showForm'])->name('internal-sales.add');
		Route::get('/admin/multi-entity/internal-sales/prices', [InternalSaleController::class, 'prices'])->name('internal-sales.prices');

		Route::get('/admin/multi-entity/internal-sales/draft', [InternalSaleController::class, 'draft'])->name('internal-sales.draft');
		Route::post('/admin/multi-entity/internal-sales/draft/save', [InternalSaleController::class, 'saveDraft'])->name('internal-sales.draft.save');
		Route::post('/admin/multi-entity/internal-sales/draft/clear', [InternalSaleController::class, 'clearDraft'])->name('internal-sales.draft.clear');

		Route::post('/admin/multi-entity/internal-sales/save', [InternalSaleController::class, 'save'])->name('internal-sales.save');
		Route::post('/admin/multi-entity/internal-sales/pay', [InternalSaleController::class, 'pay'])->name('internal-sales.pay');
		Route::post('/admin/multi-entity/internal-sales/void', [InternalSaleController::class, 'void'])->name('internal-sales.void');
	});

	// Transfer Stok & permintaan barang outlet (outlet boleh mengajukan permintaan).
	// `menu-multi-entity` tidak dipakai lagi sebagai jalan masuk universal.
	Route::middleware('permission:menu-stock-transfers|menu-inventory')->group(function () {
		Route::get('/admin/multi-entity/stock-transfers', [StockTransferController::class, 'index'])->name('stock-transfers');
		Route::get('/admin/multi-entity/stock-transfers/datatables', [StockTransferController::class, 'getTransfers'])->name('stock-transfers.datatables');
		Route::get('/admin/multi-entity/stock-transfers/metrics', [StockTransferController::class, 'getMetrics'])->name('stock-transfers.metrics');
		Route::get('/admin/multi-entity/stock-transfers/add', [StockTransferController::class, 'showForm'])->name('stock-transfers.add');
		Route::post('/admin/multi-entity/stock-transfers/save', [StockTransferController::class, 'save'])->name('stock-transfers.save');
		Route::get('/admin/multi-entity/stock-transfers/show', [StockTransferController::class, 'show'])->name('stock-transfers.show');
		Route::post('/admin/multi-entity/stock-transfers/action', [StockTransferController::class, 'action'])->name('stock-transfers.action');
	});

	// Perfume Reports: Laba Rugi, Best Sellers, Arus Kas & Audit Stok
	Route::middleware('permission:menu-reports|menu-pos|menu-wholesale')->group(function () {
		Route::get('/admin/reports/profit-loss', [ReportController::class, 'profitLoss'])->name('perfume.reports.profit_loss');
		Route::get('/admin/reports/best-sellers', [ReportController::class, 'bestSellers'])->name('perfume.reports.best_sellers');
		Route::get('/admin/reports/cash-flow', [ReportController::class, 'cashFlow'])->name('perfume.reports.cash_flow');
		Route::get('/admin/reports/stock-audit', [ReportController::class, 'stockAudit'])->name('perfume.reports.stock_audit');
		Route::get('/admin/reports/export/{type}', [ReportController::class, 'export'])->name('perfume.reports.export');
	});

	// Hentikan impersonasi: dapat diakses user yang sedang di-impersonasi
	// walau grupnya tidak memiliki menu pengguna. Diletakkan di luar grup
	// permission agar admin selalu bisa kembali ke akunnya sendiri.
	Route::post('/admin/users/impersonate/stop', [UserController::class, 'stopImpersonate'])->name('users.impersonate.stop');

	Route::middleware('permission:menu-user')->group(function () {
		Route::get('/admin/users', [UserController::class, 'index'])->name('users');
		Route::get('/admin/users/add', [UserController::class, 'showForm'])->name('users.add');
		Route::get('/admin/users/edit', [UserController::class, 'showForm'])->name('users.edit');
		Route::get('/admin/users/datatables', [UserController::class, 'getUsers'])->name('users.datatables');
		Route::post('/admin/users/save', [UserController::class, 'save'])->name('users.save');
		Route::post('/admin/users/delete', [UserController::class, 'delete'])->name('users.delete');
		Route::get('/admin/users/metrics', [UserController::class, 'getMetrics'])->name('users.metrics');
		Route::post('/admin/users/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle.status');
		Route::get('/admin/users/export', [UserController::class, 'export'])->name('users.export');
		Route::post('/admin/users/impersonate', [UserController::class, 'impersonate'])->name('users.impersonate');
	});

	Route::middleware('permission:menu-usergroup')->group(function () {
		Route::get('/admin/usergroup', [UserGroupController::class, 'index'])->name('usergroup');
		Route::get('/admin/usergroup/add', [UserGroupController::class, 'showForm'])->name('usergroup.add');
		Route::get('/admin/usergroup/edit', [UserGroupController::class, 'showForm'])->name('usergroup.edit');
		Route::get('/admin/usergroup/datatables', [UserGroupController::class, 'getUserGroups'])->name('usergroup.datatables');
		Route::post('/admin/usergroup/save', [UserGroupController::class, 'save'])->name('usergroup.save');
		Route::post('/admin/usergroup/delete', [UserGroupController::class, 'delete'])->name('usergroup.delete');
		Route::post('/admin/usergroup/permissions', [UserGroupController::class, 'permission'])->name('usergroup.permission');
		Route::get('/admin/usergroup/metrics', [UserGroupController::class, 'getMetrics'])->name('usergroup.metrics');
	});

	Route::middleware('permission:menu-login-history')->group(function () {
		Route::get('/admin/login-history', [LoginLogController::class, 'index'])->name('login-history');
		Route::post('/admin/login-history/datatables', [LoginLogController::class, 'getDataTable'])->name('login-history.datatables');
		Route::get('/admin/login-history/{id}', [LoginLogController::class, 'show'])->name('login-history.show');
		Route::post('/admin/login-history/delete', [LoginLogController::class, 'delete'])->name('login-history.delete');
		Route::post('/admin/login-history/clear', [LoginLogController::class, 'clear'])->name('login-history.clear');
	});

	Route::middleware('permission:menu-config')->group(function () {
		Route::get('/admin/config', [ConfigController::class, 'index'])->name('config');
		Route::post('/admin/config/save', [ConfigController::class, 'save'])->name('config.save');
	});

	Route::middleware('permission:menu-activity-log')->group(function () {
		Route::get('/admin/activity-log', [ActivityLogController::class, 'index'])->name('activity-log');
		Route::post('/admin/activity-log/data', [ActivityLogController::class, 'getDataTable'])->name('activity-log.datatable');
		Route::get('/admin/activity-log/{id}', [ActivityLogController::class, 'show'])->name('activity-log.show');
		Route::post('/admin/activity-log/delete', [ActivityLogController::class, 'delete'])->name('activity-log.delete');
		Route::post('/admin/activity-log/clear', [ActivityLogController::class, 'clear'])->name('activity-log.clear');
	});

	Route::middleware('permission:menu-update')->group(function () {
		Route::get('/admin/update', [UpdateController::class, 'index'])->name('update');
		Route::post('/admin/update/upload', [UpdateController::class, 'upload'])->name('update.upload');
		Route::get('/admin/update/unzip/{token}', [UpdateController::class, 'unzip'])->name('update.unzip');
		Route::get('/admin/update/move/{token}', [UpdateController::class, 'move'])->name('update.move');
		Route::get('/admin/update/sql/{token}', [UpdateController::class, 'sql'])->name('update.sql');
		Route::get('/admin/update/clean/{token}', [UpdateController::class, 'clean'])->name('update.clean');
	});

	Route::middleware('permission:menu-design')->group(function () {
		Route::get('/admin/design', [DesignController::class, 'index'])->name('design');
		Route::post('/admin/design/save', [DesignController::class, 'save'])->name('design.save');
		Route::post('/admin/design/savesection', [DesignController::class, 'savesection'])->name('design.savesection');
		Route::post('/admin/design/getsection', [DesignController::class, 'getsection'])->name('design.getsection');
		Route::post('/admin/design/deletesection', [DesignController::class, 'deletesection'])->name('design.deletesection');
		Route::post('/admin/design/upload-image', [DesignController::class, 'uploadImage'])->name('design.upload.image');
	});

	Route::middleware('permission:menu-email')->group(function () {
		Route::get('/admin/email', [EmailController::class, 'index'])->name('email');
		Route::get('/admin/mailtemplate/add', [EmailController::class, 'showForm'])->name('template.add');
		Route::get('/admin/mailtemplate/edit', [EmailController::class, 'showForm'])->name('template.edit');
		Route::get('/admin/mailtemplate/datatables', [EmailController::class, 'getTemplates'])->name('template.datatables');
		Route::post('/admin/mailtemplate/save', [EmailController::class, 'save'])->name('template.save');
		Route::post('/admin/mailtemplate/delete', [EmailController::class, 'delete'])->name('template.delete');
		Route::post('/admin/mailtemplate/upload-image', [EmailController::class, 'uploadImage'])->name('template.upload.image');
		Route::get('/admin/mailtemplate/metrics', [EmailController::class, 'getMetrics'])->name('template.metrics');
		Route::get('/admin/mailtemplate/preview/{id}', [EmailController::class, 'preview'])->name('template.preview');
		Route::get('/admin/mailtemplate/content/{id}', [EmailController::class, 'getContent'])->name('template.content');

		Route::get('/admin/mail/broadcast', [EmailController::class, 'broadcast'])->name('mail.broadcast');
		Route::post('/admin/mail/submit', [EmailController::class, 'submit'])->name('broadcast.submit');
	});

	Route::get('/filemanager', [FileManagerController::class, 'index'])->name('filemanager');
	Route::post('/filemanager/upload', [FileManagerController::class, 'uploadImage'])->name('filemanager.upload');
	Route::post('/filemanager/folder', [FileManagerController::class, 'createFolder'])->name('filemanager.folder');
	Route::post('/filemanager/remove', [FileManagerController::class, 'deleteItems'])->name('filemanager.remove');
	Route::get('/admin/profile', [UserController::class, 'profile'])->name('profile');
	Route::post('/admin/profile/save', [UserController::class, 'save'])->name('profile.save');
	Route::get('/admin/dashboard', [HomeController::class, 'index'])->name('dashboard.index');
	Route::get('/admin', [HomeController::class, 'index']);
	Route::post('/admin/send-email', [ConfigController::class, 'sendmail'])->name('email.send');

	Route::get('/admin/denied', function () {
		$breadcrumbs[] = array(
            'text'      => 'Beranda',
            'href'      => route('dashboard.index'),
            'icon'      => 'fa-home',
            'sparator'  => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'
        );

        $breadcrumbs[] = array(
            'text'  => 'Akses Ditolak',
            'icon'  => '',
            'href'  => route('error.denied')
        );

		return response()->view('backend.error.denied', 
			[
				'title'         => 'Akses Ditolak (403)',
                'subtitle'      => 'Hak Akses Tidak Memadai',
                'denied'        => 'Anda tidak memiliki hak akses untuk membuka halaman atau fitur ini.',
                'breadcrumbs'   => $breadcrumbs
			], 403);
	})->name('error.denied');

	Route::get('/admin/not-found', function () {
		$breadcrumbs[] = array(
			'text'      => 'Beranda',
			'href'      => route('dashboard.index'),
			'icon'      => 'fa-home',
			'sparator'  => '<li class="separator"><i class="flaticon-right-arrow"></i></li>'
		);

		$breadcrumbs[] = array(
			'text'  => 'Tidak Ditemukan',
			'icon'  => '',
			'href'  => route('admin.error.notfound')
		);

		return response()->view('backend.error.notfound', 
			[
				'title'         => 'Halaman Tidak Ditemukan (404)',
				'subtitle'      => 'Halaman Tidak Ditemukan',
				'denied'        => 'Halaman atau URL yang Anda tuju tidak ditemukan pada sistem.',
				'breadcrumbs'   => $breadcrumbs
			], 404);
	})->name('admin.error.notfound');
});

Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');

Route::get('/lang/{locale}', [LocaleController::class, 'switch'])->name('lang.switch');

Route::get('/contact', [FrontContactController::class, 'index'])->name('contact');
Route::post('/contact/send', [FrontContactController::class, 'send'])->name('contact.send');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::get('/page/{slug}', [FrontPageController::class, 'index'])->name('index.page');
Route::get('/posts', [FrontPostController::class, 'allPosts'])->name('front.posts');
Route::get('/post', [FrontPostController::class, 'allPosts']);
Route::get('/post/category/{slug}', [FrontPostController::class, 'category'])->name('front.post.category');
Route::get('/post/search', [FrontPostController::class, 'search'])->name('post.search');
Route::get('/post/{slug}', [FrontPostController::class, 'index'])->name('index.post');

Route::get('/check-session', function () {
	return response()->json([
		'user' => session('user')
	]);
})->middleware('auth');

Route::get('/katalog', [PerfumeCatalogController::class, 'index'])->name('catalog.perfume.index');
Route::get('/katalog/api/search', [PerfumeCatalogController::class, 'apiSearch'])->name('catalog.perfume.search');
Route::get('/katalog/{slug}', [PerfumeCatalogController::class, 'show'])->name('catalog.perfume.show');

Route::get('/', [IndexController::class, 'index'])->name('index');
