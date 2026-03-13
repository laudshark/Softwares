<?php

namespace App\Console\Commands;

use App\Brands;
use App\Business;
use App\BusinessLocation;
use App\Category;
use App\Contact;
use App\ExpenseCategory;
use App\Product;
use App\ProductVariation;
use App\TaxRate;
use App\Transaction;
use App\Unit;
use App\User;
use App\Utils\ProductUtil;
use App\Utils\TransactionUtil;
use App\Variation;
use Carbon\Carbon;
use DB;
use Illuminate\Console\Command;

class SeedLiveSampleData extends Command
{
    protected $signature = 'pos:seedLiveSample {--business=2 : Business ID to seed}';

    protected $description = 'Seed realistic live-style sample data for a business';

    protected const SAMPLE_MARKER = 'live_sample_seeded_at';

    protected const SAMPLE_VERSION = '1.0.0';

    public function handle(ProductUtil $productUtil, TransactionUtil $transactionUtil)
    {
        ini_set('max_execution_time', 0);
        ini_set('memory_limit', '512M');

        $business_id = (int) $this->option('business');
        $business = Business::find($business_id);

        if (empty($business)) {
            $this->error("Business {$business_id} was not found.");

            return 1;
        }

        $common_settings = ! empty($business->common_settings) ? $business->common_settings : [];
        if (! empty($common_settings[self::SAMPLE_MARKER])) {
            $this->warn("Sample data already exists for business {$business_id} (seeded at {$common_settings[self::SAMPLE_MARKER]}).");

            return 0;
        }

        $owner = User::find($business->owner_id);
        if (empty($owner)) {
            $owner = User::where('business_id', $business_id)->orderBy('id')->first();
        }
        if (empty($owner)) {
            $this->error("No user was found for business {$business_id}.");

            return 1;
        }

        $primary_location = BusinessLocation::where('business_id', $business_id)->orderBy('id')->first();
        if (empty($primary_location)) {
            $this->error("Business {$business_id} has no location to seed against.");

            return 1;
        }

        try {
            DB::beginTransaction();

            $this->configureBusiness($business);

            $secondary_location = $this->ensureSecondaryLocation($business, $primary_location);
            $unit = $this->ensureUnit($business_id, $owner->id);
            $category_hardware = $this->ensureCategory($business_id, $owner->id, 'Hardware', 'LIVE-HW');
            $category_supplies = $this->ensureCategory($business_id, $owner->id, 'Consumables', 'LIVE-CS');
            $brand = $this->ensureBrand($business_id, $owner->id, 'Diaba Technologies');
            $tax_rate = $this->ensureTaxRate($business_id, $owner->id, 'Sample VAT 15%', 15);
            $expense_category = $this->ensureExpenseCategory($business_id, 'Utilities');
            $expense_sub_category = $this->ensureExpenseCategory($business_id, 'Internet Service', $expense_category->id);

            $supplier = $this->ensureContact($business_id, $owner->id, [
                'type' => 'supplier',
                'contact_id' => 'LIVE-SUP-001',
                'name' => 'Kwame Supplier',
                'supplier_business_name' => 'Diaba Distribution Hub',
                'mobile' => '0240000001',
                'email' => 'supplier.live@diaba.local',
                'city' => 'Accra',
                'state' => 'Greater Accra',
                'country' => 'Ghana',
                'address_line_1' => 'Industrial Area',
            ]);

            $customer = $this->ensureContact($business_id, $owner->id, [
                'type' => 'customer',
                'contact_id' => 'LIVE-CUST-001',
                'name' => 'Ama Mensah',
                'supplier_business_name' => 'Akwaaba Retail',
                'mobile' => '0240000002',
                'email' => 'customer.live@diaba.local',
                'city' => 'Accra',
                'state' => 'Greater Accra',
                'country' => 'Ghana',
                'address_line_1' => 'Spintex Road',
            ]);

            $products = $this->ensureProducts($business_id, $owner->id, $brand->id, $unit->id, $tax_rate->id, [$primary_location->id, $secondary_location->id], [
                [
                    'name' => 'Shop POS Terminal',
                    'sku' => 'LIVE-PROD-TERM',
                    'category_id' => $category_hardware->id,
                    'purchase_price' => 2200,
                    'sell_price' => 2850,
                    'alert_quantity' => 1,
                ],
                [
                    'name' => 'Barcode Scanner',
                    'sku' => 'LIVE-PROD-SCAN',
                    'category_id' => $category_hardware->id,
                    'purchase_price' => 120,
                    'sell_price' => 175,
                    'alert_quantity' => 3,
                ],
                [
                    'name' => 'Receipt Paper Roll',
                    'sku' => 'LIVE-PROD-PAPER',
                    'category_id' => $category_supplies->id,
                    'purchase_price' => 6,
                    'sell_price' => 10,
                    'alert_quantity' => 25,
                ],
                [
                    'name' => 'Cash Drawer',
                    'sku' => 'LIVE-PROD-DRAWER',
                    'category_id' => $category_hardware->id,
                    'purchase_price' => 145,
                    'sell_price' => 215,
                    'alert_quantity' => 2,
                ],
                [
                    'name' => 'UPS Backup',
                    'sku' => 'LIVE-PROD-UPS',
                    'category_id' => $category_hardware->id,
                    'purchase_price' => 340,
                    'sell_price' => 480,
                    'alert_quantity' => 1,
                ],
            ]);

            $purchase_requisition = $this->createPurchaseRequisition(
                $business_id,
                $owner->id,
                $primary_location->id,
                Carbon::now()->subDays(10),
                Carbon::now()->addDays(7),
                'LIVE-PR-001',
                [
                    $this->purchaseLinePayload($products['LIVE-PROD-TERM'], 4, 0, $unit->id),
                    $this->purchaseLinePayload($products['LIVE-PROD-SCAN'], 15, 0, $unit->id),
                ]
            );

            $purchase_order = $this->createPurchaseOrder(
                $business_id,
                $owner->id,
                $primary_location->id,
                $supplier,
                Carbon::now()->subDays(8),
                Carbon::now()->addDays(5),
                'LIVE-PO-001',
                [$purchase_requisition->id],
                [
                    $this->purchaseLinePayload($products['LIVE-PROD-TERM'], 4, 2200, $unit->id, [
                        'purchase_requisition_line_id' => $purchase_requisition->purchase_lines[0]->id,
                    ]),
                    $this->purchaseLinePayload($products['LIVE-PROD-SCAN'], 12, 120, $unit->id, [
                        'purchase_requisition_line_id' => $purchase_requisition->purchase_lines[1]->id,
                    ]),
                ],
                $productUtil,
                $transactionUtil
            );

            $linked_purchase = $this->createPurchase(
                $business_id,
                $owner->id,
                $primary_location->id,
                $supplier,
                Carbon::now()->subDays(6),
                'LIVE-PUR-001',
                [$purchase_order->id],
                [
                    $this->purchaseLinePayload($products['LIVE-PROD-TERM'], 4, 2200, $unit->id, [
                        'purchase_order_line_id' => $purchase_order->purchase_lines[0]->id,
                    ]),
                    $this->purchaseLinePayload($products['LIVE-PROD-SCAN'], 12, 120, $unit->id, [
                        'purchase_order_line_id' => $purchase_order->purchase_lines[1]->id,
                    ]),
                ],
                [
                    ['amount' => 8800, 'method' => 'bank_transfer', 'paid_on' => Carbon::now()->subDays(6)->toDateTimeString()],
                ],
                $productUtil,
                $transactionUtil
            );

            $standalone_purchase = $this->createPurchase(
                $business_id,
                $owner->id,
                $primary_location->id,
                $supplier,
                Carbon::now()->subDays(5),
                'LIVE-PUR-002',
                [],
                [
                    $this->purchaseLinePayload($products['LIVE-PROD-PAPER'], 150, 6, $unit->id),
                    $this->purchaseLinePayload($products['LIVE-PROD-DRAWER'], 6, 145, $unit->id),
                    $this->purchaseLinePayload($products['LIVE-PROD-UPS'], 3, 340, $unit->id),
                ],
                [
                    ['amount' => 1200, 'method' => 'cash', 'paid_on' => Carbon::now()->subDays(5)->toDateTimeString()],
                ],
                $productUtil,
                $transactionUtil
            );

            $sales_order = $this->createSalesOrder(
                $business_id,
                $owner->id,
                $primary_location->id,
                $customer,
                Carbon::now()->subDays(4),
                'LIVE-SO-001',
                [
                    $this->sellLinePayload($products['LIVE-PROD-SCAN'], 6),
                    $this->sellLinePayload($products['LIVE-PROD-TERM'], 1),
                ],
                $transactionUtil
            );

            $sale_from_order = $this->createSale(
                $business_id,
                $owner->id,
                $primary_location->id,
                $customer,
                Carbon::now()->subDays(3),
                'LIVE-SALE-001',
                [
                    $this->sellLinePayload($products['LIVE-PROD-SCAN'], 4, [
                        'so_line_id' => $sales_order->sell_lines[0]->id,
                    ]),
                    $this->sellLinePayload($products['LIVE-PROD-TERM'], 1, [
                        'so_line_id' => $sales_order->sell_lines[1]->id,
                    ]),
                ],
                [
                    ['amount' => 3550, 'method' => 'card', 'paid_on' => Carbon::now()->subDays(3)->toDateTimeString()],
                ],
                [
                    'sales_order_ids' => [$sales_order->id],
                    'shipping_status' => 'shipped',
                    'shipping_charges' => 50,
                    'payment_status' => 'due',
                    'sale_note' => 'Seeded live sample sale linked to sales order.',
                ],
                $productUtil,
                $transactionUtil
            );

            $shipment_sale = $this->createSale(
                $business_id,
                $owner->id,
                $primary_location->id,
                $customer,
                Carbon::now()->subDays(2),
                'LIVE-SALE-002',
                [
                    $this->sellLinePayload($products['LIVE-PROD-PAPER'], 24),
                    $this->sellLinePayload($products['LIVE-PROD-DRAWER'], 2),
                ],
                [
                    ['amount' => 200, 'method' => 'cash', 'paid_on' => Carbon::now()->subDays(2)->toDateTimeString()],
                ],
                [
                    'shipping_status' => 'packed',
                    'shipping_charges' => 35,
                    'payment_status' => 'due',
                    'sale_note' => 'Seeded live sample shipment pending delivery.',
                ],
                $productUtil,
                $transactionUtil
            );

            $quotation = $this->createQuotation(
                $business_id,
                $owner->id,
                $primary_location->id,
                $customer,
                Carbon::now()->subDay(),
                'LIVE-QUO-001',
                [
                    $this->sellLinePayload($products['LIVE-PROD-SCAN'], 2),
                    $this->sellLinePayload($products['LIVE-PROD-PAPER'], 12),
                ],
                $transactionUtil
            );

            $stock_transfer = $this->createStockTransfer(
                $business_id,
                $owner->id,
                $primary_location,
                $secondary_location,
                Carbon::now()->subDay(),
                'LIVE-ST-001',
                [
                    $this->transferLinePayload($products['LIVE-PROD-PAPER'], 40, 6),
                    $this->transferLinePayload($products['LIVE-PROD-SCAN'], 2, 120),
                ],
                $productUtil,
                $transactionUtil
            );

            $stock_adjustment = $this->createStockAdjustment(
                $business_id,
                $owner->id,
                $primary_location->id,
                Carbon::now(),
                'LIVE-SA-001',
                'normal',
                'Seeded live sample write-off for damaged rolls.',
                [
                    [
                        'product_id' => $products['LIVE-PROD-PAPER']['product']->id,
                        'variation_id' => $products['LIVE-PROD-PAPER']['variation']->id,
                        'quantity' => 5,
                        'unit_price' => 6,
                    ],
                ],
                $productUtil,
                $transactionUtil
            );

            $expense = $this->createExpense(
                $business_id,
                $owner->id,
                $primary_location->id,
                $supplier,
                Carbon::now(),
                'LIVE-EXP-001',
                220,
                $expense_category->id,
                $expense_sub_category->id,
                'Seeded monthly internet service expense.',
                [
                    ['amount' => 120, 'method' => 'bank_transfer', 'paid_on' => Carbon::now()->toDateTimeString()],
                ],
                $transactionUtil
            );

            $common_settings = ! empty($business->common_settings) ? $business->common_settings : [];
            $common_settings['enable_purchase_order'] = 1;
            $common_settings['enable_purchase_requisition'] = 1;
            $common_settings[self::SAMPLE_MARKER] = Carbon::now()->toDateTimeString();
            $common_settings['live_sample_seed_version'] = self::SAMPLE_VERSION;
            $business->common_settings = $common_settings;
            $business->save();

            DB::commit();

            $this->info('Live sample data seeded successfully.');
            $this->line(' - locations: 2');
            $this->line(' - contacts: 2');
            $this->line(' - products: '.count($products));
            $this->line(' - purchase requisition: '.$purchase_requisition->ref_no);
            $this->line(' - purchase order: '.$purchase_order->ref_no);
            $this->line(' - purchases: '.$linked_purchase->ref_no.', '.$standalone_purchase->ref_no);
            $this->line(' - sales order: '.$sales_order->invoice_no);
            $this->line(' - sales: '.$sale_from_order->invoice_no.', '.$shipment_sale->invoice_no);
            $this->line(' - quotation: '.$quotation->invoice_no);
            $this->line(' - stock transfer: '.$stock_transfer->ref_no);
            $this->line(' - stock adjustment: '.$stock_adjustment->ref_no);
            $this->line(' - expense: '.$expense->ref_no);
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error($e->getMessage());
            \Log::emergency('File:'.$e->getFile().' Line:'.$e->getLine().' Message:'.$e->getMessage());

            return 1;
        }

        return 0;
    }

