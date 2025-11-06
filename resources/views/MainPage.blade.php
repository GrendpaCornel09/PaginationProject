<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pagination Project</title>
    <style>
        table{
            border-collapse: collapse;
            width: 100%;
        }
        th,td{
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
        th{
            background-color: #f2f2f2;
        }
        button{
            padding: 0.3rem 0.5rem;
            border: none;
            border-radius: 5px;
            background-color: cyan;
        }

        .pagination-links{
            display: flex;
            justify-content: center;
            margin-top: 20px;
            list-style: none;
            padding: 0;
        }

        .pagination-links li{
            margin: 0 5px;
        }

        .pagination-links li a, .pagination-links li span {
            display: inline-block;
            padding: 8px 12px;
            text-decoration: none;
            color: #007bff;
            border: 1px solid #ddd;
            border-radius: 4px;
            transition: background-color 0.3s, color 0.3s;
        }

        .pagination-links li a:hover {
            background-color: #007bff;
            color: white;
        }

        .pagination-links li.active span {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }

        .pagination-links li.disabled span {
            color: #6c757d;
            cursor: not-allowed;
        }

        .searchField{
            margin-bottom: 30px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }

        select{
            margin-bottom: 20px;
            padding: 5px;
            border-radius: 4px;
            border: 1px solid #fff;
        }

        label{
            margin-right: 10px;
        }


    </style>
</head>
<body>
    <h2>Products List</h2>

    {{-- <h3>Navigate</h3>
    <button><a href="{{ url('') }}">Categories</a></button> --}}

    <div class="searchField">
        <form action="{{ route('products.view') }}" method="GET">
            <label for="keyword">Search Products: </label>
            <input type="text" name="keyword" id="keyword" value="{{ $keyword ?? '' }}">
            <br><br>

            <label for="category_id">Filter by Category: </label>
            <select name="category_id" id="category_id">
                <option value="">All Categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ $categoryId==$category->id ? 'selected' : '' }}>
                        {{ $category->product_category }}
                    </option>
                @endforeach
            </select>
            <br>

            <label>Sort: </label>
            <select name="sort_by" id="sort_by">
                <option value="id" {{ ($sortBy ?? '') == 'id' ? 'selected' : '' }}>ID</option>
                <option value="product_name" {{ ($sortBy ?? 'product_name') == 'product_name' ? 'selected' : '' }}>Product Name</option>
            </select>
            <select name="sort_type" id="sort_type">
                <option value="asc" {{ ($sortType ?? 'asc') == 'asc' ? 'selected' : '' }}>Ascending</option>
                <option value="desc" {{ ($sortType ?? '') == 'desc' ? 'selected' : '' }}>Descending</option>
            </select>
            <br>

            <button type="submit">Search</button>
        </form>
    </div>

    <div class="data">
        <p>Sort by: {{ $sortBy ?? 'N/A' }} ({{ $sortType ?? 'N/A' }})</p>
        <p>Search key: {{ $keyword ?? 'N/A' }}</p>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Product Category</th>
            <th>Product Brand</th>
            <th>Product Description</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Last Updated</th>
        </tr>
        @if (isset($products) && count($products)>0)
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->product_name }}</td>
                    <td>{{ $product->category_id }}</td>
                    <td>{{ $product->brand_id }}</td>
                    <td>{{ $product->product_description }}</td>
                    <td>Rp{{ number_format($product->price,2) }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->last_updated }}</td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="8" style="text-align: center;">No data.</td>
            </tr>
        @endif
    </table>

    @if (isset($products))
        <div class="pagination-links" style="margin-top: 20px; text-align: center;">
            {{ $products->appends([
                'keyword' => $keyword ?? '',
                'sort_by' => $sortBy ?? 'product_name',
                'sort_type' => $sortType ?? 'asc'
            ])->links() }}
        </div>
    @endif
</body>
</html>
