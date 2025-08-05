<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

    <h1>{{ $req->purpose }}</h1>
    <hr>
    <br>
  <div>
     <h1>Item List</h1>
        <a href="{{ route('cart.index', encrypt($req->id)) }}">View Cart</a>
        <a href="{{ route('checkout.index', encrypt($req->id)) }}" style="margin-left: 15px">Checkout</a>
        <br>
        <br>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>ITEM NAME</th>
                <th>DESCRIPTION</th>
                <th>ACTIONS</th>
            </tr>

            @foreach ( $items as $item)
            <tr>
                <form action="{{ route('cart.store', encrypt($req->id)) }}" method="post">
                @csrf
                {{-- item id --}}
                <input type="hidden" name="item_id" value="{{ $item->id }}">

                <td>{{ $item->id }}</td>
                <td>{{ $item->item_name }}</td>
                <td>{{ $item->description }}</td>

                {{-- cart qty --}}
                <td><label for="">Qty</label> <input type="number" name="qty"></td>
                <td>
                    <button type="submmit">Add to Cart</button>
                </td>
                </form>
            </tr>
            @endforeach
        </table>
  </div>
  <br>
   <a href="{{ route('req.index') }}">Back</a>

</body>
</html>
