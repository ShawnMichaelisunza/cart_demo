<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Cart List</h1>
    <p>{{ $request->purpose }}</p>
        <form action="{{ route('checkout.store', encrypt($request->id)) }}" method="post">
        @csrf
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Item Name</th>
            <th>Qty</th>
        </tr>
        @forelse ($carts as $cart)
        <tr>
            <td>{{ $cart->item->id }}</td>
            <td>{{ $cart->item->item_name }}</td>
            <td>{{ $cart->qty }}</td>
            <input type="hidden" value="{{ $cart->item_id }}" name="item_id[]">
            <input type="hidden" value="{{ $cart->qty }}" name="requested_qty[]">
            <input type="hidden" value="{{ $request->id }}" name="request_id">
        @empty
       <td colspan="3" style="text-align: center"> <h1>No data</h1></td>
        @endforelse
        </tr>

    </table>
         <br>
        <button type="submit">Checkout</button>
        </form>
</body>
</html>
