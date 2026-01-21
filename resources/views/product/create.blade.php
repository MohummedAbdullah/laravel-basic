<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Page Title</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='main.css'>
    <script src='main.js'></script>
</head>
<body>
    <h1>Create Product</h1>
    <div>@if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        @endif
    </div>

    <form method="POST" action="{{ route('product.store') }}">
        @csrf
        @method('POST')
        <div>
            <label>Product Name:</label>
            <input type="text" name="name" placeholder="Product Name">
        </div>
        <div>
            <label>Product Qty:</label>
            <input type="text" name="qty" placeholder="Product QTY">
        </div>
        <div>
            <label>Product Price:</label>
            <input type="text" name="price" placeholder="Product Price">
        </div>
        <div>
            <label>Description:</label>
            <input type="text" name="description" placeholder="Product description">
        </div>
        <div>
            <input type="submit" value="Create Product">
        </div>
    </form>
</body>
</html>