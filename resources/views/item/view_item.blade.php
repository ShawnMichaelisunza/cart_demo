<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>{{ $item->item_name }}</h1>
    <h1>{{ $item->description }}</h1>
    <hr>
    <h1>Add to Cart</h1>
    <form action="{{ route('cart.store', encrypt($item->id)) }}" method="POST">
        @csrf

        <label for="">Qty</label>
        <input type="number" name="qty">
        <button type="submit">Add to Cart</button>
    </form>
</body>
</html>