    protected function configureBusiness(Business $business)
    {
        $common_settings = ! empty($business->common_settings) ? $business->common_settings : [];
        $common_settings['enable_purchase_order'] = 1;
        $common_settings['enable_purchase_requisition'] = 1;
        $business->common_settings = $common_settings;

        $pos_settings = ! empty($business->pos_settings) ? json_decode($business->pos_settings, true) : [];
        $pos_settings['enable_sales_order'] = 1;
        $business->pos_settings = json_encode($pos_settings);
        $business->save();
    }

    protected function ensureSecondaryLocation(Business $business, BusinessLocation $primary_location)
    {
        $location = BusinessLocation::where('business_id', $business->id)
            ->where('name', 'Dispatch Annex')
            ->first();

        if (! empty($location)) {
            return $location;
        }

        return BusinessLocation::create([
            'business_id' => $business->id,
            'name' => 'Dispatch Annex',
            'landmark' => $primary_location->landmark,
            'country' => $primary_location->country,
            'state' => $primary_location->state,
            'city' => $primary_location->city,
            'zip_code' => $primary_location->zip_code,
            'mobile' => $primary_location->mobile,
            'alternate_number' => $primary_location->alternate_number,
            'email' => $primary_location->email,
            'invoice_scheme_id' => $primary_location->invoice_scheme_id,
            'invoice_layout_id' => $primary_location->invoice_layout_id,
            'print_receipt_on_invoice' => $primary_location->print_receipt_on_invoice,
            'receipt_printer_type' => $primary_location->receipt_printer_type,
            'printer_id' => $primary_location->printer_id,
            'website' => $primary_location->website,
            'custom_field1' => $primary_location->custom_field1,
            'custom_field2' => $primary_location->custom_field2,
            'custom_field3' => $primary_location->custom_field3,
            'custom_field4' => $primary_location->custom_field4,
            'location_id' => 'LIVE-BL-002',
            'selling_price_group_id' => $primary_location->selling_price_group_id,
            'default_payment_accounts' => $primary_location->default_payment_accounts,
            'is_active' => 1,
            'sale_invoice_layout_id' => $primary_location->sale_invoice_layout_id,
            'sale_invoice_scheme_id' => $primary_location->sale_invoice_scheme_id,
        ]);
    }

