@extends('layouts.admin_master')

@section('content')

<main>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Edit Product</h3></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('update.product', $product->id) }}" enctype="multipart/form-data">
                        @csrf
                            <div class="form-row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="small mb-1" for="code">Product Code</label>
                                        <input class="form-control py-4" id="code" name="code" type="text" value="{{ $product->product_code }}" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="small mb-1" for="name">Product Name</label>
                                        <input class="form-control py-4" id="name" name="name" type="text" value="{{ $product->name }}" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="small mb-1" for="category">Category</label>
                                        <input class="form-control py-4" id="category" name="category" type="text" value="{{ $product->category }}" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="small mb-1" for="stock">Stock</label>
                                        <input class="form-control py-4" id="stock" name="stock" type="number" value="{{ $product->stock }}" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="small mb-1" for="unit_price">Unit Price</label>
                                        <input class="form-control py-4" id="unit_price" name="unit_price" type="number" step="0.01" value="{{ $product->unit_price }}" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="small mb-1" for="sale_price">Sale Price</label>
                                        <input class="form-control py-4" id="sale_price" name="sale_price" type="number" step="0.01" value="{{ $product->sales_unit_price }}" required />
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mt-4 mb-0">
                                <button type="submit" class="btn btn-primary btn-block">Update Product</button>
                            </div>
                            <div class="form-group mt-2 mb-0">
                                <a href="{{ route('all.product') }}" class="btn btn-secondary btn-block">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

@endsection