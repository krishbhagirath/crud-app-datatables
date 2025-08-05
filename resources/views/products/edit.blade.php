<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 40px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #444;
        }

        form {
            max-width: 500px;
            margin: 0 auto;
            background-color: #fff;
            padding: 30px 40px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            border-radius: 8px;
        }

        div {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }

        input[type="submit"]:hover {
            background-color: #0069d9;
        }

        ul {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
            padding: 10px 20px;
            list-style-type: disc;
            margin-bottom: 20px;
            border-radius: 6px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        li {
            margin-bottom: 5px;
        }
    </style>
<body>
    <h1>Edit a Product</h1>
    <div>
        @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        @endif
    </div>
    <form method="post" action="{{route('product.update', ['product' => $product])}}">
        @csrf
        @method('put')
        <div>
            <label>Name</label>
            <input type="text" name ="name" placeholder="Product Name" value = "{{$product->name}}">
        </div>

        <div>
            <label>Qty</label>
            <input type="text" name ="qty" placeholder="Qty" value = "{{$product->qty}}">
        </div>

        <div>
            <label>Price</label>
            <input type="text" name ="price" placeholder="Price" value = "{{$product->price}}">
        </div>

        <div>
            <label>Description</label>
            <input type="text" name ="description" placeholder="Description" value = "{{$product->description}}">
        </div>

        <div>
            <input type="submit" value="Save Changes">
        </div>
    </form>
</body>
</html>