    protected function ensureUnit($business_id, $created_by)
    {
        $unit = Unit::where('business_id', $business_id)
            ->where('actual_name', 'Pieces')
            ->first();

        if (! empty($unit)) {
            return $unit;
        }

        return Unit::create([
            'business_id' => $business_id,
            'actual_name' => 'Pieces',
            'short_name' => 'Pc(s)',
            'allow_decimal' => 0,
            'created_by' => $created_by,
        ]);
    }

    protected function ensureCategory($business_id, $created_by, $name, $short_code)
    {
        return Category::updateOrCreate(
            ['business_id' => $business_id, 'name' => $name, 'category_type' => 'product'],
            [
                'short_code' => $short_code,
                'parent_id' => 0,
                'created_by' => $created_by,
            ]
        );
    }

    protected function ensureBrand($business_id, $created_by, $name)
    {
        return Brands::updateOrCreate(
            ['business_id' => $business_id, 'name' => $name],
            ['created_by' => $created_by]
        );
    }

    protected function ensureTaxRate($business_id, $created_by, $name, $amount)
    {
        return TaxRate::updateOrCreate(
            ['business_id' => $business_id, 'name' => $name],
            [
                'amount' => $amount,
                'created_by' => $created_by,
                'is_tax_group' => 0,
                'for_tax_group' => 0,
            ]
        );
    }

