@extends('layouts.plain')

@section('content')
<div style="display: flex; flex-direction: column; align-items: flex-start; gap: 10px; margin-bottom: 20px; margin-left: 20px;">
    <h1 style="margin: 0; font-size: 28px; font-weight: bold; color: black; margin-top: 20px;">Products</h1>

    @if (Auth::check())
        <div style="display: flex; align-items: center; gap: 10px; color: black; font-size: 16px;">
            Logged in as: <strong>{{ Auth::user()->name }}</strong>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="background-color: #dc3545; color: white; padding: 8px 14px; border: none; border-radius: 5px; font-weight: bold; cursor: pointer;">
                    Logout
                </button>
            </form>
        </div>
    @endif

    <a href="{{ route('product.create') }}" style="background-color: #28a745; color: white; padding: 10px 16px; text-decoration: none; border-radius: 5px; font-weight: bold;">
        Create a New Product
    </a>
</div>

@if(session()->has('Success'))
    <div class="message">{{ session('Success') }}</div>
@endif

<!-- Search bar Div (below create product, above table) -->
<div class="container">
    <div class="search" style="width: 100%; text-align: center; padding-top: 15px; padding-bottom: 15px;">
        <input type="search" name="search" id="search" placeholder="Search products..." class="form-control">
    </div>
</div>

<table class="table table-bordered" style="margin-left:10px; width: 98%; align-items: center; color: white;">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody class="alldata">
        @foreach ($products as $index => $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->qty }}</td>
            <td>{{ $product->price }}</td>
            <td>{{ $product->description }}</td>
            <td>
                <a href="{{ route('product.edit', $product->id) }}" class="btn btn-sm btn-primary">Edit</a>
                <form action="{{ route('product.destroy', $product->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
    <tbody id="Content" class="searchdata"></tbody>
</table>

<div style="display: flex; justify-content: center; gap: 12px;">
    {{ $products->links('pagination::bootstrap-5') }}
</div>


@endsection



@push('scripts')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


    <script type="text/javascript">
        $('#search').on('keyup', function(){ // function called when someone searches the search bar
            $value=$(this).val(); // get the value of the search bar and store it in $value
            
            if($value){
                $('.alldata').hide(); // hide the original table data
                $('.searchdata').show(); // show the search results table data
            } else {
                $('.alldata').show(); // show the original table data if search bar is empty
                $('.searchdata').hide(); // hide the search results table data
            }


            $.ajax({
                type:'get',
                url:'{{URL::to('search')}}', // the URL to send the request to (get request to search url)
                data:{'search':$value}, // the data to send with the request

                success:function(data){ // if the request is successful
                    console.log(data); // log the data to the console
                    $('#Content').html(data); // replace the content of the #Content div with the data returned from the server
                }
            })
        })

    </script>


@endpush
<!-- this script is included at the bottom here, and the stack(scripts)line in the plain layout allows this to be included in </head> --> 