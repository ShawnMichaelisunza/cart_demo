<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

    <div style="display: flex; gap: 10px; width: 100%;">
    <div style="width: 50%">
    <h1>Item Form</h1>
    <form action="{{ route('item.store') }}" method="post">
        @csrf
        <div style="display: grid;">
        <label for="">Item name</label>
        <input type="text" name="item_name">
        </div>
        <div style="display: grid;">
        <label for="">Description</label>
        <textarea name="description" id="" cols="30" rows="5"></textarea>
        </div>
        <br>
        <button type="submit">Save</button>
    </form>
    </div>

    <div style="width: 50%">
        <h1>Item List</h1>
        <a href="{{ route('req.index') }}">Add Request</a>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>ITEM NAME</th>
                <th>DESCRIPTION</th>
            </tr>

            @foreach ( $items as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->item_name }}</td>
                <td>{{ $item->description }}</td>
            </tr>
            @endforeach
        </table>
    </div>
    </div>
</body>
</html>