    protected function ensureExpenseCategory($business_id, $name, $parent_id = null)
    {
        return ExpenseCategory::updateOrCreate(
            ['business_id' => $business_id, 'name' => $name, 'parent_id' => $parent_id],
            []
        );
    }

    protected function ensureContact($business_id, $created_by, array $contact_data)
    {
        $payload = array_merge([
            'business_id' => $business_id,
            'created_by' => $created_by,
            'credit_limit' => 0,
            'balance' => 0,
        ], $contact_data);

        return Contact::updateOrCreate(
            ['business_id' => $business_id, 'contact_id' => $contact_data['contact_id']],
            $payload
        );
    }

    protected function ensureProducts($business_id, $created_by, $brand_id, $unit_id, $tax_id, array $location_ids, array $products)
    {
        $seeded = [];

        foreach ($products as $product_row) {
            $product = Product::updateOrCreate(
                ['business_id' => $business_id, 'sku' => $product_row['sku']],
                [
                    'name' => $product_row['name'],
                    'type' => 'single',
                    'unit_id' => $unit_id,
                    'brand_id' => $brand_id,
                    'category_id' => $product_row['category_id'],
                    'tax' => $tax_id,
                    'tax_type' => 'exclusive',
                    'enable_stock' => 1,
                    'alert_quantity' => $product_row['alert_quantity'],
                    'barcode_type' => 'C128',
                    'created_by' => $created_by,
                    'is_inactive' => 0,
                    'not_for_selling' => 0,
                ]
            );

            $product->product_locations()->sync($location_ids);

            $product_variation = ProductVariation::firstOrCreate(
                ['product_id' => $product->id, 'name' => 'DUMMY'],
                ['is_dummy' => 1]
            );

            $variation = Variation::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'product_variation_id' => $product_variation->id,
                    'name' => 'DUMMY',
                ],
                [
                    'sub_sku' => $product_row['sku'],
                    'default_purchase_price' => $product_row['purchase_price'],
                    'dpp_inc_tax' => $product_row['purchase_price'],
                    'profit_percent' => round((($product_row['sell_price'] - $product_row['purchase_price']) / $product_row['purchase_price']) * 100, 2),
                    'default_sell_price' => $product_row['sell_price'],
                    'sell_price_inc_tax' => $product_row['sell_price'],
                    'combo_variations' => [],
                ]
            );

