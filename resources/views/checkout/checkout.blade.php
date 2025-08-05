<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

    <h1>{{ $request->purpose }}</h1>
    <br>
    <table>
        <tr>
            <th>ID</th>
            <th>Item Name</th>
            <th>Qty</th>
        </tr>
        @forelse ($checkoutLists as $checkout)
        <tr>
            <td>{{ $checkout->item->id }}</td>
            <td>{{ $checkout->item->item_name }}</td>
            <td>{{ $checkout->requested_qty }}</td>
        </tr>
        @empty

        @endforelse
    </table>

</body>
</html>
