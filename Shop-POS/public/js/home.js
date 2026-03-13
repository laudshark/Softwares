function deferDashboardInit(selector, initCallback) {
    var element = document.querySelector(selector);
    var initialized = false;
    var observer = null;

    if (!element) {
        return null;
    }

    var initialize = function() {
        if (initialized) {
            return null;
        }

        initialized = true;
        if (observer) {
            observer.disconnect();
        }

        return initCallback($(element));
    };

    if ('IntersectionObserver' in window) {
        observer = new IntersectionObserver(function(entries) {
            for (var i = 0; i < entries.length; i++) {
                if (entries[i].isIntersecting) {
                    initialize();
                    break;
                }
            }
        }, {
            rootMargin: '280px 0px',
        });
        observer.observe(element);
    } else if ('requestIdleCallback' in window) {
        requestIdleCallback(initialize, { timeout: 1200 });
    } else {
        setTimeout(initialize, 400);
    }

    return initialize;
}

$(document).ready(function() {
    var stock_alert_table = null;
    var purchase_payment_dues_table = null;
    var sales_payment_dues_table = null;
    var stock_expiry_alert_table = null;
    var quotation_datatable = null;

    if ($('#dashboard_date_filter').length == 1) {
        dateRangeSettings.startDate = moment();
        dateRangeSettings.endDate = moment();
        $('#dashboard_date_filter').daterangepicker(dateRangeSettings, function(start, end) {
            $('#dashboard_date_filter span').html(
                start.format(moment_date_format) + ' ~ ' + end.format(moment_date_format)
            );
            update_statistics(start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD'));
            if ($('#quotation_table').length && $('#dashboard_location').length) {
                if (quotation_datatable) {
                    quotation_datatable.ajax.reload();
                } else if (typeof initQuotationTable === 'function') {
                    initQuotationTable();
                }
            }
        });

        update_statistics(moment().format('YYYY-MM-DD'), moment().format('YYYY-MM-DD'));
    }

    $('#dashboard_location').change( function(e) {
        var start = $('#dashboard_date_filter')
                    .data('daterangepicker')
                    .startDate.format('YYYY-MM-DD');

        var end = $('#dashboard_date_filter')
                    .data('daterangepicker')
                    .endDate.format('YYYY-MM-DD');

        update_statistics(start, end);
    });

    //atock alert datatables
    var initStockAlertTable = deferDashboardInit('#stock_alert_table', function() {
        stock_alert_table = $('#stock_alert_table').DataTable({
            processing: true,
            serverSide: true,
            ordering: false,
            searching: false,
            scrollY:        "75vh",
            scrollX:        true,
            scrollCollapse: true,
            fixedHeader: false,
            dom: 'Btirp',
            ajax: {
                "url": '/home/product-stock-alert',
                "data": function ( d ) {
                    if ($('#stock_alert_location').length > 0) {
                        d.location_id = $('#stock_alert_location').val();
                    }
                }
            },
            fnDrawCallback: function(oSettings) {
                __currency_convert_recursively($('#stock_alert_table'));
            },
        });

        return stock_alert_table;
    });

    $('#stock_alert_location').change( function(){
        if (stock_alert_table) {
            stock_alert_table.ajax.reload();
        } else if (typeof initStockAlertTable === 'function') {
            initStockAlertTable();
        }
    });
    //payment dues datatables
    var initPurchasePaymentDuesTable = deferDashboardInit('#purchase_payment_dues_table', function() {
        purchase_payment_dues_table = $('#purchase_payment_dues_table').DataTable({
            processing: true,
            serverSide: true,
            ordering: false,
            searching: false,
            scrollY:        "75vh",
            scrollX:        true,
            scrollCollapse: true,
            fixedHeader: false,
            dom: 'Btirp',
            ajax: {
                "url": '/home/purchase-payment-dues',
                "data": function ( d ) {
                    if ($('#purchase_payment_dues_location').length > 0) {
                        d.location_id = $('#purchase_payment_dues_location').val();
                    }
                }
            },
            fnDrawCallback: function(oSettings) {
                __currency_convert_recursively($('#purchase_payment_dues_table'));
            },
        });

        return purchase_payment_dues_table;
    });

    $('#purchase_payment_dues_location').change( function(){
        if (purchase_payment_dues_table) {
            purchase_payment_dues_table.ajax.reload();
        } else if (typeof initPurchasePaymentDuesTable === 'function') {
            initPurchasePaymentDuesTable();
        }
    });

    //Sales dues datatables
    var initSalesPaymentDuesTable = deferDashboardInit('#sales_payment_dues_table', function() {
        sales_payment_dues_table = $('#sales_payment_dues_table').DataTable({
            processing: true,
            serverSide: true,
            ordering: false,
            searching: false,
            scrollY:        "75vh",
            scrollX:        true,
            scrollCollapse: true,
            fixedHeader: false,
            dom: 'Btirp',
            ajax: {
                "url": '/home/sales-payment-dues',
                "data": function ( d ) {
                    if ($('#sales_payment_dues_location').length > 0) {
                        d.location_id = $('#sales_payment_dues_location').val();
                    }
                }
            },
            fnDrawCallback: function(oSettings) {
                __currency_convert_recursively($('#sales_payment_dues_table'));
            },
        });

        return sales_payment_dues_table;
    });

    $('#sales_payment_dues_location').change( function(){
        if (sales_payment_dues_table) {
            sales_payment_dues_table.ajax.reload();
        } else if (typeof initSalesPaymentDuesTable === 'function') {
            initSalesPaymentDuesTable();
        }
    });

    //Stock expiry report table
    var initStockExpiryAlertTable = deferDashboardInit('#stock_expiry_alert_table', function() {
        stock_expiry_alert_table = $('#stock_expiry_alert_table').DataTable({
            processing: true,
            serverSide: true,
            searching: false,
            scrollY:        "75vh",
            scrollX:        true,
            scrollCollapse: true,
            fixedHeader: false,
            dom: 'Btirp',
            ajax: {
                url: '/reports/stock-expiry',
                data: function(d) {
                    d.exp_date_filter = $('#stock_expiry_alert_days').val();
                },
            },
            order: [[3, 'asc']],
            columns: [
                { data: 'product', name: 'p.name' },
                { data: 'location', name: 'l.name' },
                { data: 'stock_left', name: 'stock_left' },
                { data: 'exp_date', name: 'exp_date' },
            ],
            fnDrawCallback: function(oSettings) {
                __show_date_diff_for_human($('#stock_expiry_alert_table'));
                __currency_convert_recursively($('#stock_expiry_alert_table'));
            },
        });

        return stock_expiry_alert_table;
    });

    if ($('#quotation_table').length) {
        var initQuotationTable = deferDashboardInit('#quotation_table', function() {
            quotation_datatable = $('#quotation_table').DataTable({
                processing: true,
                serverSide: true,
                fixedHeader:false,
                aaSorting: [[0, 'desc']],
                "ajax": {
                    "url": '/sells/draft-dt?is_quotation=1',
                    "data": function ( d ) {
                        if ($('#dashboard_location').length > 0) {
                            d.location_id = $('#dashboard_location').val();
                        }
                    }
                },
                columnDefs: [ {
                    "targets": 4,
                    "orderable": false,
                    "searchable": false
                } ],
                columns: [
                    { data: 'transaction_date', name: 'transaction_date'  },
                    { data: 'invoice_no', name: 'invoice_no'},
                    { data: 'name', name: 'contacts.name'},
                    { data: 'business_location', name: 'bl.name'},
                    { data: 'action', name: 'action'}
                ]            
            });

            return quotation_datatable;
        });
    }
});

function update_statistics(start, end) {
    var location_id = '';
    if ($('#dashboard_location').length > 0) {
        location_id = $('#dashboard_location').val();
    }
    var data = { start: start, end: end, location_id: location_id };
    //get purchase details
    var loader = '<i class="fas fa-sync fa-spin fa-fw margin-bottom"></i>';
    $('.total_purchase').html(loader);
    $('.purchase_due').html(loader);
    $('.total_sell').html(loader);
    $('.invoice_due').html(loader);
    $('.total_expense').html(loader);
    $('.total_purchase_return').html(loader);
    $('.total_sell_return').html(loader);
    $('.net').html(loader);
    $.ajax({
        method: 'get',
        url: '/home/get-totals',
        dataType: 'json',
        data: data,
        success: function(data) {
            //purchase details
            $('.total_purchase').html(__currency_trans_from_en(data.total_purchase, true));
            $('.purchase_due').html(__currency_trans_from_en(data.purchase_due, true));

            //sell details
            $('.total_sell').html(__currency_trans_from_en(data.total_sell, true));
            $('.invoice_due').html(__currency_trans_from_en(data.invoice_due, true));
            //expense details
            $('.total_expense').html(__currency_trans_from_en(data.total_expense, true));
            var total_purchase_return = data.total_purchase_return - data.total_purchase_return_paid;
            $('.total_purchase_return').html(__currency_trans_from_en(total_purchase_return, true));
            var total_sell_return_due = data.total_sell_return - data.total_sell_return_paid;
            $('.total_sell_return').html(__currency_trans_from_en(total_sell_return_due, true));
            $('.total_sr').html(__currency_trans_from_en(data.total_sell_return, true));
            $('.total_srp').html(__currency_trans_from_en(data.total_sell_return_paid, true));
            $('.total_pr').html(__currency_trans_from_en(data.total_purchase_return, true));
            $('.total_prp').html(__currency_trans_from_en(data.total_purchase_return_paid, true));
            $('.net').html(__currency_trans_from_en(data.net, true));

            // assign tooltip total_sell_return 
            var lang = $('#total_srp').data('value');
            var splitlang = lang.split('-');
            
            var newContent = "<p class='mb-0 text-muted fs-10 mt-5'>" + splitlang[0] + ": <span class=''>" + __currency_trans_from_en(data.total_sell_return, true) + "</span><br>" + splitlang[1] + ": <span class=''>" + __currency_trans_from_en(data.total_sell_return_paid, true) + "</span></p>";
            $('#total_srp').attr('data-content', newContent)
            // assign tooltip total_purchase_return 
            var lang = $('#total_prp').data('value');
            var splitlang = lang.split('-');
            
            var newContent = "<p class='mb-0 text-muted fs-10 mt-5'>" + splitlang[0] + ": <span class=''>" + __currency_trans_from_en(data.total_purchase_return, true) + "</span><br>" + splitlang[1] + ": <span class=''>" + __currency_trans_from_en(data.total_purchase_return_paid, true) + "</span></p>";
            
            $('#total_prp').attr('data-content', newContent);

        },
    });
}