            $seeded[$product_row['sku']] = [
                'product' => $product,
                'variation' => $variation,
                'purchase_price' => $product_row['purchase_price'],
                'sell_price' => $product_row['sell_price'],
            ];
        }

        return $seeded;
    }

    protected function createPurchaseRequisition($business_id, $created_by, $location_id, Carbon $transaction_date, Carbon $delivery_date, $ref_no, array $purchase_lines)
    {
        $transaction = Transaction::create([
            'business_id' => $business_id,
            'location_id' => $location_id,
            'type' => 'purchase_requisition',
            'status' => 'ordered',
            'payment_status' => 'due',
            'ref_no' => $ref_no,
            'transaction_date' => $transaction_date->toDateTimeString(),
            'delivery_date' => $delivery_date->toDateTimeString(),
            'total_before_tax' => 0,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'shipping_charges' => 0,
            'final_total' => 0,
            'created_by' => $created_by,
            'exchange_rate' => 1,
            'rp_earned' => 0,
            'rp_redeemed' => 0,
            'rp_redeemed_amount' => 0,
            'round_off_amount' => 0,
        ]);

        $transaction->purchase_lines()->createMany($purchase_lines);

        return $transaction->load('purchase_lines');
    }

    protected function createPurchaseOrder($business_id, $created_by, $location_id, Contact $supplier, Carbon $transaction_date, Carbon $delivery_date, $ref_no, array $purchase_requisition_ids, array $purchase_lines, ProductUtil $productUtil, TransactionUtil $transactionUtil)
    {
        $currency_details = $transactionUtil->purchaseCurrencyDetails($business_id);
        $totals = $this->sumPurchaseLines($purchase_lines);

        $transaction = Transaction::create([
            'business_id' => $business_id,
            'location_id' => $location_id,
            'type' => 'purchase_order',
            'status' => 'ordered',
            'payment_status' => 'due',
            'contact_id' => $supplier->id,
            'ref_no' => $ref_no,
            'transaction_date' => $transaction_date->toDateTimeString(),
            'delivery_date' => $delivery_date->toDateTimeString(),
            'total_before_tax' => $totals,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'shipping_charges' => 0,
            'final_total' => $totals,
            'created_by' => $created_by,
            'exchange_rate' => 1,
            'pay_term_number' => $supplier->pay_term_number,
            'pay_term_type' => $supplier->pay_term_type,
            'purchase_requisition_ids' => $purchase_requisition_ids,
            'shipping_status' => 'ordered',
            'rp_earned' => 0,
            'rp_redeemed' => 0,
            'rp_redeemed_amount' => 0,
            'round_off_amount' => 0,
        ]);

        $productUtil->createOrUpdatePurchaseLines($transaction, $purchase_lines, $currency_details, 0);
        if (! empty($transaction->purchase_requisition_ids)) {
            $transactionUtil->updatePurchaseOrderStatus($transaction->purchase_requisition_ids);
        }

        return $transaction->load('purchase_lines');
    }

    protected function createPurchase($business_id, $created_by, $location_id, Contact $supplier, Carbon $transaction_date, $ref_no, array $purchase_order_ids, array $purchase_lines, array $payments, ProductUtil $productUtil, TransactionUtil $transactionUtil)
    {
        $currency_details = $transactionUtil->purchaseCurrencyDetails($business_id);
        $totals = $this->sumPurchaseLines($purchase_lines);

        $transaction = Transaction::create([
            'business_id' => $business_id,
            'location_id' => $location_id,
            'type' => 'purchase',
            'status' => 'received',
            'payment_status' => 'due',
            'contact_id' => $supplier->id,
            'ref_no' => $ref_no,
            'transaction_date' => $transaction_date->toDateTimeString(),
            'total_before_tax' => $totals,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'shipping_charges' => 0,
            'final_total' => $totals,
            'created_by' => $created_by,
            'exchange_rate' => 1,
            'pay_term_number' => $supplier->pay_term_number,
            'pay_term_type' => $supplier->pay_term_type,
            'purchase_order_ids' => $purchase_order_ids,
            'rp_earned' => 0,
            'rp_redeemed' => 0,
            'rp_redeemed_amount' => 0,
            'round_off_amount' => 0,
        ]);

        $productUtil->createOrUpdatePurchaseLines($transaction, $purchase_lines, $currency_details, 0);
        $transactionUtil->createOrUpdatePaymentLines($transaction, $payments, $business_id, $created_by, false);
        $transactionUtil->updatePaymentStatus($transaction->id, $transaction->final_total);
        if (! empty($transaction->purchase_order_ids)) {
            $transactionUtil->updatePurchaseOrderStatus($transaction->purchase_order_ids);
        }

        return $transaction->fresh(['purchase_lines', 'payment_lines']);
    }

    protected function createSalesOrder($business_id, $created_by, $location_id, Contact $customer, Carbon $transaction_date, $invoice_no, array $sell_lines, TransactionUtil $transactionUtil)
    {
        $totals = $this->sumSellLines($sell_lines);
        $input = [
            'type' => 'sales_order',
            'status' => 'ordered',
            'payment_status' => 'due',
            'contact_id' => $customer->id,
            'location_id' => $location_id,
            'transaction_date' => $transaction_date->toDateTimeString(),
            'invoice_no' => $invoice_no,
            'total_before_tax' => $totals,
            'final_total' => $totals,
            'discount_type' => 'fixed',
            'discount_amount' => 0,
            'shipping_charges' => 0,
            'tax_rate_id' => null,
            'is_direct_sale' => 1,
        ];

        $transaction = $transactionUtil->createSellTransaction(
            $business_id,
            $input,
            ['total_before_tax' => $totals, 'tax' => 0],
            $created_by,
            false
        );

        $transactionUtil->createOrUpdateSellLines($transaction, $sell_lines, $location_id, false, null, [], false);

        return $transaction->fresh('sell_lines');
    }

    protected function createSale($business_id, $created_by, $location_id, Contact $customer, Carbon $transaction_date, $invoice_no, array $sell_lines, array $payments, array $extra_input, ProductUtil $productUtil, TransactionUtil $transactionUtil)
    {
        $totals = $this->sumSellLines($sell_lines);
        $shipping_charges = ! empty($extra_input['shipping_charges']) ? $extra_input['shipping_charges'] : 0;
        $input = array_merge([
            'type' => 'sell',
            'status' => 'final',
            'payment_status' => 'due',
            'contact_id' => $customer->id,
            'location_id' => $location_id,
            'transaction_date' => $transaction_date->toDateTimeString(),
            'invoice_no' => $invoice_no,
            'total_before_tax' => $totals,
            'final_total' => $totals + $shipping_charges,
            'discount_type' => 'fixed',
            'discount_amount' => 0,
            'shipping_charges' => $shipping_charges,
            'tax_rate_id' => null,
            'is_direct_sale' => 1,
        ], $extra_input);

        $transaction = $transactionUtil->createSellTransaction(
            $business_id,
            $input,
            ['total_before_tax' => $totals, 'tax' => 0],
            $created_by,
            false
        );

        $transactionUtil->createOrUpdateSellLines($transaction, $sell_lines, $location_id, false, null, [], false);

        foreach ($sell_lines as $sell_line) {
            $productUtil->decreaseProductQuantity(
                $sell_line['product_id'],
                $sell_line['variation_id'],
                $location_id,
                $sell_line['quantity']
            );
        }

        $business = Business::findOrFail($business_id);
        $business_data = [
            'id' => $business_id,
            'accounting_method' => $business->accounting_method,
            'location_id' => $location_id,
            'pos_settings' => ! empty($business->pos_settings) ? json_decode($business->pos_settings, true) : [],
        ];

        $transactionUtil->mapPurchaseSell($business_data, $transaction->sell_lines, 'purchase', false);
        $transactionUtil->createOrUpdatePaymentLines($transaction, $payments, $business_id, $created_by, false);
        $transactionUtil->updatePaymentStatus($transaction->id, $transaction->final_total);
        if (! empty($transaction->sales_order_ids)) {
            $transactionUtil->updateSalesOrderStatus($transaction->sales_order_ids);
        }

        return $transaction->fresh(['sell_lines', 'payment_lines']);
    }

    protected function createQuotation($business_id, $created_by, $location_id, Contact $customer, Carbon $transaction_date, $invoice_no, array $sell_lines, TransactionUtil $transactionUtil)
    {
        $totals = $this->sumSellLines($sell_lines);
        $input = [
            'type' => 'sell',
            'status' => 'draft',
            'payment_status' => 'due',
            'contact_id' => $customer->id,
            'location_id' => $location_id,
            'transaction_date' => $transaction_date->toDateTimeString(),
            'invoice_no' => $invoice_no,
            'total_before_tax' => $totals,
            'final_total' => $totals,
            'discount_type' => 'fixed',
            'discount_amount' => 0,
            'shipping_charges' => 0,
            'tax_rate_id' => null,
            'is_direct_sale' => 1,
            'is_quotation' => 1,
            'sub_status' => 'quotation',
        ];

        $transaction = $transactionUtil->createSellTransaction(
            $business_id,
            $input,
            ['total_before_tax' => $totals, 'tax' => 0],
            $created_by,
            false
        );

        $transactionUtil->createOrUpdateSellLines($transaction, $sell_lines, $location_id, false, null, [], false);

        return $transaction->fresh('sell_lines');
    }

    protected function createStockTransfer($business_id, $created_by, BusinessLocation $from_location, BusinessLocation $to_location, Carbon $transaction_date, $ref_no, array $products, ProductUtil $productUtil, TransactionUtil $transactionUtil)
    {
        $line_total = 0;
        $sell_lines = [];
        $purchase_lines = [];
        foreach ($products as $product) {
            $sell_lines[] = [
                'product_id' => $product['product_id'],
                'variation_id' => $product['variation_id'],
                'quantity' => $product['quantity'],
                'item_tax' => 0,
                'tax_id' => null,
                'unit_price' => $product['unit_price'],
                'unit_price_inc_tax' => $product['unit_price'],
            ];

            $purchase_lines[] = [
                'product_id' => $product['product_id'],
                'variation_id' => $product['variation_id'],
                'quantity' => $product['quantity'],
                'purchase_price' => $product['unit_price'],
                'purchase_price_inc_tax' => $product['unit_price'],
                'item_tax' => 0,
                'pp_without_discount' => $product['unit_price'],
                'discount_percent' => 0,
            ];

            $line_total += ($product['quantity'] * $product['unit_price']);
        }

        $sell_transfer = Transaction::create([
            'business_id' => $business_id,
            'location_id' => $from_location->id,
            'type' => 'sell_transfer',
            'status' => 'final',
            'payment_status' => 'paid',
            'ref_no' => $ref_no,
            'transaction_date' => $transaction_date->toDateTimeString(),
            'total_before_tax' => $line_total,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'shipping_charges' => 15,
            'final_total' => $line_total + 15,
            'created_by' => $created_by,
            'exchange_rate' => 1,
            'additional_notes' => 'Seeded live sample stock transfer.',
            'rp_earned' => 0,
            'rp_redeemed' => 0,
            'rp_redeemed_amount' => 0,
            'round_off_amount' => 0,
        ]);

        $purchase_transfer = Transaction::create([
            'business_id' => $business_id,
            'location_id' => $to_location->id,
            'type' => 'purchase_transfer',
            'status' => 'received',
            'payment_status' => 'paid',
            'ref_no' => $ref_no,
            'transaction_date' => $transaction_date->toDateTimeString(),
            'total_before_tax' => $line_total,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'shipping_charges' => 15,
            'final_total' => $line_total + 15,
            'created_by' => $created_by,
            'exchange_rate' => 1,
            'transfer_parent_id' => $sell_transfer->id,
            'additional_notes' => 'Seeded live sample receiving leg for stock transfer.',
            'rp_earned' => 0,
            'rp_redeemed' => 0,
            'rp_redeemed_amount' => 0,
            'round_off_amount' => 0,
        ]);

        $transactionUtil->createOrUpdateSellLines($sell_transfer, $sell_lines, $from_location->id, false, null, [], false);
        $purchase_transfer->purchase_lines()->createMany($purchase_lines);

        foreach ($products as $product) {
            $productUtil->decreaseProductQuantity($product['product_id'], $product['variation_id'], $from_location->id, $product['quantity']);
            $productUtil->updateProductQuantity($to_location->id, $product['product_id'], $product['variation_id'], $product['quantity'], 0, null, false);
        }

        $business = Business::findOrFail($business_id);
        $business_data = [
            'id' => $business_id,
            'accounting_method' => $business->accounting_method,
            'location_id' => $from_location->id,
            'pos_settings' => ! empty($business->pos_settings) ? json_decode($business->pos_settings, true) : [],
        ];
        $transactionUtil->mapPurchaseSell($business_data, $sell_transfer->sell_lines, 'purchase', false);

        return $sell_transfer->fresh('sell_lines');
    }

    protected function createStockAdjustment($business_id, $created_by, $location_id, Carbon $transaction_date, $ref_no, $adjustment_type, $notes, array $lines, ProductUtil $productUtil, TransactionUtil $transactionUtil)
    {
        $final_total = 0;
        foreach ($lines as $line) {
            $final_total += ($line['quantity'] * $line['unit_price']);
        }

        $transaction = Transaction::create([
            'business_id' => $business_id,
            'location_id' => $location_id,
            'type' => 'stock_adjustment',
            'status' => 'final',
            'payment_status' => 'due',
            'ref_no' => $ref_no,
            'transaction_date' => $transaction_date->toDateTimeString(),
            'adjustment_type' => $adjustment_type,
            'additional_notes' => $notes,
            'total_amount_recovered' => 0,
            'total_before_tax' => $final_total,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'shipping_charges' => 0,
            'final_total' => $final_total,
            'created_by' => $created_by,
            'exchange_rate' => 1,
            'rp_earned' => 0,
            'rp_redeemed' => 0,
            'rp_redeemed_amount' => 0,
            'round_off_amount' => 0,
        ]);

        $transaction->stock_adjustment_lines()->createMany($lines);
        foreach ($lines as $line) {
            $productUtil->decreaseProductQuantity($line['product_id'], $line['variation_id'], $location_id, $line['quantity']);
        }

        $business = Business::findOrFail($business_id);
        $business_data = [
            'id' => $business_id,
            'accounting_method' => $business->accounting_method,
            'location_id' => $location_id,
        ];
        $transactionUtil->mapPurchaseSell($business_data, $transaction->stock_adjustment_lines, 'stock_adjustment', false);

        return $transaction->fresh('stock_adjustment_lines');
    }

    protected function createExpense($business_id, $created_by, $location_id, Contact $contact, Carbon $transaction_date, $ref_no, $amount, $expense_category_id, $expense_sub_category_id, $notes, array $payments, TransactionUtil $transactionUtil)
    {
        $transaction = Transaction::create([
            'business_id' => $business_id,
            'location_id' => $location_id,
            'type' => 'expense',
            'status' => 'final',
            'payment_status' => 'due',
            'contact_id' => $contact->id,
            'ref_no' => $ref_no,
            'transaction_date' => $transaction_date->toDateTimeString(),
            'expense_category_id' => $expense_category_id,
            'expense_sub_category_id' => $expense_sub_category_id,
            'total_before_tax' => $amount,
            'tax_amount' => 0,
            'discount_amount' => 0,
            'shipping_charges' => 0,
            'final_total' => $amount,
            'created_by' => $created_by,
            'exchange_rate' => 1,
            'additional_notes' => $notes,
            'rp_earned' => 0,
            'rp_redeemed' => 0,
            'rp_redeemed_amount' => 0,
            'round_off_amount' => 0,
        ]);

        $transactionUtil->createOrUpdatePaymentLines($transaction, $payments, $business_id, $created_by, false);
        $transactionUtil->updatePaymentStatus($transaction->id, $transaction->final_total);

        return $transaction->fresh('payment_lines');
    }

    protected function purchaseLinePayload(array $product_data, $quantity, $purchase_price, $unit_id, array $extra = [])
    {
        $line = [
            'product_id' => $product_data['product']->id,
            'variation_id' => $product_data['variation']->id,
            'quantity' => $quantity,
            'pp_without_discount' => $purchase_price,
            'discount_percent' => 0,
            'purchase_price' => $purchase_price,
            'purchase_price_inc_tax' => $purchase_price,
            'item_tax' => 0,
            'purchase_line_tax_id' => null,
            'product_unit_id' => $unit_id,
            'secondary_unit_quantity' => 0,
        ];

        return array_merge($line, $extra);
    }

    protected function sellLinePayload(array $product_data, $quantity, array $extra = [])
    {
        $line = [
            'product_id' => $product_data['product']->id,
            'variation_id' => $product_data['variation']->id,
            'quantity' => $quantity,
            'unit_price' => $product_data['sell_price'],
            'unit_price_inc_tax' => $product_data['sell_price'],
            'item_tax' => 0,
            'tax_id' => null,
            'enable_stock' => 1,
        ];

        return array_merge($line, $extra);
    }

    protected function transferLinePayload(array $product_data, $quantity, $unit_price)
    {
        return [
            'product_id' => $product_data['product']->id,
            'variation_id' => $product_data['variation']->id,
            'quantity' => $quantity,
            'unit_price' => $unit_price,
        ];
    }

    protected function sumPurchaseLines(array $purchase_lines)
    {
        $total = 0;
        foreach ($purchase_lines as $purchase_line) {
            $total += ($purchase_line['quantity'] * $purchase_line['purchase_price_inc_tax']);
        }

        return $total;
    }

    protected function sumSellLines(array $sell_lines)
    {
        $total = 0;
        foreach ($sell_lines as $sell_line) {
            $total += ($sell_line['quantity'] * $sell_line['unit_price_inc_tax']);
        }

        return $total;
    }
}
