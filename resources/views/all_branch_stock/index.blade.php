@extends('layouts.app')
@section('title', __('lang_v1.all_branch_stock'))

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1 class="tw-text-xl md:tw-text-3xl tw-font-bold tw-text-black">@lang('lang_v1.all_branch_stock')
        <small class="tw-text-sm md:tw-text-base tw-text-gray-700 tw-font-semibold">@lang('lang_v1.view_stock_across_all_branches')</small>
    </h1>
</section>

<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-md-12">
            @component('components.filters', ['title' => __('report.filters')])
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('type', __('product.product_type') . ':') !!}
                        {!! Form::select(
                            'type',
                            ['single' => __('lang_v1.single'), 'variable' => __('lang_v1.variable'), 'combo' => __('lang_v1.combo')],
                            null,
                            [
                                'class' => 'form-control select2',
                                'style' => 'width:100%',
                                'id' => 'all_branch_stock_filter_type',
                                'placeholder' => __('lang_v1.all'),
                            ],
                        ) !!}
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('category_id', __('product.category') . ':') !!}
                        {!! Form::select('category_id', $categories, null, [
                            'class' => 'form-control select2',
                            'style' => 'width:100%',
                            'id' => 'all_branch_stock_filter_category_id',
                            'placeholder' => __('lang_v1.all'),
                        ]) !!}
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('brand_id', __('product.brand') . ':') !!}
                        {!! Form::select('brand_id', $brands, null, [
                            'class' => 'form-control select2',
                            'style' => 'width:100%',
                            'id' => 'all_branch_stock_filter_brand_id',
                            'placeholder' => __('lang_v1.all'),
                        ]) !!}
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        {!! Form::label('active_state', __('lang_v1.status') . ':') !!}
                        {!! Form::select(
                            'active_state',
                            ['active' => __('lang_v1.active'), 'inactive' => __('lang_v1.inactive')],
                            null,
                            [
                                'class' => 'form-control select2',
                                'style' => 'width:100%',
                                'id' => 'all_branch_stock_filter_active_state',
                                'placeholder' => __('lang_v1.all'),
                            ],
                        ) !!}
                    </div>
                </div>
            @endcomponent
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @component('components.widget', ['class' => 'box-primary', 'title' => __('lang_v1.all_branch_stock')])
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="all_branch_stock_table" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>@lang('sale.product')</th>
                                <th>@lang('lang_v1.product_type')</th>
                                <th>@lang('product.category')</th>
                                <th>@lang('product.sub_category')</th>
                                <th>@lang('product.brand')</th>
                                @foreach($business_locations as $location)
                                    <th>{{ $location->name }}</th>
                                @endforeach
                                <th>@lang('messages.action')</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            @endcomponent
        </div>
    </div>

    <div class="modal fade view_modal" tabindex="-1" role="dialog" 
        aria-labelledby="gridSystemModalLabel">
    </div>

</section>

@endsection

@section('css')
@include('layouts.partials.form_responsive_css')
@endsection

@section('javascript')
<script>
    $(document).ready(function() {
        var all_branch_stock_table = $('#all_branch_stock_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{action([\App\Http\Controllers\AllBranchStockController::class, 'index'])}}',
                data: function (d) {
                    d.type = $('#all_branch_stock_filter_type').val();
                    d.category_id = $('#all_branch_stock_filter_category_id').val();
                    d.brand_id = $('#all_branch_stock_filter_brand_id').val();
                    d.active_state = $('#all_branch_stock_filter_active_state').val();
                }
            },
            scrollX: true,
            columns: [
                { data: 'product', name: 'products.name'  },
                { data: 'type', name: 'products.type' },
                { data: 'category', name: 'c1.name' },
                { data: 'sub_category', name: 'c2.name' },
                { data: 'brand', name: 'brands.name'},
                @foreach($business_locations as $location)
                { data: 'location_{{ $location->id }}', name: 'location_{{ $location->id }}', searchable: false },
                @endforeach
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            "fnDrawCallback": function (oSettings) {
                __currency_convert_recursively($('#all_branch_stock_table'));
            },
            createdRow: function( row, data, dataIndex ) {
                if( data['is_inactive'] == 1 ){
                    $(row).addClass('row_inactive');
                }
            }
        });

        // Filter functionality
        $(document).on('change', '#all_branch_stock_filter_type, #all_branch_stock_filter_category_id, #all_branch_stock_filter_brand_id, #all_branch_stock_filter_active_state', function() {
            all_branch_stock_table.ajax.reload();
        });

        // Categories and brands are already loaded from server-side
    });
</script>
@endsection